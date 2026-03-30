<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizRun extends Model
{
    protected $fillable = [
        'user_id', 'topic_id', 'difficulty', 'mode',
        'score', 'questions_answered', 'is_finished',
        'started_at', 'finished_at',
    ];

    protected $casts = [
        'is_finished' => 'boolean',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizRunAnswer::class);
    }
}