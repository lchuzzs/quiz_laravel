@extends('layouts.app')

@section('title', 'Wyniki quizu')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Nagłówek -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Wyniki quizu: {{ $quiz->title }}</h1>
            <p class="text-gray-600">Twój wynik: <span class="font-bold text-blue-600">{{ $totalScore }}/{{ $maxScore }}</span> punktów</p>
            
            <!-- Wynik w procentach -->
            @php
                $percentage = $maxScore > 0 ? round(($totalScore / $maxScore) * 100, 1) : 0;
            @endphp
            
            <div class="mt-4">
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">Twój wynik</span>
                    <span class="text-sm font-medium text-gray-700">{{ $percentage }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="bg-blue-600 h-4 rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
            </div>
        </div>

        <!-- Szczegóły odpowiedzi -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Szczegóły odpowiedzi</h2>
            
            @foreach($userAnswers as $answer)
                <div class="mb-6 pb-6 border-b border-gray-200 last:border-0">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $answer->question->question_text }}</h3>
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $answer->is_correct ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $answer->is_correct ? '+'.$answer->points_earned.' pkt' : '0 pkt' }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <p class="text-gray-700 font-medium mb-1">Twoja odpowiedź:</p>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            @if($answer->selected_options)
                                @php
                                    $selectedOptions = json_decode($answer->selected_options);
                                @endphp
                                @if(is_array($selectedOptions))
                                    <ul class="list-disc pl-5">
                                        @foreach($selectedOptions as $optionId)
                                            @php
                                                $option = $answer->question->options->firstWhere('id', $optionId);
                                            @endphp
                                            @if($option)
                                                <li class="{{ $option->is_correct ? 'text-green-600' : 'text-red-600' }}">{{ $option->option_text }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @else
                                    <p>{{ $answer->answer_text }}</p>
                                @endif
                            @else
                                <p>{{ $answer->answer_text }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if(!$answer->is_correct && $answer->question->question_type != 'text')
                        <div>
                            <p class="text-gray-700 font-medium mb-1">Poprawne odpowiedzi:</p>
                            <div class="bg-green-50 p-3 rounded-lg">
                                @foreach($answer->question->options->where('is_correct', true) as $correctOption)
                                    <p class="text-green-700">{{ $correctOption->option_text }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Przyciski akcji -->
        <div class="flex justify-between">
            <!--<a href="{{ route('quizzes.leaderboard', $quiz->id) }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 px-6 rounded-lg transition">
                <i class="fas fa-trophy mr-2"></i>Tablica wyników
            </a>-->
            
            <div class="flex space-x-4">
                <a href="{{ route('quizzes.start', $quiz->id) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition">
                    <i class="fas fa-redo mr-2"></i>Spróbuj ponownie
                </a>
                <a href="{{ route('quizzes.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-3 px-6 rounded-lg transition">
                    <i class="fas fa-home mr-2"></i>Strona główna
                </a>
            </div>
        </div>
    </div>
</div>
@endsection