@extends('layouts.admin')

@section('title', 'Dodaj nowy quiz')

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
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Dodaj nowy quiz</h1>
        
        <form action="{{ route('admin.quizzes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="space-y-6">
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
                                   value="{{ old('title') }}"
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
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200">{{ old('description') }}</textarea>
                        </div>
                        
                        <div>
                            <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">
                                Obrazek okładki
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
                                   value="{{ old('time_limit') }}"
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
                                   value="{{ old('max_score') }}"
                                   min="1"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Aktywny quiz (widoczny dla użytkowników)</span>
                        </label>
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
                        Zapisz quiz
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection