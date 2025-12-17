<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AdminController;

// Главная страница
Route::get('/', function () {
    return redirect()->route('quizzes.index');
});

Route::get('/quizzes/{id}/results', [QuizController::class, 'results'])
    ->name('quizzes.results');

// Аутентификация
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Quizzes management
    Route::get('/quizzes', [AdminController::class, 'quizzes'])->name('quizzes');
    Route::get('/quizzes/create', [AdminController::class, 'createQuiz'])->name('quizzes.create');
    Route::post('/quizzes', [AdminController::class, 'storeQuiz'])->name('quizzes.store');
    Route::get('/quizzes/{id}/edit', [AdminController::class, 'editQuiz'])->name('quizzes.edit');
    Route::put('/quizzes/{id}', [AdminController::class, 'updateQuiz'])->name('quizzes.update');
    Route::delete('/quizzes/{id}', [AdminController::class, 'deleteQuiz'])->name('quizzes.delete');
    
    // Questions management
    Route::get('/quizzes/{quizId}/questions', [AdminController::class, 'quizQuestions'])->name('quiz.questions');
    Route::get('/quizzes/{quizId}/questions/create', [AdminController::class, 'createQuestion'])->name('questions.create');
    Route::post('/quizzes/{quizId}/questions', [AdminController::class, 'storeQuestion'])->name('questions.store');
    Route::get('/quizzes/{quizId}/questions/{questionId}/edit', [AdminController::class, 'editQuestion'])->name('questions.edit');
    Route::put('/quizzes/{quizId}/questions/{questionId}', [AdminController::class, 'updateQuestion'])->name('questions.update');
    Route::delete('/quizzes/{quizId}/questions/{questionId}', [AdminController::class, 'deleteQuestion'])->name('questions.delete');
    
    // Users management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{userId}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role');
});

// Выход (только для аутентифицированных)
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// Маршруты для квизов (публичные - можно просматривать без входа)
Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
Route::get('/quizzes/{id}', [QuizController::class, 'show'])->name('quizzes.show');
Route::get('/quizzes/{id}/leaderboard', [QuizController::class, 'leaderboard'])->name('quizzes.leaderboard');

// Защищенные маршруты для квизов (требуется аутентификация)
Route::middleware('auth')->group(function () {
    Route::get('/quizzes/{id}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::post('/quizzes/{id}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{id}/results', [QuizController::class, 'results'])->name('quizzes.results');
});
// Общедоступные маршруты (если есть)
Route::get('/about', function () {
    return view('about');
})->name('about');

// Редирект для неаутентифицированных пользователей
Route::get('/dashboard', function () {
    return redirect()->route('quizzes.index');
})->middleware('auth');