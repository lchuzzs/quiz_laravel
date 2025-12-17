@extends('layouts.admin')

@section('title', 'Pytania w quizie: ' . $quiz->title)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex items-center text-sm text-gray-500">
            <a href="{{ route('admin.quizzes') }}" class="hover:text-blue-600">Quizy</a>
            <i class="fas fa-chevron-right mx-2"></i>
            <span class="text-gray-700">{{ $quiz->title }}</span>
            <i class="fas fa-chevron-right mx-2"></i>
            <span class="font-medium">Pytania</span>
        </nav>
    </div>
    
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Pytania w quizie: {{ $quiz->title }}</h1>
                <p class="text-gray-600 mt-1">Zarządzaj pytaniami i opcjami odpowiedzi</p>
            </div>
            
            <div class="flex space-x-3">
                <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-edit mr-2"></i>
                    Edytuj quiz
                </a>
                
                <a href="{{ route('admin.questions.create', $quiz->id) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Dodaj pytanie
                </a>
            </div>
        </div>
        
        <!-- Quiz stats -->
        <div class="grid grid-cols-4 gap-4 mt-6">
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-sm text-blue-700">Wszystkie pytania</p>
                <p class="text-2xl font-bold text-blue-800">{{ $quiz->questions->count() }}</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4">
                <p class="text-sm text-green-700">Pojedynczy wybór</p>
                <p class="text-2xl font-bold text-green-800">{{ $quiz->questions->where('question_type', 'single')->count() }}</p>
            </div>
            <div class="bg-purple-50 rounded-lg p-4">
                <p class="text-sm text-purple-700">Wielokrotny wybór</p>
                <p class="text-2xl font-bold text-purple-800">{{ $quiz->questions->where('question_type', 'multiple')->count() }}</p>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4">
                <p class="text-sm text-yellow-700">Pytania tekstowe</p>
                <p class="text-2xl font-bold text-yellow-800">{{ $quiz->questions->where('question_type', 'text')->count() }}</p>
            </div>
        </div>
    </div>
    
    <!-- Questions list -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        @forelse($quiz->questions as $index => $question)
            <div class="border-b border-gray-200 last:border-b-0">
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-start">
                                <span class="bg-blue-100 text-blue-800 text-lg font-bold px-3 py-1 rounded-lg mr-4">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $question->question_text }}</h3>
                                    
                                    <div class="flex items-center mt-2 space-x-4">
                                        <span class="inline-flex items-center px-2 py-1 rounded text-sm {{ 
                                            $question->question_type == 'single' ? 'bg-green-100 text-green-800' : 
                                            ($question->question_type == 'multiple' ? 'bg-purple-100 text-purple-800' : 'bg-yellow-100 text-yellow-800') 
                                        }}">
                                            @if($question->question_type == 'single')
                                                <i class="fas fa-circle mr-1"></i> Pojedynczy wybór
                                            @elseif($question->question_type == 'multiple')
                                                <i class="fas fa-check-double mr-1"></i> Wielokrotny wybór
                                            @else
                                                <i class="fas fa-font mr-1"></i> Tekstowe
                                            @endif
                                        </span>
                                        
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">
                                            <i class="fas fa-star mr-1"></i> {{ $question->points }} punktów
                                        </span>
                                        
                                        <span class="text-sm text-gray-500">
                                            <i class="fas fa-list-ol mr-1"></i> {{ $question->options->count() }} opcji
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Options for non-text questions -->
                            @if($question->question_type !== 'text' && $question->options->count() > 0)
                                <div class="ml-12 mt-4">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Opcje odpowiedzi:</p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        @foreach($question->options as $option)
                                            <div class="flex items-center bg-gray-50 rounded-lg p-3">
                                                <div class="w-6 h-6 rounded-full flex items-center justify-center mr-3 {{ 
                                                    $option->is_correct ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600'
                                                }}">
                                                    {{ $option->order }}
                                                </div>
                                                <span class="flex-1 {{ $option->is_correct ? 'font-medium text-green-700' : 'text-gray-700' }}">
                                                    {{ $option->option_text }}
                                                </span>
                                                @if($option->is_correct)
                                                    <i class="fas fa-check text-green-500 ml-2"></i>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex items-center space-x-2 ml-4">
                            <a href="{{ route('admin.questions.edit', [$quiz->id, $question->id]) }}" 
                               class="text-blue-600 hover:text-blue-800 p-2 rounded hover:bg-blue-50"
                               title="Edytuj">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <form action="{{ route('admin.questions.delete', [$quiz->id, $question->id]) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Czy na pewno chcesz usunąć to pytanie?')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-800 p-2 rounded hover:bg-red-50"
                                        title="Usuń">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-gray-500">
                <i class="fas fa-question-circle text-4xl text-gray-300 mb-3"></i>
                <p class="text-lg">Brak pytań w tym quizie</p>
                <p class="text-sm mt-1">Dodaj pierwsze pytanie, aby użytkownicy mogli rozwiązać quiz</p>
                <a href="{{ route('admin.questions.create', $quiz->id) }}" 
                   class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    <i class="fas fa-plus mr-2"></i>
                    Dodaj pierwsze pytanie
                </a>
            </div>
        @endforelse
    </div>
    
    <!-- Quick actions -->
    @if($quiz->questions->count() > 0)
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-500">
                Łączna liczba punktów: <span class="font-bold text-gray-700">{{ $quiz->questions->sum('points') }}</span>
            </div>
            
            <a href="{{ route('quizzes.show', $quiz->id) }}" 
               class="text-blue-600 hover:text-blue-800 flex items-center"
               target="_blank">
                <i class="fas fa-external-link-alt mr-2"></i>
                Podgląd quizu dla użytkowników
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
    // Add question reordering functionality if needed
    document.addEventListener('DOMContentLoaded', function() {
        // You can add drag-and-drop reordering here
    });
</script>
@endpush
@endsection