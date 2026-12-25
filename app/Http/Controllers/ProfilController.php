<?php

namespace App\Http\Controllers;

use App\Application\ModifierProfil;
use App\Infrastructure\LaravelComptesStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function formulaire()
    {
        return view('auth.profil', ['utilisateur' => Auth::user()]);
    }

    public function modifier(Request $request)
    {
        $resultat = (new ModifierProfil(new LaravelComptesStore()))->executer(
            (int) Auth::id(),
            (string) $request->input('name', ''),
            (string) $request->input('email', ''),
            (string) $request->input('current_password', ''),
            (string) $request->input('new_password', '')
        );

        if (!$resultat['reussi']) {
            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors(['profil' => $resultat['message']]);
        }

        return redirect('/profil')->with('resultat', $resultat['message']);
    }
}