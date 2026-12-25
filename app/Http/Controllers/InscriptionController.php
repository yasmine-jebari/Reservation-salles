<?php

namespace App\Http\Controllers;

use App\Application\Inscrire;
use App\Infrastructure\LaravelComptesStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscriptionController extends Controller
{
    public function formulaire()
    {
        return view('auth.inscription');
    }

    public function inscrire(Request $request)
    {
        $resultat = (new Inscrire(new LaravelComptesStore()))->executer(
            (string) $request->input('name', ''),
            (string) $request->input('email', ''),
            (string) $request->input('password', ''),
            (string) $request->input('password_confirmation', '')
        );

        if (!$resultat['reussi']) {
            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors(['inscription' => $resultat['message']]);
        }

        Auth::loginUsingId($resultat['utilisateur']['id']);
        $request->session()->regenerate();

        return redirect('/accueil');
    }
}