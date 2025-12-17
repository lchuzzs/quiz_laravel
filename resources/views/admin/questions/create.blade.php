@extends('layouts.admin')

@section('title', 'Dodaj nowe pytanie')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex items-center text-sm text-gray-500">
            <a href="{{ route('admin.quizzes') }}" class="hover:text-pink-600">Quizy</a>
            <i class="fas fa-chevron-right mx-2"></i>
            <a href="{{ route('admin.quiz.questions', $quiz->id) }}" class="hover:text-pink-600">{{ $quiz->title }}</a>
            <i class="fas fa-chevron-right mx-2"></i>
            <span class="font-medium">Nowe pytanie</span>
        </nav>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Dodaj nowe pytanie do: {{ $quiz->title }}</h1>
        <p class="text-gray-600 mb-6">Uzupełnij formularz, aby dodać nowe pytanie do quizu</p>
        
        <form action="{{ route('admin.questions.store', $quiz->id) }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <!-- Basic question info -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Treść pytania</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="question_text" class="block text-sm font-medium text-gray-700 mb-1">
                                Treść pytania *
                            </label>
                            <textarea id="question_text" 
                                      name="question_text" 
                                      rows="3"
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                                      required>{{ old('question_text') }}</textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="question_type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Typ pytania *
                                </label>
                                <select id="question_type" 
                                        name="question_type" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                                        required
                                        onchange="toggleOptions()">
                                    <option value="">Wybierz typ...</option>
                                    <option value="single" {{ old('question_type') == 'single' ? 'selected' : '' }}>Pojedynczy wybór</option>
                                    <option value="multiple" {{ old('question_type') == 'multiple' ? 'selected' : '' }}>Wielokrotny wybór</option>
                                    <option value="text" {{ old('question_type') == 'text' ? 'selected' : '' }}>Odpowiedź tekstowa</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="points" class="block text-sm font-medium text-gray-700 mb-1">
                                    Punkty za pytanie *
                                </label>
                                <input type="number" 
                                       id="points" 
                                       name="points" 
                                       value="{{ old('points', 10) }}"
                                       min="1"
                                       max="100"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                                       required>
                            </div>
                        </div>
                        
                        <div>
                            <label for="order" class="block text-sm font-medium text-gray-700 mb-1">
                                Kolejność w quizie *
                            </label>
                            <input type="number" 
                                   id="order" 
                                   name="order" 
                                   value="{{ old('order', $quiz->questions->count() + 1) }}"
                                   min="1"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                                   required>
                            <p class="text-xs text-gray-500 mt-1">Numer określający kolejność wyświetlania pytania</p>
                        </div>
                    </div>
                </div>
                
                <!-- Options section (hidden for text questions) -->
                <div id="options-section">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Opcje odpowiedzi</h3>
                    <p class="text-sm text-gray-600 mb-4">Dodaj opcje odpowiedzi i zaznacz poprawne:</p>
                    
                    <div id="options-container">
                        <!-- Options will be added here by JavaScript -->
                    </div>
                    
                    <button type="button" 
                            onclick="addOption()" 
                            class="mt-4 bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        Dodaj opcję
                    </button>
                </div>
                
                <!-- Instructions -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-800 mb-2">Instrukcje:</h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• <strong>Pojedynczy wybór:</strong> Użytkownik wybiera jedną poprawną odpowiedź</li>
                        <li>• <strong>Wielokrotny wybór:</strong> Użytkownik może zaznaczyć kilka poprawnych odpowiedzi</li>
                        <li>• <strong>Odpowiedź tekstowa:</strong> Użytkownik wpisuje odpowiedź w polu tekstowym</li>
                        <li>• Nie zapomnij zaznaczyć poprawnych odpowiedzi dla pytań z opcjami</li>
                    </ul>
                </div>
                
                <!-- Submit buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.quiz.questions', $quiz->id) }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-2 rounded-lg">
                        Anuluj
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Zapisz pytanie
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let optionCounter = 0;
    
    // Initialize options section visibility
    function toggleOptions() {
        const questionType = document.getElementById('question_type').value;
        const optionsSection = document.getElementById('options-section');
        
        if (questionType === 'text') {
            optionsSection.style.display = 'none';
            document.getElementById('options-container').innerHTML = '';
        } else {
            optionsSection.style.display = 'block';
            if (document.getElementById('options-container').children.length === 0) {
                // Add initial options
                addOption();
                addOption();
            }
        }
    }
    
    // Add new option field
    function addOption() {
        const container = document.getElementById('options-container');
        const questionType = document.getElementById('question_type').value;
        
        const optionId = `option_${optionCounter}`;
        const optionHtml = `
            <div id="${optionId}" class="option-item bg-gray-50 rounded-lg p-4 mb-3">
                <div class="flex items-center justify-between mb-2">
                    <label class="font-medium text-gray-700">Opcja ${optionCounter + 1}</label>
                    <button type="button" 
                            onclick="removeOption('${optionId}')" 
                            class="text-red-600 hover:text-red-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="space-y-2">
                    <input type="text" 
                           name="options[]" 
                           placeholder="Wpisz treść opcji..." 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-blue-500"
                           required>
                    
                    <div class="flex items-center">
                        <input type="${questionType === 'multiple' ? 'checkbox' : 'radio'}" 
                               name="correct_options[]" 
                               value="${optionCounter}"
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 ${questionType === 'multiple' ? 'rounded' : ''}">
                        <span class="ml-2 text-sm text-gray-700">Poprawna odpowiedź</span>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', optionHtml);
        optionCounter++;
    }
    
    // Remove option field
    function removeOption(id) {
        const element = document.getElementById(id);
        if (element && element.parentNode) {
            element.parentNode.removeChild(element);
        }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleOptions();
        
        // If there are old options from validation errors
        @if(old('options'))
            const oldOptions = @json(old('options'));
            const oldCorrect = @json(old('correct_options', []));
            
            oldOptions.forEach((option, index) => {
                addOption();
                // Set option value
                const lastOption = document.querySelector('#options-container .option-item:last-child input[type="text"]');
                if (lastOption) {
                    lastOption.value = option;
                }
                
                // Check if correct
                if (oldCorrect.includes(index.toString())) {
                    const lastCheckbox = document.querySelector('#options-container .option-item:last-child input[type="checkbox"], #options-container .option-item:last-child input[type="radio"]');
                    if (lastCheckbox) {
                        lastCheckbox.checked = true;
                    }
                }
            });
        @endif
    });
</script>
@endpush
@endsection