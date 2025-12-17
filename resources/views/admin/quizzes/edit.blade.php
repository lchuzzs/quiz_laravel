@extends('layouts.admin')

@section('title', 'Edytuj quiz: ' . $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.quizzes') }}" 
           class="text-blue-600 hover:text-blue-800 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Powrót do listy quizów
        </a>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edytuj quiz: {{ $quiz->title }}</h1>
            <a href="{{ route('admin.quiz.questions', $quiz->id) }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-list mr-2"></i>
                Zarządzaj pytaniami
            </a>
        </div>
        
        <form action="{{ route('admin.quizzes.update', $quiz->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Current cover image -->
                @if($quiz->cover_image)
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-1">Aktualna okładka:</p>
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('storage/' . $quiz->cover_image) }}" 
                                 alt="{{ $quiz->title }}" 
                                 class="w-32 h-32 object-cover rounded-lg">
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" 
                                           name="remove_cover_image" 
                                           value="1"
                                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-700">Usuń obecny obrazek</span>
                                </label>
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Basic information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Podstawowe informacje</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                Tytuł quizu *
                            </label>
                            <input type="text" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $quiz->title) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                                   required>
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Opis
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="3"
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200">{{ old('description', $quiz->description) }}</textarea>
                        </div>
                        
                        <div>
                            <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">
                                Nowy obrazek okładki
                            </label>
                            <input type="file" 
                                   id="cover_image" 
                                   name="cover_image" 
                                   accept="image/*"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <p class="text-xs text-gray-500 mt-1">Maksymalny rozmiar: 2MB. Dozwolone formaty: JPG, PNG, GIF</p>
                        </div>
                    </div>
                </div>
                
                <!-- Settings -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Ustawienia</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="time_limit" class="block text-sm font-medium text-gray-700 mb-1">
                                Limit czasu (w minutach)
                            </label>
                            <input type="number" 
                                   id="time_limit" 
                                   name="time_limit" 
                                   value="{{ old('time_limit', $quiz->time_limit) }}"
                                   min="1"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                                   placeholder="Puste = bez limitu">
                        </div>
                        
                        <div>
                            <label for="max_score" class="block text-sm font-medium text-gray-700 mb-1">
                                Maksymalna liczba punktów
                            </label>
                            <input type="number" 
                                   id="max_score" 
                                   name="max_score" 
                                   value="{{ old('max_score', $quiz->max_score) }}"
                                   min="1"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', $quiz->is_active) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Aktywny quiz (widoczny dla użytkowników)</span>
                        </label>
                    </div>
                </div>
                
                <!-- Quiz statistics -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-700 mb-2">Statystyki quizu</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-blue-600">{{ $quiz->questions_count ?? 0 }}</p>
                            <p class="text-sm text-gray-500">Pytania</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-green-600">{{ $quiz->time_limit ?? '∞' }}</p>
                            <p class="text-sm text-gray-500">Minut limitu</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-purple-600">{{ $quiz->max_score }}</p>
                            <p class="text-sm text-gray-500">Maks punktów</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-yellow-600">{{ $quiz->created_at->format('d.m.Y') }}</p>
                            <p class="text-sm text-gray-500">Data utworzenia</p>
                        </div>
                    </div>
                </div>
                
                <!-- Submit buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.quizzes') }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-2 rounded-lg">
                        Anuluj
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Aktualizuj quiz
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection