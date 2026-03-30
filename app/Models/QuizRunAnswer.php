<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizRunAnswer extends Model
{
    protected $fillable = [
        'quiz_run_id', 'question_id', 'answer_id',
        'is_correct', 'time_taken_ms'
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(QuizRun::class, 'quiz_run_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function answer(): BelongsTo
    {
        return $this->belongsTo(Answer::class);
    }
}