@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Statystyki i przegląd systemu')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Statystyki -->
    <div class="admin-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Quizy</p>
                <p class="text-3xl font-bold text-pink-600">{{ $stats['total_quizzes'] }}</p>
            </div>
            <i class="fas fa-question-circle text-3xl text-pink-500"></i>
        </div>
    </div>
    
    <div class="admin-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pytania</p>
                <p class="text-3xl font-bold text-blue-600">{{ $stats['total_questions'] }}</p>
            </div>
            <i class="fas fa-list-alt text-3xl text-blue-500"></i>
        </div>
    </div>
    
    <div class="admin-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Użytkownicy</p>
                <p class="text-3xl font-bold text-purple-600">{{ $stats['total_users'] }}</p>
            </div>
            <i class="fas fa-users text-3xl text-purple-500"></i>
        </div>
    </div>
    
    <div class="admin-card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Aktywne quizy</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $stats['active_quizzes'] }}</p>
            </div>
            <i class="fas fa-play-circle text-3xl text-yellow-500"></i>
        </div>
    </div>
</div>

<!-- Ostatnie quizy -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Ostatnie quizy -->
    <div class="admin-card p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Ostatnie quizy</h3>
            <a href="{{ route('admin.quizzes') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Zobacz wszystkie →
            </a>
        </div>
        
        <div class="space-y-4">
            @foreach($recentQuizzes as $quiz)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-800">{{ $quiz->title }}</p>
                        <p class="text-sm text-gray-500">{{ $quiz->questions_count ?? 0 }} pytań</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $quiz->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $quiz->is_active ? 'Aktywny' : 'Nieaktywny' }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- Ostatni użytkownicy -->
    <div class="admin-card p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Ostatni użytkownicy</h3>
            <a href="{{ route('admin.users') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Zobacz wszystkich →
            </a>
        </div>
        
        <div class="space-y-4">
            @foreach($recentUsers as $user)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $user->role === 'admin' ? 'Admin' : 'User' }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Szybkie akcje -->
<div class="mt-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Szybkie akcje</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('admin.quizzes.create') }}" 
           class="admin-card p-6 flex items-center justify-center hover:bg-blue-50 transition">
            <div class="text-center">
                <i class="fas fa-plus-circle text-3xl text-blue-600 mb-2"></i>
                <p class="font-medium text-gray-800">Dodaj nowy quiz</p>
            </div>
        </a>
        
        <a href="{{ route('admin.quizzes') }}" 
           class="admin-card p-6 flex items-center justify-center hover:bg-green-50 transition">
            <div class="text-center">
                <i class="fas fa-edit text-3xl text-green-600 mb-2"></i>
                <p class="font-medium text-gray-800">Zarządzaj quizami</p>
            </div>
        </a>
        
        <a href="{{ route('admin.users') }}" 
           class="admin-card p-6 flex items-center justify-center hover:bg-purple-50 transition">
            <div class="text-center">
                <i class="fas fa-user-cog text-3xl text-purple-600 mb-2"></i>
                <p class="font-medium text-gray-800">Zarządzaj użytkownikami</p>
            </div>
        </a>
    </div>
</div>
@endsection