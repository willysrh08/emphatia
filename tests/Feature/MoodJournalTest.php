<?php

namespace Tests\Feature;

use App\Models\MoodLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MoodJournalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_mood_journal(): void
    {
        $this->get(route('moods.index'))->assertRedirect(route('login'));

        $this->post(route('moods.store'), [
            'mood_score' => 5,
            'mood_label' => 'Calm',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('mood_logs', 0);
    }

    public function test_authenticated_user_can_view_mood_journal_page_with_own_entries(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        MoodLog::create([
            'user_id' => $user->id,
            'mood_score' => 5,
            'mood_label' => 'Calm',
            'title' => 'Finding peace in quiet moments',
            'notes' => 'Herbal tea and diaphragm breathing grounded me before sleep.',
            'tags' => ['Peaceful', 'Tidur'],
        ]);

        MoodLog::create([
            'user_id' => $otherUser->id,
            'mood_score' => 2,
            'mood_label' => 'Restless',
            'title' => 'Private entry of another user',
            'notes' => 'Should not appear.',
        ]);

        $response = $this->actingAs($user)->get(route('moods.index'));

        $response->assertOk()
            ->assertSee('Mood Journal')
            ->assertSee('Weekly Emotional Rhythm')
            ->assertSee('Finding peace in quiet moments')
            ->assertSee('Peaceful')
            ->assertDontSee('Private entry of another user');
    }

    public function test_user_can_store_full_mood_journal_entry_with_title_notes_and_tags(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('moods.index'))
            ->post(route('moods.store'), [
                'mood_score' => 4,
                'mood_label' => 'Grateful',
                'title' => 'Morning walk clarity',
                'notes' => 'Walked in the park and felt calmer.',
                'tags' => ['Morning walk', 'Olahraga', 'Morning walk'],
            ]);

        $response->assertRedirect(route('moods.index'))
            ->assertSessionHas('success');

        $mood = MoodLog::where('user_id', $user->id)->first();
        $this->assertNotNull($mood);
        $this->assertSame(4, $mood->mood_score);
        $this->assertSame('Grateful', $mood->mood_label);
        $this->assertSame('Morning walk clarity', $mood->title);
        $this->assertSame('Walked in the park and felt calmer.', $mood->notes);
        $this->assertSame(['Morning walk', 'Olahraga'], $mood->tags);
    }

    public function test_dashboard_minimal_mood_submission_remains_compatible(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('moods.store'), [
                'mood_score' => 4,
                'mood_label' => 'Calm',
            ]);

        $response->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('mood_logs', [
            'user_id' => $user->id,
            'mood_score' => 4,
            'mood_label' => 'Calm',
            'title' => null,
            'notes' => null,
        ]);
    }

    public function test_mood_journal_filters_by_period_date_mood_and_search(): void
    {
        $user = User::factory()->create();

        $todayEntry = MoodLog::create([
            'user_id' => $user->id,
            'mood_score' => 5,
            'mood_label' => 'Calm',
            'title' => 'Today calm reflection',
            'notes' => 'Enjoyed morning coffee.',
        ]);

        $oldEntry = MoodLog::create([
            'user_id' => $user->id,
            'mood_score' => 2,
            'mood_label' => 'Restless',
            'title' => 'Old restless afternoon',
            'notes' => 'Busy sprint planning.',
        ]);
        $oldDate = Carbon::now()->subDays(12);
        $oldEntry->forceFill(['created_at' => $oldDate, 'updated_at' => $oldDate])->save();

        // Filter by 7 days
        $this->actingAs($user)
            ->get(route('moods.index', ['period' => '7days']))
            ->assertOk()
            ->assertSee('Today calm reflection')
            ->assertDontSee('Old restless afternoon');

        // Filter by specific date
        $this->actingAs($user)
            ->get(route('moods.index', ['date' => $oldDate->toDateString()]))
            ->assertOk()
            ->assertSee('Old restless afternoon')
            ->assertDontSee('Today calm reflection');

        // Filter by mood and search
        $this->actingAs($user)
            ->get(route('moods.index', ['mood' => 'Calm', 'search' => 'coffee']))
            ->assertOk()
            ->assertSee($todayEntry->title)
            ->assertDontSee($oldEntry->title);
    }

    public function test_invalid_mood_score_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('moods.store'), [
                'mood_score' => 9,
                'mood_label' => 'Calm',
            ])
            ->assertSessionHasErrors('mood_score');
    }
}
