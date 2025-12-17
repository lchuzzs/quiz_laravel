@extends('layouts.admin')

@section('title', 'Zarządzanie quizami')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Zarządzanie quizami</h1>
    <a href="{{ route('admin.quizzes.create') }}" 
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Dodaj nowy quiz
    </a>
</div>

<!-- Search and filter -->
<div class="bg-white rounded-lg shadow-sm p-4 mb-6">
    <div class="flex items-center justify-between">
        <form method="GET" class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" 
                       name="search" 
                       placeholder="Szukaj quizu..." 
                       value="{{ request('search') }}"
                       class="border border-gray-300 rounded-lg px-4 py-2 pl-10 w-64 focus:border-blue-500 focus:ring focus:ring-blue-200">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <select name="status" 
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500">
                <option value="">Wszystkie statusy</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktywne</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nieaktywne</option>
            </select>
            
            <button type="submit" 
                    class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg">
                Filtruj
            </button>
            
            @if(request()->has('search') || request()->has('status'))
                <a href="{{ route('admin.quizzes') }}" 
                   class="text-gray-600 hover:text-gray-800">
                    Wyczyść filtry
                </a>
            @endif
        </form>
        
        <div class="text-sm text-gray-500">
            Razem: {{ $quizzes->total() }} quizów
        </div>
    </div>
</div>

<!-- Quizzes table -->
<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Quiz
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Pytania
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Data utworzenia
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Akcje
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($quizzes as $quiz)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($quiz->cover_image)
                                <img src="{{ asset('storage/' . $quiz->cover_image) }}" 
                                     alt="{{ $quiz->title }}" 
                                     class="w-12 h-12 object-cover rounded-lg mr-4">
                            @else
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-question-circle text-blue-600"></i>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-900">{{ $quiz->title }}</p>
                                <p class="text-sm text-gray-500 truncate max-w-xs">{{ $quiz->description }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $quiz->questions_count ?? 0 }} pytań
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $quiz->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $quiz->is_active ? 'Aktywny' : 'Nieaktywny' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $quiz->created_at->format('d.m.Y H:i') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('quizzes.show', $quiz->id) }}" 
                               class="text-blue-600 hover:text-blue-800" 
                               title="Podgląd">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <a href="{{ route('admin.quiz.questions', $quiz->id) }}" 
                               class="text-green-600 hover:text-green-800" 
                               title="Pytania">
                                <i class="fas fa-list"></i>
                            </a>
                            
                            <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" 
                               class="text-yellow-600 hover:text-yellow-800" 
                               title="Edytuj">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <form action="{{ route('admin.quizzes.delete', $quiz->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Czy na pewno chcesz usunąć ten quiz? Wszystkie powiązane pytania i odpowiedzi zostaną usunięte.')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-800"
                                        title="Usuń">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-question-circle text-4xl text-gray-300 mb-3"></i>
                        <p class="text-lg">Brak quizów</p>
                        <p class="text-sm mt-1">Dodaj pierwszy quiz, aby rozpocząć</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <!-- Pagination -->
    @if($quizzes->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $quizzes->links() }}
        </div>
    @endif
</div>

<!-- Quick stats -->
<div class="grid grid-cols-3 gap-4 mt-6">
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Aktywne quizy</p>
        <p class="text-2xl font-bold text-green-600">
            {{ $quizzes->where('is_active', true)->count() }}
        </p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Wszystkie pytania</p>
        <p class="text-2xl font-bold text-blue-600">
            {{ $quizzes->sum('questions_count') }}
        </p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Średnio pytań/quiz</p>
        <p class="text-2xl font-bold text-purple-600">
            {{ $quizzes->count() > 0 ? round($quizzes->sum('questions_count') / $quizzes->count(), 1) : 0 }}
        </p>
    </div>
</div>
@endsection