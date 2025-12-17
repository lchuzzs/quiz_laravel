<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * высветль панель администрацийну
     */
    public function dashboard()
    {
        $stats = [
            'total_quizzes' => Quiz::count(),
            'total_questions' => Question::count(),
            'total_users' => User::count(),
            'active_quizzes' => Quiz::where('is_active', true)->count(),
        ];

        $recentQuizzes = Quiz::latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentQuizzes', 'recentUsers'));
    }

    /**
     * листа вшистких квизув для админа
     */
    public function quizzes()
    {
        $quizzes = Quiz::withCount('questions')->latest()->paginate(10);
        return view('admin.quizzes.index', compact('quizzes'));
    }

    /**
     * высветлить формуляж твожения квизу
     */
    public function createQuiz()
    {
        return view('admin.quizzes.create');
    }

    /**
     *  сохранить новый квиз
     */
    public function storeQuiz(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'time_limit' => 'nullable|integer|min:1',
            'max_score' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('quiz_covers', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Quiz::create($validated);

        return redirect()->route('admin.quizzes')
            ->with('success', 'Quiz został utworzony pomyślnie.');
    }

    /**
     * высветл формуляж едыции квизу
     */
    public function editQuiz($id)
    {
        $quiz = Quiz::findOrFail($id);
        return view('admin.quizzes.edit', compact('quiz'));
    }

    /**
     * актуализуй квиз 
     */
    public function updateQuiz(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'time_limit' => 'nullable|integer|min:1',
            'max_score' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            // усунь стары образек если истнее
            if ($quiz->cover_image) {
                Storage::disk('public')->delete($quiz->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('quiz_covers', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $quiz->update($validated);

        return redirect()->route('admin.quizzes')
            ->with('success', 'Quiz został zaktualizowany pomyślnie.');
    }

    /**
     * усунь квиз
     */
    public function deleteQuiz($id)
    {
        $quiz = Quiz::findOrFail($id);

        // усунь образек если истнее
        if ($quiz->cover_image) {
            Storage::disk('public')->delete($quiz->cover_image);
        }

        $quiz->delete();

        return redirect()->route('admin.quizzes')
            ->with('success', 'Quiz został usunięty pomyślnie.');
    }

    /**
     *пытаня в квизе
     */
    public function quizQuestions($quizId)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($quizId);
        return view('admin.questions.index', compact('quiz'));
    }

    /**
     * высветл формуляж твожения пытання
     */
    public function createQuestion($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        return view('admin.questions.create', compact('quiz'));
    }

    /**
     * запиш нове пытання
     */
    public function storeQuestion(Request $request, $quizId)
    {
        $quiz = Quiz::findOrFail($quizId);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:single,multiple,text',
            'points' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
        ]);

        $question = $quiz->questions()->create($validated);

        // если пытанне ма опцие (ние текстове)
        if ($request->question_type !== 'text') {
            $options = $request->input('options', []);
            $correctAnswers = $request->input('correct_options', []);

            foreach ($options as $index => $optionText) {
                if (!empty($optionText)) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct' => in_array($index, $correctAnswers),
                        'order' => $index + 1,
                    ]);
                }
            }
        }

        return redirect()->route('admin.quiz.questions', $quizId)
            ->with('success', 'Pytanie zostało dodane pomyślnie.');
    }

    /**
     * высветл формуляж твожения пытання
     */
    public function editQuestion($quizId, $questionId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $question = Question::with('options')->findOrFail($questionId);
        return view('admin.questions.edit', compact('quiz', 'question'));
    }

    /**
     * актуализуй пытанне
     */
    public function updateQuestion(Request $request, $quizId, $questionId)
    {
        $question = Question::findOrFail($questionId);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:single,multiple,text',
            'points' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
        ]);

        $question->update($validated);

        // усунь старе опции
        $question->options()->delete();

        // додай нове опцие если ние ест то пытание текстове
        if ($request->question_type !== 'text') {
            $options = $request->input('options', []);
            $correctAnswers = $request->input('correct_options', []);

            foreach ($options as $index => $optionText) {
                if (!empty($optionText)) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct' => in_array($index, $correctAnswers),
                        'order' => $index + 1,
                    ]);
                }
            }
        }

        return redirect()->route('admin.quiz.questions', $quizId)
            ->with('success', 'Pytanie zostało zaktualizowane pomyślnie.');
    }

    /**
     * усунь пытанние
     */
    public function deleteQuestion($quizId, $questionId)
    {
        $question = Question::findOrFail($questionId);
        $question->delete();

        return redirect()->route('admin.quiz.questions', $quizId)
            ->with('success', 'Pytanie zostało usunięte pomyślnie.');
    }

    /**
     * листа ужитковников
     */
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * змиень роле ужитковникув
     */
    public function updateUserRole(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        $request->validate([
            'role' => 'required|in:user,admin',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.users')
            ->with('success', 'Rola użytkownika została zmieniona.');
    }
}