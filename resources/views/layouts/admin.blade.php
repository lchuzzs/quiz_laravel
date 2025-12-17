<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administracyjny - LQuiz</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-sidebar {
            background: linear-gradient(135deg, #8a1e61 0%, #e715b3 100%);
            min-height: 100vh;
        }
        
        .admin-nav-link {
            color: #c7d2fe;
            transition: all 0.3s ease;
        }
        
        .admin-nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .admin-nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .admin-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .admin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="admin-sidebar w-64">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-white mb-8">
                    <i class="fas fa-crown mr-2"></i>
                    Panel Admina
                </h1>
                
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="admin-nav-link flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                    
                    <a href="{{ route('admin.quizzes') }}" 
                       class="admin-nav-link flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.quizzes*') ? 'active' : '' }}">
                        <i class="fas fa-question-circle mr-3"></i>
                        Quizy
                    </a>
                    
                    <a href="{{ route('admin.users') }}" 
                       class="admin-nav-link flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="fas fa-users mr-3"></i>
                        Użytkownicy
                    </a>
                    
                    <div class="pt-8 mt-8 border-t border-pink-700">
                        <a href="{{ route('quizzes.index') }}" 
                           class="admin-nav-link flex items-center px-4 py-3 rounded-lg">
                            <i class="fas fa-home mr-3"></i>
                            Strona główna
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button type="submit" 
                                    class="admin-nav-link w-full text-left flex items-center px-4 py-3 rounded-lg">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Wyloguj
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </aside>
        
        <!-- глувны контент -->
        <main class="flex-1 p-8">
            <!-- голова -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">@yield('title')</h2>
                    @hasSection('subtitle')
                        <p class="text-gray-600 mt-1">@yield('subtitle')</p>
                    @endif
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">
                        Witaj, <span class="font-semibold">{{ Auth::user()->name }}</span>
                    </span>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                        Admin
                    </span>
                </div>
            </div>
            
            <!--  -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        {{ session('error') }}
                    </div>
                </div>
            @endif
            
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Content -->
            @yield('content')
        </main>
    </div>
    
    @stack('scripts')
</body>
</html>