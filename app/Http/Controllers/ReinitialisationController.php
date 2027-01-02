<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class ReinitialisationController extends Controller
{
    public function demande()
    {
        return view('auth.mot-de-passe-oublie');
    }

    public function envoyer(Request $request)
    {
        $request->validate(
            ['email' => ['required', 'email']],
            ['email.required' => "L'e-mail est obligatoire.",
             'email.email' => "L'e-mail n'est pas valide."]
        );

        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['email' => "L'envoi de l'e-mail a échoué. Réessayez plus tard."])->onlyInput('email');
        }

        // Même message que le compte existe ou non : on ne révèle pas quels e-mails sont inscrits.
        return back()->with('succes', "Si cette adresse correspond à un compte, un e-mail contenant un lien de réinitialisation vient d'être envoyé.");
    }

    public function formulaire(Request $request, string $token)
    {
        return view('auth.reinitialiser', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reinitialiser(Request $request)
    {
        $request->validate(
            [
                'token' => ['required'],
                'email' => ['required', 'email'],
                'password' => ['required', 'min:8', 'confirmed'],
            ],
            [
                'email.required' => "L'e-mail est obligatoire.",
                'email.email' => "L'e-mail n'est pas valide.",
                'password.required' => 'Le mot de passe est obligatoire.',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password.confirmed' => 'Les deux mots de passe ne sont pas identiques.',
            ]
        );

        $statut = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($utilisateur, $motDePasse) {
                $utilisateur->forceFill(['password' => Hash::make($motDePasse)])->save();
            }
        );

        if ($statut === Password::PASSWORD_RESET) {
            return redirect('/connexion')->with('succes', 'Mot de passe modifié. Vous pouvez vous connecter.');
        }

        return back()->withErrors(['email' => 'Ce lien est invalide ou a expiré. Refaites une demande.'])->onlyInput('email');
    }
}