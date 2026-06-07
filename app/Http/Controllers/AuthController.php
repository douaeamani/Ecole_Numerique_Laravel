<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'directeur'
                ? redirect('/supervision')
                : redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'         => 'required|email',
            'password'      => 'required|min:6',
            'selected_role' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {

            // Vérifier si le rôle correspond
            if (Auth::user()->role !== $request->selected_role) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Ce compte n\'appartient pas au rôle sélectionné.',
                ]);
            }

            $request->session()->regenerate();

            return Auth::user()->role === 'directeur'
                ? redirect('/supervision')
                : redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}