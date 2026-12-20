<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConnexionController extends Controller
{
    public function formulaire()
    {
        return view('auth.connexion');
    }

    public function connecter(Request $request)
    {
        $donnees = $request->validate(
            ['email' => ['required', 'email'], 'password' => ['required']],
            ['email.required' => "L'e-mail est obligatoire.",
             'email.email' => "L'e-mail n'est pas valide.",
             'password.required' => 'Le mot de passe est obligatoire.']
        );

        if (Auth::attempt($donnees)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'E-mail ou mot de passe incorrect.'])->onlyInput('email');
    }

    public function deconnecter(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/connexion');
    }
}