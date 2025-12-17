@extends('layouts.admin')

@section('title', 'Zarządzanie użytkownikami')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Zarządzanie użytkownikami</h1>
    <div class="text-sm text-gray-500">
        Razem: {{ $users->total() }} użytkowników
    </div>
</div>

<!-- Search and filter -->
<div class="bg-white rounded-lg shadow-sm p-4 mb-6">
    <div class="flex items-center justify-between">
        <form method="GET" class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" 
                       name="search" 
                       placeholder="Szukaj użytkownika..." 
                       value="{{ request('search') }}"
                       class="border border-gray-300 rounded-lg px-4 py-2 pl-10 w-64 focus:border-blue-500 focus:ring focus:ring-blue-200">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <select name="role" 
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500">
                <option value="">Wszystkie role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administratorzy</option>
                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Zwykli użytkownicy</option>
            </select>
            
            <button type="submit" 
                    class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg">
                Filtruj
            </button>
            
            @if(request()->has('search') || request()->has('role'))
                <a href="{{ route('admin.users') }}" 
                   class="text-gray-600 hover:text-gray-800">
                    Wyczyść filtry
                </a>
            @endif
        </form>
    </div>
</div>

<!-- Users table -->
<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Użytkownik
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Email
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Rola
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Data rejestracji
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Akcje
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">ID: {{ $user->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-gray-700">{{ $user->email }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.users.update-role', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <select name="role" 
                                    onchange="this.form.submit()" 
                                    class="border border-gray-300 rounded-lg px-3 py-1 text-sm focus:border-blue-500">
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Użytkownik</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $user->created_at->format('d.m.Y H:i') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <span class="text-xs px-2 py-1 rounded-full {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $user->email_verified_at ? 'Zweryfikowany' : 'Niezweryfikowany' }}
                            </span>
                            
                            @if(Auth::id() !== $user->id)
                                <button type="button" 
                                        onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}')"
                                        class="text-red-600 hover:text-red-800"
                                        title="Usuń">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @else
                                <span class="text-gray-400 cursor-not-allowed" title="Nie możesz usunąć własnego konta">
                                    <i class="fas fa-trash"></i>
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
                        <p class="text-lg">Brak użytkowników</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <!-- Pagination -->
    @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    @endif
</div>

<!-- Stats -->
<div class="grid grid-cols-3 gap-4 mt-6">
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Administratorzy</p>
        <p class="text-2xl font-bold text-purple-600">
            {{ $users->where('role', 'admin')->count() }}
        </p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Zwykli użytkownicy</p>
        <p class="text-2xl font-bold text-blue-600">
            {{ $users->where('role', 'user')->count() }}
        </p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Zweryfikowani</p>
        <p class="text-2xl font-bold text-green-600">
            {{ $users->whereNotNull('email_verified_at')->count() }}
        </p>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(userId, userName) {
        if (confirm(`Czy na pewno chcesz usunąć użytkownika "${userName}"? Ta operacja jest nieodwracalna.`)) {
            // In a real application, you would send a DELETE request here
            // For now, we'll just show an alert
            alert('Usuwanie użytkowników wymaga dodatkowej implementacji w kontrolerze.');
        }
    }
</script>
@endpush
@endsection