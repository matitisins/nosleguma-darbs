<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeedController extends Controller
{
    // Simple seed endpoint for MVP. Protect it via middleware 'auth' + 'verified' (and optionally admin).
    public function seed()
    {
        // Create a few topics and questions so you can play immediately
        $topic = Topic::firstOrCreate(['name' => 'General Knowledge']);

        $q1 = Question::create([
            'topic_id' => $topic->id,
            'difficulty' => 'easy',
            'question_text' => 'What is the capital of Latvia?',
        ]);
        Answer::insert([
            ['question_id' => $q1->id, 'answer_text' => 'Riga', 'is_correct' => true, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q1->id, 'answer_text' => 'Tallinn', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q1->id, 'answer_text' => 'Vilnius', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q1->id, 'answer_text' => 'Helsinki', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $q2 = Question::create([
            'topic_id' => $topic->id,
            'difficulty' => 'medium',
            'question_text' => 'Which planet is known as the Red Planet?',
        ]);
        Answer::insert([
            ['question_id' => $q2->id, 'answer_text' => 'Mars', 'is_correct' => true, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q2->id, 'answer_text' => 'Venus', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q2->id, 'answer_text' => 'Jupiter', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q2->id, 'answer_text' => 'Mercury', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $q3 = Question::create([
            'topic_id' => $topic->id,
            'difficulty' => 'hard',
            'question_text' => 'In computing, what does “CPU” stand for?',
        ]);
        Answer::insert([
            ['question_id' => $q3->id, 'answer_text' => 'Central Processing Unit', 'is_correct' => true, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q3->id, 'answer_text' => 'Control Primary Utility', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q3->id, 'answer_text' => 'Compute Performance Usage', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q3->id, 'answer_text' => 'Central Print Unit', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        return redirect()->route('quiz.home')->with('status', 'Seeded sample questions!');
    }
}