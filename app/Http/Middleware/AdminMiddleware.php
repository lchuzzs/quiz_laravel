<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем авторизацию
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Проверяем роль напрямую
        if (Auth::user()->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Brak uprawnień do dostępu do panelu administracyjnego.'], 403);
            }
            
            return redirect()->route('quizzes.index')
                ->with('error', 'Brak uprawnień do dostępu do panelu administracyjnego.');
        }

        return $next($request);
    }
}