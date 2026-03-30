<?php

namespace App\Http\Controllers;

use App\Models\QuizRun;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'topic_id' => ['nullable', 'exists:topics,id'],
            'difficulty' => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
            'mode' => ['nullable', Rule::in(['classic', 'survive'])],
        ]);

        $topics = Topic::orderBy('name')->get();

        $q = QuizRun::query()
            ->where('is_finished', true)
            ->whereNotNull('user_id')
            ->with(['user.profile', 'topic']);

        if (!empty($data['topic_id'])) $q->where('topic_id', $data['topic_id']);
        if (!empty($data['difficulty'])) $q->where('difficulty', $data['difficulty']);
        if (!empty($data['mode'])) $q->where('mode', $data['mode']);

        $top = $q->orderByDesc('score')
            ->orderByDesc('questions_answered')
            ->limit(50)
            ->get();

        return view('leaderboard.index', [
            'topics' => $topics,
            'top' => $top,
            'filters' => $data,
        ]);
    }
}