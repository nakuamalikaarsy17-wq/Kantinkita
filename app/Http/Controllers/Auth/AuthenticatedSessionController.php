<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Redirect otomatis berdasarkan Role User yang sedang login
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.menus.index');
        } elseif ($user->role === 'petugas') {
            return redirect()->route('petugas.orders.index');
        } elseif ($user->role === 'mahasiswa') {
            return redirect()->route('mahasiswa.katalog.index');
        }

        // Default fallback jika role tidak cocok dengan salah satu di atas
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}