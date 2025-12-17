@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Nawigacja okruszkowa -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
            <li><a href="{{ route('quizzes.index') }}" class="hover:text-blue-600">Strona główna</a></li>
            <li><i class="fas fa-chevron-right"></i></li>
            <li class="text-gray-800 font-medium">{{ $quiz->title }}</li>
        </ol>
    </nav>

    <!-- Nagłówek quizu -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
        <div class="md:flex">
            @if($quiz->cover_image)
                <div class="md:w-1/3">
                    <img src="{{ asset('storage/' . $quiz->cover_image) }}" 
                         alt="{{ $quiz->title }}" 
                         class="w-full h-64 md:h-full object-cover">
                </div>
            @endif
            <div class="{{ $quiz->cover_image ? 'md:w-2/3' : 'w-full' }} p-8">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $quiz->title }}</h1>
                        <p class="text-gray-600 mb-4">{{ $quiz->description }}</p>
                    </div>
                    @if($completed)
                        <span class="bg-green-100 text-green-800 text-sm font-semibold px-3 py-1 rounded-full">
                            <i class="fas fa-check mr-1"></i>Ukończony
                        </span>
                    @endif
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $quiz->question_count }}</div>
                        <div class="text-gray-500 text-sm">Pytań</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $quiz->time_limit ?? '∞' }}</div>
                        <div class="text-gray-500 text-sm">Minut</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $quiz->max_score }}</div>
                        <div class="text-gray-500 text-sm">Punktów</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-yellow-600">{{ $quiz->answers->count() }}</div>
                        <div class="text-gray-500 text-sm">Użytkowników przeszło</div>
                    </div>
                </div>
                
                <div class="flex space-x-4">
                    @if($completed)
                        <a href="{{ route('quizzes.results', $quiz->id) }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition flex items-center">
                            <i class="fas fa-chart-bar mr-2"></i>Moje wyniki
                        </a>
                      <!--  <a href="{{ route('quizzes.leaderboard', $quiz->id) }}" 
                           class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 px-6 rounded-lg transition flex items-center">
                            <i class="fas fa-trophy mr-2"></i>Tablica wyników
                        </a>-->
                    @else
                        <a href="{{ route('quizzes.start', $quiz->id) }}" 
                           class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-8 rounded-lg transition flex items-center text-lg">
                            <i class="fas fa-play mr-3"></i>Rozpocznij quiz
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Lista pytań (podgląd) -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-list-ol mr-3 text-blue-600"></i>Pytania w quizie
        </h2>
        
        <div class="space-y-4">
            @foreach($quiz->questions as $index => $question)
                <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-semibold text-gray-800">
                            <span class="bg-blue-100 text-blue-800 text-sm font-bold px-2 py-1 rounded mr-2">
                                {{ $index + 1 }}
                            </span>
                            {{ $question->question_text }}
                        </h3>
                        <span class="text-sm text-gray-500">{{ $question->points }} punktów</span>
                    </div>
                    
                    @if($question->options->count() > 0)
                        <div class="ml-8 mt-2">
                            <p class="text-sm text-gray-500 mb-1">Opcje odpowiedzi:</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                @foreach($question->options as $option)
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full {{ $option->is_correct ? 'bg-green-500' : 'bg-gray-300' }} mr-2"></div>
                                        <span class="text-gray-700">{{ $option->option_text }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Informacje dodatkowe -->
    @if($quiz->instructions || $quiz->created_at)
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-info-circle mr-3 text-blue-600"></i>Informacje
        </h2>
        
        <div class="space-y-4">
            @if($quiz->instructions)
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">Instrukcje:</h3>
                <p class="text-gray-600">{{ $quiz->instructions }}</p>
            </div>
            @endif
            
            @if($quiz->created_at)
            <div class="text-sm text-gray-500">
                <i class="far fa-calendar-alt mr-2"></i>
                Quiz utworzono: {{ $quiz->created_at->format('d.m.Y H:i') }}
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Przycisk powrotu -->
    <div class="text-center mb-8">
        <a href="{{ route('quizzes.index') }}" 
           class="inline-flex items-center text-gray-600 hover:text-gray-800 transition">
            <i class="fas fa-arrow-left mr-2"></i>
            Powrót do listy quizów
        </a>
    </div>
</div>

@endsection