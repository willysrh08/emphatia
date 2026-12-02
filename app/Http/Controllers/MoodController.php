<?php

namespace App\Http\Controllers;

use App\Models\MoodLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MoodController extends Controller
{
    /**
     * Menampilkan halaman daftar, form refleksi, dan grafik tren mood pengguna.
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        $period = (string) $request->query('period', 'all');
        $selectedDate = $request->query('date');
        $selectedMood = $request->query('mood');
        $search = trim((string) $request->query('search', ''));

        $query = MoodLog::where('user_id', $userId);

        if ($selectedDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $selectedDate)) {
            $query->whereDate('created_at', $selectedDate);
        } else {
            $selectedDate = null;
            if ($period === 'today') {
                $query->whereDate('created_at', Carbon::today());
            } elseif ($period === '7days') {
                $query->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay());
            } elseif ($period === '30days') {
                $query->where('created_at', '>=', Carbon::now()->subDays(29)->startOfDay());
            } else {
                $period = 'all';
            }
        }

        if ($selectedMood) {
            $query->where('mood_label', $selectedMood);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhere('mood_label', 'like', "%{$search}%");
            });
        }

        $moods = $query->latest()->get();

        // Statistik keseluruhan & ringkasan 7 hari terakhir
        $totalEntries = MoodLog::where('user_id', $userId)->count();
        $todayCheckInCount = MoodLog::where('user_id', $userId)
            ->whereDate('created_at', Carbon::today())
            ->count();

        $last7DaysStart = Carbon::now()->subDays(6)->startOfDay();
        $last7DaysLogs = MoodLog::where('user_id', $userId)
            ->where('created_at', '>=', $last7DaysStart)
            ->orderBy('created_at')
            ->get();

        $prev7DaysLogs = MoodLog::where('user_id', $userId)
            ->whereBetween('created_at', [
                Carbon::now()->subDays(13)->startOfDay(),
                Carbon::now()->subDays(7)->endOfDay(),
            ])
            ->get();

        $weeklyAverage = $last7DaysLogs->isNotEmpty()
            ? round((float) $last7DaysLogs->avg('mood_score'), 1)
            : null;

        $prevAverage = $prev7DaysLogs->isNotEmpty()
            ? (float) $prev7DaysLogs->avg('mood_score')
            : null;

        $trendBadgeText = 'Start tracking';
        if ($weeklyAverage !== null && $prevAverage !== null && $prevAverage > 0) {
            $deltaPct = (int) round((($weeklyAverage - $prevAverage) / $prevAverage) * 100);
            $trendBadgeText = ($deltaPct >= 0 ? "+{$deltaPct}%" : "{$deltaPct}%").' Serenity';
        } elseif ($weeklyAverage !== null) {
            $trendBadgeText = "Avg {$weeklyAverage} / 5";
        }

        // Dominant state 7 hari terakhir
        $dominantMoodLabel = 'Calm & Grounded';
        $dominantMoodDays = 0;
        if ($last7DaysLogs->isNotEmpty()) {
            $labelCounts = $last7DaysLogs
                ->groupBy(fn (MoodLog $log) => $log->mood_label ?: $this->labelForScore($log->mood_score))
                ->map(fn ($group) => $group->pluck('created_at')->map(fn ($d) => $d->toDateString())->unique()->count())
                ->sortDesc();

            $dominantMoodLabel = (string) $labelCounts->keys()->first();
            $dominantMoodDays = (int) $labelCounts->first();
        }

        $weeklyStatus = match (true) {
            $weeklyAverage === null => 'Ready',
            $weeklyAverage >= 4.0 => 'Stable',
            $weeklyAverage >= 3.0 => 'Balanced',
            default => 'Needs Care',
        };

        // Bangun titik grafik SVG 7 hari terakhir (viewBox: 0 0 340 120)
        $xPositions = [10, 65, 120, 175, 230, 285, 330];
        $nodeColors = ['#5B5FE3', '#5B5FE3', '#20b2aa', '#20b2aa', '#1FB6A6', '#1FB6A6', '#1FB6A6'];
        $weeklyPoints = [];

        $logsByDate = $last7DaysLogs->groupBy(fn (MoodLog $log) => $log->created_at->toDateString());
        $lastKnownY = 65;

        for ($i = 0; $i < 7; $i++) {
            $day = Carbon::now()->subDays(6 - $i);
            $dateKey = $day->toDateString();
            $dayLogs = $logsByDate->get($dateKey);

            $score = $dayLogs ? round((float) $dayLogs->avg('mood_score'), 2) : null;
            // Petakan skor 1..5 ke koordinat Y (5 => 24, 1 => 100)
            $y = $score !== null
                ? (int) round(100 - (($score - 1) / 4) * 76)
                : ($last7DaysLogs->isEmpty() ? [75, 85, 48, 55, 36, 28, 25][$i] : $lastKnownY);

            $lastKnownY = $y;

            $weeklyPoints[] = [
                'label' => $i === 6 ? 'Today' : $day->format('D'),
                'date' => $dateKey,
                'score' => $score,
                'has_data' => $score !== null,
                'x' => $xPositions[$i],
                'y' => $y,
                'color' => $nodeColors[$i],
            ];
        }

        // Buat smooth SVG cubic bezier path
        $svgLinePath = $this->buildSmoothSvgPath($weeklyPoints);
        $svgAreaPath = $svgLinePath.' L 330 115 L 10 115 Z';

        $hasActiveFilters = $period !== 'all' || $selectedDate !== null || ! empty($selectedMood) || $search !== '';

        return view('moods.index', compact(
            'moods',
            'totalEntries',
            'todayCheckInCount',
            'period',
            'selectedDate',
            'selectedMood',
            'search',
            'hasActiveFilters',
            'weeklyAverage',
            'trendBadgeText',
            'dominantMoodLabel',
            'dominantMoodDays',
            'weeklyStatus',
            'weeklyPoints',
            'svgLinePath',
            'svgAreaPath'
        ));
    }

    /**
     * Menyimpan data catatan mood baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mood_score' => 'required|integer|min:1|max:5',
            'mood_label' => 'nullable|string|max:50',
            'title' => 'nullable|string|max:150',
            'notes' => 'nullable|string|max:2000',
            'tags' => 'nullable|array|max:10',
            'tags.*' => 'string|max:50',
        ]);

        $cleanTags = collect($validated['tags'] ?? [])
            ->map(fn (string $tag) => trim($tag))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $moodLog = MoodLog::create([
            'user_id' => auth()->id(),
            'mood_score' => $validated['mood_score'],
            'mood_label' => $validated['mood_label'] ?? $this->labelForScore((int) $validated['mood_score']),
            'title' => isset($validated['title']) && trim($validated['title']) !== '' ? trim($validated['title']) : null,
            'notes' => isset($validated['notes']) && trim($validated['notes']) !== '' ? trim($validated['notes']) : null,
            'tags' => ! empty($cleanTags) ? $cleanTags : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Catatan suasana hati berhasil disimpan.',
                'mood' => $moodLog,
            ], 201);
        }

        return redirect()->back()->with('success', 'Catatan suasana hati berhasil disimpan.');
    }

    /**
     * Pemetaan label default berdasarkan skor mood.
     */
    private function labelForScore(int $score): string
    {
        return match ($score) {
            5 => 'Calm',
            4 => 'Grateful',
            3 => 'Resting',
            2 => 'Restless',
            default => 'Heavy',
        };
    }

    /**
     * Membangun kurva SVG halus melewati titik mingguan.
     *
     * @param  array<int, array<string, mixed>>  $points
     */
    private function buildSmoothSvgPath(array $points): string
    {
        if (empty($points)) {
            return 'M 10 75 L 330 25';
        }

        $d = "M {$points[0]['x']} {$points[0]['y']}";
        $count = count($points);

        for ($i = 0; $i < $count - 1; $i++) {
            $p0 = $points[$i];
            $p1 = $points[$i + 1];
            $midX = (int) round(($p0['x'] + $p1['x']) / 2);
            $d .= " C {$midX} {$p0['y']}, {$midX} {$p1['y']}, {$p1['x']} {$p1['y']}";
        }

        return $d;
    }
}
