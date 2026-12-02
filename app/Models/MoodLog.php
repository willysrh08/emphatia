<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoodLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'mood_score',
        'mood_label',
        'title',
        'notes',
        'tags',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mood_score' => 'integer',
            'tags' => 'array',
        ];
    }

    /**
     * Get the user that owns the mood log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
