```blade
@extends('layouts.app')

@section('title', 'Rozwiązywanie quizu: ' . $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Nagłówek i timer -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $quiz->title }}</h1>
                <p class="text-gray-600">Odpowiadaj na pytania uważnie</p>
            </div>
            
            @if($quiz->time_limit)
                <div class="mt-4 md:mt-0">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-red-600 text-xl mr-3"></i>
                            <div>
                                <p class="text-sm text-gray-600">Pozostało czasu:</p>
                                <p id="timer" class="text-2xl font-bold text-red-600">{{ $quiz->time_limit }}:00</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Pasek postępu -->
        <div class="mb-4">
            <div class="flex justify-between text-sm text-gray-600 mb-2">
                <span>Postęp</span>
                <span><span id="current-question">1</span> z {{ $quiz->questions->count() }}</span>
            </div>
            <div class="progress-bar bg-gray-200 rounded-full h-2">
                <div id="progress-fill" class="progress-fill h-full bg-green-500 rounded-full" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <!-- Formularz pytań -->
    <form id="quiz-form" action="{{ route('quizzes.submit', $quiz->id) }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            @foreach($quiz->questions as $index => $question)
                <div class="question-card bg-white rounded-xl shadow-lg p-6" data-question-id="{{ $question->id }}">
                    <!-- Nagłówek pytania -->
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-start">
                            <span class="bg-blue-100 text-blue-800 text-lg font-bold px-3 py-1 rounded-lg mr-4">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $question->question_text }}</h3>
                                <div class="flex items-center text-gray-500">
                                    <span class="bg-gray-100 px-2 py-1 rounded text-sm mr-3">
                                        {{ $question->points }} punktów
                                    </span>
                                    @if($question->question_type == 'single')
                                        <span class="text-sm">Wybierz jedną opcję</span>
                                    @elseif($question->question_type == 'multiple')
                                        <span class="text-sm">Wybierz kilka opcji</span>
                                    @else
                                        <span class="text-sm">Wpisz tekst</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Opcje odpowiedzi -->
                    <div class="ml-12">
                        @if($question->question_type == 'single')
                            <div class="space-y-3">
                                @foreach($question->options as $option)
                                    <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 cursor-pointer transition">
                                        <input type="radio" 
                                               name="question_{{ $question->id }}" 
                                               value="{{ $option->id }}"
                                               class="h-5 w-5 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-gray-700">{{ $option->option_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                            
                        @elseif($question->question_type == 'multiple')
                            <div class="space-y-3">
                                @foreach($question->options as $option)
                                    <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 cursor-pointer transition">
                                        <input type="checkbox" 
                                               name="question_{{ $question->id }}[]" 
                                               value="{{ $option->id }}"
                                               class="h-5 w-5 text-blue-600 rounded focus:ring-blue-500">
                                        <span class="ml-3 text-gray-700">{{ $option->option_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                            
                        @else
                            <textarea name="question_{{ $question->id }}" 
                                      rows="4"
                                      class="w-full border border-gray-300 rounded-lg p-4 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                      placeholder="Wpisz swoją odpowiedź tutaj..."></textarea>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Przyciski wysyłania -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-center">
                <a href="{{ route('quizzes.show', $quiz->id) }}" 
                   class="text-gray-600 hover:text-gray-800 font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Powrót do quizu
                </a>
                
                <div class="flex space-x-4">
                    <button type="button" 
                            onclick="window.location.reload()"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-3 px-6 rounded-lg transition">
                        <i class="fas fa-redo mr-2"></i>Zresetuj
                    </button>
                    
                    <button type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-8 rounded-lg transition flex items-center">
                        <i class="fas fa-paper-plane mr-3"></i>Zakończ quiz
                    </button>
                </div>
            </div>
            
            <div class="mt-4 text-center text-sm text-gray-500">
                <p><i class="fas fa-exclamation-circle mr-2"></i>Po wysłaniu nie będzie możliwości zmiany odpowiedzi</p>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Inicjalizacja timera
    @if($quiz->time_limit)
    document.addEventListener('DOMContentLoaded', function() {
        const display = document.querySelector('#timer');
        let timeInMinutes = {{ $quiz->time_limit }};
        let timeInSeconds = timeInMinutes * 60;
        
        function startTimer(duration, display) {
            let timer = duration, minutes, seconds;
            const interval = setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    clearInterval(interval);
                    document.getElementById('quiz-form').submit();
                }
            }, 1000);
        }
        
        startTimer(timeInSeconds, display);
    });
    @endif
    
    // Pasek postępu
    document.addEventListener('DOMContentLoaded', function() {
        const progressFill = document.getElementById('progress-fill');
        const currentQuestionSpan = document.getElementById('current-question');
        const totalQuestions = {{ $quiz->questions->count() }};
        
        function updateProgress() {
            const questions = document.querySelectorAll('.question-card');
            const viewportHeight = window.innerHeight;
            let currentVisible = 1;
            
            questions.forEach((question, index) => {
                const rect = question.getBoundingClientRect();
                if (rect.top < viewportHeight / 2 && rect.bottom > viewportHeight / 2) {
                    currentVisible = index + 1;
                }
            });
            
            const progress = (currentVisible / totalQuestions) * 100;
            progressFill.style.width = `${progress}%`;
            currentQuestionSpan.textContent = currentVisible;
        }
        
        window.addEventListener('scroll', updateProgress);
        updateProgress(); // Wywołanie początkowe
    });
    
    // Podświetlanie wybranych opcji
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const name = this.name;
                document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
                    input.closest('label').classList.remove('bg-blue-100', 'border-blue-400');
                });
                
                if (this.checked) {
                    this.closest('label').classList.add('bg-blue-100', 'border-blue-400');
                }
            });
        });
        
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    this.closest('label').classList.add('bg-blue-100', 'border-blue-400');
                } else {
                    this.closest('label').classList.remove('bg-blue-100', 'border-blue-400');
                }
            });
        });
    });
</script>
@endpush
@endsection
```