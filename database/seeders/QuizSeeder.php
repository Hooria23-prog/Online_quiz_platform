<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Quiz, Question, Option};

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        // Create quiz
        $quiz = Quiz::create([
            'title' => 'Basic PHP Quiz',
            'description' => 'A simple PHP fundamentals quiz.',
            'time_limit_minutes' => 10,
            'published' => true,
            'user_id' => 1, // assuming Test User has ID = 1
        ]);

        // Question 1
        $q1 = $quiz->questions()->create([
            'text' => 'What does PHP stand for?',
            'type' => 'single'
        ]);

        $q1->options()->createMany([
            ['text' => 'Personal Home Page', 'is_correct' => false],
            ['text' => 'PHP: Hypertext Preprocessor', 'is_correct' => true],
            ['text' => 'Private Home Page', 'is_correct' => false],
        ]);

        // Question 2
        $q2 = $quiz->questions()->create([
            'text' => 'Which symbol is used to declare a variable in PHP?',
            'type' => 'single'
        ]);

        $q2->options()->createMany([
            ['text' => '$', 'is_correct' => true],
            ['text' => '#', 'is_correct' => false],
            ['text' => '@', 'is_correct' => false],
        ]);
    }
}
