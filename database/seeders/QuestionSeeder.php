<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $externalData = [
            ['topic' => 'Geography', 'diff' => 'easy', 'q' => 'What is the capital of France?', 'opts' => ['Paris', 'Lyon', 'Marseille', 'Berlin'], 'ans' => 'Paris'],
            ['topic' => 'Geography', 'diff' => 'easy', 'q' => 'Which ocean is to the West of Europe?', 'opts' => ['Pacific', 'Indian', 'Atlantic', 'Arctic'], 'ans' => 'Atlantic'],
        ];

        foreach ($externalData as $item) {
            Question::updateOrCreate(
                ['question_text' => $item['q']], 
                [
                    'topic' => $item['topic'],
                    'difficulty' => $item['diff'],
                    'options' => json_encode($item['opts']),
                    'correct_answer' => $item['ans'],
                ]
            );
        }
    }
}