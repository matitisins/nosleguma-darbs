<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/questions', function (Request $request) {
    $response = Http::get("https://opentdb.com/api.php", [
        'amount' => 10,
        'category' => $request->query('category_id'),
        'difficulty' => $request->query('difficulty', 'medium'),
        'type' => 'multiple'
    ]);

    if ($response->successful() && $response->json()['response_code'] == 0) {
        return collect($response->json()['results'])->map(function ($q) {
            $options = array_merge($q['incorrect_answers'], [$q['correct_answer']]);
            shuffle($options);
            return [
                'question_text' => html_entity_decode($q['question']),
                'correct_answer' => html_entity_decode($q['correct_answer']),
                'options' => array_map('html_entity_decode', $options),
            ];
        });
    }

    return response()->json(['error' => 'API Busy'], 429);
});