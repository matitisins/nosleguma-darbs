<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quiz_run_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_run_id')->constrained('quiz_runs')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('answer_id')->nullable()->constrained('answers')->nullOnDelete();

            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('time_taken_ms')->default(0);

            $table->timestamps();

            $table->unique(['quiz_run_id', 'question_id']); // no repeats inside one run
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_run_answers');
    }
};