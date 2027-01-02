<?php

namespace App\Http\Controllers;

use App\Application\EnvoyerCodeVerification;
use App\Application\Inscrire;
use App\Infrastructure\LaravelComptesStore;
use App\Infrastructure\LaravelVerificationStore;
use Illuminate\Http\Request;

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

        $id = (int) $resultat['utilisateur']['id'];
        $envoi = (new EnvoyerCodeVerification(new LaravelVerificationStore()))->executer($id);

        $request->session()->regenerate();
        $request->session()->put('verification_user_id', $id);

        $message = $envoi['reussi']
            ? 'Compte créé. Un code de vérification vient d\'être envoyé à votre adresse e-mail.'
            : "Compte créé, mais l'envoi du code a échoué. Cliquez sur « Renvoyer le code ».";

        return redirect('/verification-email')->with('succes', $message);
    }
}