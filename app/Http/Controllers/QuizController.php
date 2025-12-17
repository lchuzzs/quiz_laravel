<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Answer;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
     public function index()
    {
        $quizzes = \App\Models\Quiz::withCount('questions')
                    ->latest()
                    ->get();
        
        return view('quizzes.index', compact('quizzes'));
    }
    // Страница квиза с информацией
    public function show($id)
    {
        $quiz = Quiz::with(['questions' => function($query) {
            $query->with('options')->orderBy('order');
        }])->findOrFail($id);

        // Проверяем, завершил ли пользователь квиз
        $completed = false;
        $userScore = 0;
        
        if (Auth::check()) {
            $userAnswers = Answer::where('user_id', Auth::id())
                                ->where('quiz_id', $id)
                                ->count();
            $completed = $userAnswers > 0;
            
            if ($completed) {
                $userScore = Answer::where('user_id', Auth::id())
                                  ->where('quiz_id', $id)
                                  ->sum('points_earned');
            }
        }

        return view('quizzes.show', compact('quiz', 'completed', 'userScore'));
    }

    // Страница прохождения квиза
public function start($id)
{
    try {
        $quiz = Quiz::with(['questions' => function($query) {
            $query->with('options')->orderBy('order');
        }])->findOrFail($id);
    } catch (\Exception $e) {
        // Если ошибка, загрузить без опций
        $quiz = Quiz::with('questions')->findOrFail($id);
        
        // Добавить пустые опции к вопросам
        foreach ($quiz->questions as $question) {
            $question->options = collect([]);
        }
    }

    // Удаляем предыдущие ответы при повторной попытке
    if (Auth::check()) {
        Answer::where('user_id', Auth::id())
              ->where('quiz_id', $id)
              ->delete();
    }

    return view('quizzes.start', compact('quiz'));
}
    // Обработка ответов
    public function submit(Request $request, $id)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($id);
        
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $totalScore = 0;
        $answersData = [];

        foreach ($quiz->questions as $question) {
            $userAnswer = null;
            $isCorrect = false;
            $pointsEarned = 0;

            switch ($question->question_type) {
                case 'single':
                    $selectedOptionId = $request->input('question_'.$question->id);
                    if ($selectedOptionId) {
                        $selectedOption = $question->options->find($selectedOptionId);
                        $isCorrect = $selectedOption ? $selectedOption->is_correct : false;
                        $pointsEarned = $isCorrect ? $question->points : 0;
                        $userAnswer = $selectedOption ? $selectedOption->option_text : '';
                    }
                    break;

                case 'multiple':
                    $selectedOptionIds = $request->input('question_'.$question->id, []);
                    $correctOptions = $question->options->where('is_correct', true);
                    
                    $allCorrectSelected = $correctOptions->count() > 0 && 
                                         $correctOptions->count() == count(array_intersect(
                                             $correctOptions->pluck('id')->toArray(),
                                             $selectedOptionIds
                                         ));
                    
                    $noIncorrectSelected = empty(array_diff(
                        $selectedOptionIds,
                        $question->options->where('is_correct', true)->pluck('id')->toArray()
                    ));
                    
                    $isCorrect = $allCorrectSelected && $noIncorrectSelected;
                    $pointsEarned = $isCorrect ? $question->points : 0;
                    $userAnswer = json_encode($selectedOptionIds);
                    break;

                case 'text':
                    $userAnswer = $request->input('question_'.$question->id);
                    // Для текстовых вопросов можно добавить проверку
                    $isCorrect = true; // или ваша логика проверки
                    $pointsEarned = $isCorrect ? $question->points : 0;
                    break;
            }

            Answer::create([
                'user_id' => Auth::id(),
                'question_id' => $question->id,
                'quiz_id' => $quiz->id,
                'answer_text' => is_array($userAnswer) ? json_encode($userAnswer) : $userAnswer,
                'selected_options' => is_array($userAnswer) ? $userAnswer : null,
                'is_correct' => $isCorrect,
                'points_earned' => $pointsEarned,
            ]);

            $totalScore += $pointsEarned;
            $answersData[$question->id] = [
                'is_correct' => $isCorrect,
                'correct_answer' => $question->options->where('is_correct', true)->pluck('option_text')->toArray()
            ];
        }

        return redirect()->route('quizzes.results', $id)
                         ->with([
                             'score' => $totalScore,
                             'max_score' => $quiz->max_score,
                             'answers_data' => $answersData
                         ]);
    }

    // Результаты квиза
    public function results($id)
    {
        $quiz = Quiz::findOrFail($id);
        
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userAnswers = Answer::where('user_id', Auth::id())
                            ->where('quiz_id', $id)
                            ->with('question.options')
                            ->get();

        $totalScore = $userAnswers->sum('points_earned');
        $maxScore = $quiz->max_score;

        return view('quizzes.results', compact('quiz', 'userAnswers', 'totalScore', 'maxScore'));
    }

    // Лидерборд
    public function leaderboard($id)
    {
        $quiz = Quiz::findOrFail($id);
        
        $leaderboard = Answer::select('user_id')
            ->selectRaw('SUM(points_earned) as total_score')
            ->where('quiz_id', $id)
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();

        return view('quizzes.leaderboard', compact('quiz', 'leaderboard'));
    }
}