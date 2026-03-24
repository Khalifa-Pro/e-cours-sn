<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Ces identifiants ne correspondent pas à notre base de données.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        // Vérification du statut de paiement
        if ($user->payment_status !== 'validated') {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Compte non actif. Veuillez contacter l\'administration.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectBasedOnRole();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function redirectBasedOnRole(): RedirectResponse
    {
        $user = Auth::user();

        return match (true) {
            $user->isAdmin()   => redirect()->route('admin.dashboard'),
            $user->isTeacher() => redirect()->route('teacher.dashboard'),
            default            => redirect()->route('student.dashboard'),
        };
    }
}
