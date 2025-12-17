<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('answers')) {
            Schema::create('answers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('question_id');
                $table->unsignedBigInteger('quiz_id');
                $table->text('answer_text')->nullable();
                $table->json('selected_options')->nullable();
                $table->boolean('is_correct')->default(false);
                $table->integer('points_earned')->default(0);
                $table->timestamps();

                $table->foreign('user_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('cascade');
                      
                $table->foreign('question_id')
                      ->references('id')
                      ->on('questions')
                      ->onDelete('cascade');
                      
                $table->foreign('quiz_id')
                      ->references('id')
                      ->on('quizzes')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};