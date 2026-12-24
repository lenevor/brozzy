<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Syscodes\Components\Http\RedirectResponse;
use Syscodes\Components\Http\Request;
use Syscodes\Components\Support\Facades\Auth;
use Syscodes\Components\View\View;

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

        return redirect()->intended(route('dashboard', forced: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function logout(Request $request) : RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
  
        return redirect('/');
    }
}