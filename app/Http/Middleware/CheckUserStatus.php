<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Cek apakah status user 'suspended'
        if ($user && $user->status === 'suspended') {
            Auth::logout(); // Logout user yang sedang login
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang diblokir. Silakan hubungi admin.'
            ]);
        }

        return $next($request);
    }
}
