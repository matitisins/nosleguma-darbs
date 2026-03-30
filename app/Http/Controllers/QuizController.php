<?php

namespace App\Http\Controllers;

use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class QuizController extends Controller
{
    private $apiCategories = [
        'General Knowledge' => 9,
        'Science' => 17,
        'History' => 23,
        'Geography' => 22,
        'Sports' => 21,
        'Music' => 12,
        'Movies' => 11,
        'Animals' => 27,
        'Technology' => 18,
        'Vehicles' => 28,
    ];

    public function index() {
        $topics = collect($this->apiCategories)->map(fn($id, $name) => [
            'id' => $id, 
            'name' => $name
        ])->values();

        return view('dashboard', ['topics' => $topics]);
    }

    public function start(Request $request) {
        $difficulty = strtolower(explode(' ', trim($request->difficulty))[0]);

        $response = Http::get('https://opentdb.com/api.php', [
            'amount' => 10,
            'category' => $request->category_id,
            'difficulty' => $difficulty,
            'type' => 'multiple'
        ]);

        $data = $response->json();

        if ($response->successful() && isset($data['results']) && count($data['results']) > 0) {
            $localQuestions = collect($data['results'])->map(function($q) {
                $options = array_merge($q['incorrect_answers'], [$q['correct_answer']]);
                shuffle($options);
                
                return [
                    'question' => html_entity_decode($q['question'], ENT_QUOTES),
                    'answers' => array_map(fn($a) => html_entity_decode($a, ENT_QUOTES), $options),
                    'correct' => html_entity_decode($q['correct_answer'], ENT_QUOTES)
                ];
            });

            return view('quiz.play', [
                'localQuestions' => $localQuestions,
                'topic_name' => $request->topic_name,
                'difficulty' => $difficulty
            ]);
        }

        return redirect()->route('dashboard')->with('error', 'Trivia API is busy. Try again in 5 seconds.');
    }

    public function leaderboard(Request $request) {
        $query = Score::with('user');
        
        if ($request->filled('topic') && $request->topic !== 'Global') {
            $query->where('topic', $request->topic);
        }
        if ($request->filled('difficulty') && $request->difficulty !== 'All') {
            $query->where('difficulty', $request->difficulty);
        }

        $topics = collect($this->apiCategories)->map(fn($id, $name) => ['name' => $name])->values();

        return view('quiz.leaderboard', [
            'scores' => $query->orderBy('points', 'desc')->paginate(15)->withQueryString(),
            'availableTopics' => $topics,
            'currentTopic' => $request->query('topic', 'Global'),
            'currentDiff' => $request->query('difficulty', 'All')
        ]);
    }

    public function submitScore(Request $request) {
        Score::create([
            'user_id' => Auth::id(),
            'points' => (int)$request->points,
            'topic' => $request->topic,
            'difficulty' => $request->difficulty,
        ]);
        return response()->json(['success' => true]);
    }
}