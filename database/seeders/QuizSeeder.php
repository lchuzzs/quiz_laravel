<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $quizzes = [
            [
                'title' => 'Основы программирования',
                'description' => 'Проверьте свои знания основ программирования: переменные, циклы, функции и ООП.',
                'time_limit' => 30,
                'total_points' => 100,
                'is_published' => true,
            ],
            [
                'title' => 'История России',
                'description' => 'Тест на знание важных исторических событий России от древности до современности.',
                'time_limit' => 45,
                'total_points' => 150,
                'is_published' => true,
            ],
            [
                'title' => 'Английский язык для начинающих',
                'description' => 'Проверьте свой уровень английского языка: грамматика, словарный запас, времена.',
                'time_limit' => 25,
                'total_points' => 80,
                'is_published' => true,
            ],
            [
                'title' => 'География мира',
                'description' => 'Знаете ли вы столицы, флаги и расположение стран мира? Проверьте себя!',
                'time_limit' => 35,
                'total_points' => 120,
                'is_published' => true,
            ],
            [
                'title' => 'Математика для всех',
                'description' => 'Простые и сложные математические задачи для проверки логического мышления.',
                'time_limit' => 40,
                'total_points' => 200,
                'is_published' => true,
            ],
        ];

        foreach ($quizzes as $quizData) {
            Quiz::create($quizData);
        }
        
        $this->command->info('Добавлено ' . count($quizzes) . ' тестовых квизов.');
    }
}