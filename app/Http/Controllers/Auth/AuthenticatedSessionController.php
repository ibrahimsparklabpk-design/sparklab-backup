<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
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

    $allowedRoles = ['admin', 'super admin', 'edit']; // database ke exact names
    $userRole = strtolower(auth()->user()->role->name);

    if (!in_array($userRole, $allowedRoles)) {
        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'You do not have permission to access this system.',
        ]);
    }

    return redirect()->intended(route('dashboard.index', absolute: false));
}
    /**
     * Destroy an authenticated session.
     */
   public function destroy(Request $request): RedirectResponse
{
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Redirect directly to login page after logout
    return redirect()->route('login');
}
}
