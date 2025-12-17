@extends('layouts.app')

@section('title', 'Wszystkie Quizy')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">Witam w LQuiz!</h1>
    <p class="text-gray-600">Wybierz quiz i sprawdź swoją wiedzę</p>
</div>


<!-- Siatka quizów -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Dostępne quizy</h2>
    @if($quizzes->isEmpty())
        <div class="bg-white rounded-xl shadow-lg p-8 text-center">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Brak dodanych quizów</h3>
            <p class="text-gray-500">Wkrótce pojawią się tutaj ciekawe testy!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($quizzes as $quiz)
                <div class="quiz-card bg-white rounded-xl shadow-lg overflow-hidden">
                    @if($quiz->cover_image)
                        <img src="{{ asset('storage/' . $quiz->cover_image) }}" 
                             alt="{{ $quiz->title }}" 
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-r from--500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-question-circle text-white text-6xl"></i>
                        </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-gray-800">{{ $quiz->title }}</h3>
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $quiz->questions_count }} pytań
                            </span>
                        </div>
                        
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ $quiz->description }}</p>
                        
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center text-gray-500">
                                <i class="fas fa-clock mr-2"></i>
                                <span>{{ $quiz->time_limit ? $quiz->time_limit . ' min' : 'Bez limitu' }}</span>
                            </div>
                            <div class="flex items-center text-gray-500">
                                <i class="fas fa-star mr-2"></i>
                                <span>{{ $quiz->total_points }} punktów</span>
                            </div>
                        </div>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('quizzes.show', $quiz->id) }}" 
                               class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-lg text-center transition">
                                <i class="fas fa-info-circle mr-2"></i>Szczegóły
                            </a>
                            <a href="{{ route('quizzes.start', $quiz->id) }}" 
                               class="flex-1 bg-pink-600 hover:bg-pink-700 text-white font-medium py-2 px-4 rounded-lg text-center transition">
                                <i class="fas fa-play mr-2"></i>Rozpocznij
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>


@endsection