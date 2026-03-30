<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizzinhoSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear tables safely
        DB::table('quiz_run_answers')->truncate();
        DB::table('quiz_runs')->truncate();
        DB::table('answers')->truncate();
        DB::table('questions')->truncate();
        DB::table('topics')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $data = [
            'General Knowledge' => [
                'easy' => [
                    [
                        'q' => 'What is the capital of Latvia?',
                        'a' => ['Riga','Tallinn','Vilnius','Helsinki'],
                        'c' => 0,
                    ],
                    [
                        'q' => 'How many days are in a week?',
                        'a' => ['5','6','7','8'],
                        'c' => 2,
                    ],
                    [
                        'q' => 'Which color is the sky on a clear day?',
                        'a' => ['Green','Blue','Red','Purple'],
                        'c' => 1,
                    ],
                    [
                        'q' => 'Which animal says meow?',
                        'a' => ['Dog','Cat','Cow','Sheep'],
                        'c' => 1,
                    ],
                ],
                'medium' => [
                    [
                        'q' => 'Which planet is known as the Red Planet?',
                        'a' => ['Mars','Venus','Jupiter','Mercury'],
                        'c' => 0,
                    ],
                    [
                        'q' => 'Largest ocean?',
                        'a' => ['Atlantic','Indian','Pacific','Arctic'],
                        'c' => 2,
                    ],
                ],
                'hard' => [
                    [
                        'q' => 'CPU stands for?',
                        'a' => [
                            'Central Processing Unit',
                            'Control Primary Utility',
                            'Compute Performance Usage',
                            'Central Print Unit'
                        ],
                        'c' => 0,
                    ],
                ],
            ],
        ];

        foreach ($data as $topicName => $difficulties) {

            $topic = Topic::create([
                'name' => $topicName,
            ]);

            foreach ($difficulties as $difficulty => $questions) {

                foreach ($questions as $item) {

                    $question = Question::create([
                        'topic_id' => $topic->id,
                        'difficulty' => $difficulty,
                        'question_text' => $item['q'],
                    ]);

                    $answers = [];

                    foreach ($item['a'] as $i => $answerText) {
                        $answers[] = [
                            'question_id' => $question->id,
                            'answer_text' => $answerText,
                            'is_correct' => ($i === $item['c']),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    Answer::insert($answers);
                }
            }
        }
    }
}