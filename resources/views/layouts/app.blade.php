<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        
        :root {
            --pink-light: #fff5f7;
            --pink-primary: #fce7f3;
            --pink-medium: #fbcfe8;
            --pink-dark: #f9a8d4;
            --pink-darker: #f472b6;
            --rose: #fb7185;
            --purple-light: #e9d5ff;
            --purple-dark: #d8b4fe;
        }
        
        body {
            background: linear-gradient(135deg, #fff5f7 0%, #fce7f3 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Navigation -  */
        nav {
            background: linear-gradient(135deg, #f9a8d4 0%, #f472b6 100%);
            box-shadow: 0 4px 20px rgba(244, 114, 182, 0.2);
        }
        
        /* Quiz cards - */
        .quiz-card {
            background: white;
            border-radius: 16px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .quiz-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f9a8d4, #f472b6, #fb7185);
        }
        
        .quiz-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(244, 114, 182, 0.15);
            border-color: #f9a8d4;
        }
        
        /* Progress bar -  */
        .progress-bar {
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            background-color: #fce7f3;
        }
        
        .progress-fill {
            background: linear-gradient(90deg, #f9a8d4, #f472b6);
            border-radius: 4px;
            transition: width 0.6s ease;
        }
        
        /* Question cards -  */
        .question-card {
            animation: fadeIn 0.5s ease;
            background: white;
            border-radius: 12px;
            border-left: 5px solid #f9a8d4;
            box-shadow: 0 4px 12px rgba(249, 168, 212, 0.1);
        }
        
        .question-card:hover {
            box-shadow: 0 8px 20px rgba(249, 168, 212, 0.15);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Option selection */
        .option-label {
            border: 2px solid #fce7f3;
            border-radius: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .option-label:hover {
            border-color: #f9a8d4;
            background-color: #fce7f3;
        }
        
        .option-selected {
            border-color: #f472b6;
            background-color: #fce7f3;
            box-shadow: 0 4px 12px rgba(244, 114, 182, 0.1);
        }
        
        /* Buttons -  */
        .btn-pink {
            background: linear-gradient(135deg, #f9a8d4 0%, #f472b6 100%);
            color: white;
            transition: all 0.3s ease;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-pink:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(244, 114, 182, 0.2);
            background: linear-gradient(135deg, #f472b6 0%, #fb7185 100%);
        }
        
        .btn-purple {
            background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%);
            color: white;
            transition: all 0.3s ease;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-purple:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(216, 180, 254, 0.2);
        }
        
        /* Form inputs */
        input[type="radio"], input[type="checkbox"] {
            accent-color: #f472b6;
        }
        
        /* Badges -  */
        .badge {
            background: linear-gradient(135deg, #f9a8d4 0%, #e9d5ff 100%);
            color: white;
            border-radius: 20px;
            padding: 0.25rem 1rem;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        /* Custom scrollbar - y */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #fce7f3;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(#f9a8d4, #f472b6);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(#f472b6, #fb7185);
        }
        
        /* Alert messages -  */
        .message-success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border-left: 4px solid #22c55e;
            color: #166534;
            border-radius: 10px;
        }
        
        .message-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-left: 4px solid #ef4444;
            color: #991b1b;
            border-radius: 10px;
        }
        
        .message-info {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border-left: 4px solid #c13bf6;
            color: #691eaf;
            border-radius: 10px;
        }
        
        .message-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left: 4px solid #f59e0b;
            color: #92400e;
            border-radius: 10px;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #f9a8d4 0%, #fce7f3 100%);
        }
        
        /* Decorative elements */
        .heart-pulse {
            color: #fb7185;
            animation: heartbeat 1.5s ease infinite;
        }
        
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        /* Loading spinner  */
        .loading-spinner {
            border: 3px solid #fce7f3;
            border-top: 3px solid #f472b6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Line clamp */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('quizzes.index') }}" class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-brain mr-2"></i>
                        <span class="hidden sm:inline">LQuiz</span>
                        <span class="sm:hidden">LQ</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-2 md:space-x-4">
                    <!-- Mobile menu button -->
                    <button id="mobile-menu-button" class="md:hidden text-white p-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Desktop navigation -->
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('quizzes.index') }}" 
                        class="text-white hover:text-pink-100 px-3 py-2 rounded-md text-sm font-medium transition flex items-center">
                            <i class="fas fa-home mr-2"></i>
                            Strona główna
                        </a>
                        
                        @auth
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" 
                                class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg transition flex items-center">
                                    <i class="fas fa-crown mr-2"></i>
                                    Panel Admina
                                </a>
                            @endif
                            
                            <div class="relative ml-3">
                                <div class="flex items-center space-x-4">
                                    <span class="text-white font-medium flex items-center">
                                        <i class="fas fa-user mr-2"></i>
                                        {{ Auth::user()->name }}
                                    </span>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-white text-pink-500 hover:bg-pink-50 px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
                                            <i class="fas fa-sign-out-alt mr-2"></i>Wyloguj
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('login') }}" class="text-white hover:text-pink-100 font-medium flex items-center">
                                    <i class="fas fa-sign-in-alt mr-2"></i>
                                    Logowanie
                                </a>
                                <a href="{{ route('register') }}" class="bg-white text-pink-500 hover:bg-pink-50 font-medium py-2 px-4 rounded-lg transition flex items-center">
                                    <i class="fas fa-user-plus mr-2"></i>
                                    Rejestracja
                                </a>
                            </div>
                        @endauth
                    </div>
                                </div>
                            </div>
                        </nav>

    <!-- Main content - ZACHOWUJĘ strukturę, tylko zmieniam kolory -->
    <main class="container mx-auto px-4 py-8">
        <!-- Flash messages - ZACHOWUJĘ funkcjonalność -->
        @if(session('success'))
            <div class="message-success p-4 mb-6 flex items-center" role="alert">
                <i class="fas fa-check-circle mr-3 text-green-500"></i>
                <div>
                    <p class="font-bold">Успешно!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="message-error p-4 mb-6 flex items-center" role="alert">
                <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                <div>
                    <p class="font-bold">blad!</p>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif
        
        @if(session('info'))
            <div class="message-info p-4 mb-6 flex items-center" role="alert">
                <i class="fas fa-info-circle mr-3 text-blue-500"></i>
                <div>
                    <p class="font-bold">informacja</p>
                    <p>{{ session('info') }}</p>
                </div>
            </div>
        @endif
        
        @if(session('warning'))
            <div class="message-warning p-4 mb-6 flex items-center" role="alert">
                <i class="fas fa-exclamation-triangle mr-3 text-yellow-500"></i>
                <div>
                    <p class="font-bold">uwaga!</p>
                    <p>{{ session('warning') }}</p>
                </div>
            </div>
        @endif

        <!-- Breadcrumbs - ZACHOWUJĘ jeśli istnieje -->
        @if(View::hasSection('breadcrumbs'))
            <nav class="mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-gray-600">
                    @yield('breadcrumbs')
                </ol>
            </nav>
        @endif

        <!-- Page content - ZACHOWUJĘ kompletnie -->
        @yield('content')
    </main>

    <!-- Footer - ZACHOWUJĘ strukturę,  -->
    <footer class="mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-6 md:mb-0">
                    <a href="{{ route('quizzes.index') }}" class="text-2xl font-bold text-pink-600 flex items-center mb-2">
                        <i class="fas fa-brain mr-2"></i>LQuiz
                    </a>
                    <p class="text-gray-600 text-sm">sprawdz swoja wiedze</p>
                </div>
                
                <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-8">
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"></h3>
                        <ul class="space-y-1">
                            <li><a href="{{ route('quizzes.index') }}" class="text-gray-600 hover:text-pink-500 transition">Strona glówna</a></li>
                            <li><a href="{{ route('login') }}" class="text-gray-600 hover:text-pink-500 transition">Logowanie</a></li>
                            <li><a href="{{ route('register') }}" class="text-gray-600 hover:text-pink-500 transition">Rejestracja</a></li>
                        </ul>
                    </div>
                    
                    
                </div>
            </div>
            
            <div class="border-t border-gray-300 mt-8 pt-6 text-center">
                <p class="text-gray-600 text-sm">
                    LQuiz © {{ date('Y') }}. 
                </p>
                <p class="text-gray-500 text-xs mt-1">
                      <i class="fas fa-heart heart-pulse mx-1"></i> 
                </p>
            </div>
        </div>
    </footer>

   
    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    
                    // Change icon
                    const icon = mobileMenuButton.querySelector('i');
                    if (mobileMenu.classList.contains('hidden')) {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    } else {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    }
                });
                
                // Close menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenu.contains(event.target) && 
                        !mobileMenuButton.contains(event.target) && 
                        !mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('hidden');
                        const icon = mobileMenuButton.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }
            
            // Timer function for quizzes - 
            function startQuizTimer(duration, display) {
                let timer = duration, minutes, seconds;
                const interval = setInterval(function () {
                    minutes = parseInt(timer / 60, 10);
                    seconds = parseInt(timer % 60, 10);

                    minutes = minutes < 10 ? "0" + minutes : minutes;
                    seconds = seconds < 10 ? "0" + seconds : seconds;

                    if (display) {
                        display.textContent = minutes + ":" + seconds;
                    }

                    if (--timer < 0) {
                        clearInterval(interval);
                        const quizForm = document.getElementById('quiz-form');
                        if (quizForm) {
                            quizForm.submit();
                        }
                    }
                    
                    // Change color when time is low
                    if (timer < 60 && display) {
                        display.classList.add('text-red-400', 'animate-pulse');
                    }
                }, 1000);
            }
            
            // Initialize timers if present - ZACHOWUJĘ
            const timerDisplay = document.querySelector('#timer');
            if (timerDisplay) {
                const timeText = timerDisplay.textContent;
                const [minutes, seconds] = timeText.split(':').map(Number);
                const totalSeconds = minutes * 60 + seconds;
                startQuizTimer(totalSeconds, timerDisplay);
            }
            
            // Progress bar update - ZACHOWUJĘ
            function updateProgressBar(current, total) {
                const progressFill = document.querySelector('.progress-fill');
                if (progressFill) {
                    const percentage = (current / total) * 100;
                    progressFill.style.width = percentage + '%';
                }
            }
            
            // Auto-dismiss alerts after 5 seconds - ZACHOWUJĘ
            setTimeout(() => {
                const alerts = document.querySelectorAll('[role="alert"]');
                alerts.forEach(alert => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.parentNode.removeChild(alert);
                        }
                    }, 500);
                });
            }, 5000);
            
            // Form validation helper - ZACHOWUJĘ
            function validateQuizForm(form) {
                const requiredQuestions = form.querySelectorAll('[data-required]');
                let allAnswered = true;
                const unanswered = [];
                
                requiredQuestions.forEach(function(question, index) {
                    const questionCard = question.closest('.question-card');
                    const inputs = questionCard.querySelectorAll('input[type="radio"], input[type="checkbox"], textarea');
                    let answered = false;
                    
                    inputs.forEach(input => {
                        if (input.type === 'radio' || input.type === 'checkbox') {
                            if (input.checked) answered = true;
                        } else if (input.type === 'textarea' && input.value.trim() !== '') {
                            answered = true;
                        }
                    });
                    
                    if (!answered) {
                        allAnswered = false;
                        unanswered.push(index + 1);
                        questionCard.classList.add('border-red-400', 'animate-pulse');
                        
                        // Remove animation after 2 seconds
                        setTimeout(() => {
                            questionCard.classList.remove('animate-pulse');
                        }, 2000);
                    }
                });
                
                return { allAnswered, unanswered };
            }
            
            // Attach form validation - ZACHOWUJĘ
            const quizForm = document.getElementById('quiz-form');
            if (quizForm) {
                quizForm.addEventListener('submit', function(e) {
                    const validation = validateQuizForm(this);
                    
                    if (!validation.allAnswered) {
                        e.preventDefault();
                        alert('Пожалуйста, ответьте на вопросы: ' + validation.unanswered.join(', '));
                    } else if (!confirm('Вы уверены, что хотите отправить ответы?')) {
                        e.preventDefault();
                    }
                });
            }
            
            // Highlight selected options - ZACHOWUJĘ, ale z różowym stylem
            document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
                input.addEventListener('change', function() {
                    const label = this.closest('.option-label') || this.closest('label');
                    
                    if (this.type === 'radio') {
                        // Unselect other radio buttons in same group
                        const name = this.name;
                        document.querySelectorAll(`input[name="${name}"]`).forEach(otherInput => {
                            const otherLabel = otherInput.closest('.option-label') || otherInput.closest('label');
                            otherLabel.classList.remove('option-selected');
                        });
                    }
                    
                    if (this.checked) {
                        label.classList.add('option-selected');
                    } else {
                        label.classList.remove('option-selected');
                    }
                });
            });
        });
        
        // Global function to show loading spinner - ZACHOWUJĘ
        function showLoading(button) {
            if (button) {
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Загрузка...';
                button.disabled = true;
                
                button.dataset.originalContent = originalText;
                
                return function() {
                    button.innerHTML = originalText;
                    button.disabled = false;
                };
            }
        }
        
        // Global function to hide loading spinner - ZACHOWUJĘ
        function hideLoading(button) {
            if (button && button.dataset.originalContent) {
                button.innerHTML = button.dataset.originalContent;
                button.disabled = false;
            }
        }
    </script>
    
    <!-- Additional scripts from pages - ZACHOWUJĘ -->
    @stack('scripts')
</body>
</html>