<?php

namespace App\Http\Controllers;

use App\Application\EnvoyerCodeVerification;
use App\Application\VerifierCode;
use App\Infrastructure\LaravelVerificationStore;
use Illuminate\Http\Request;

class VerificationEmailController extends Controller
{
    public function formulaire(Request $request)
    {
        $id = (int) $request->session()->get('verification_user_id', 0);
        $utilisateur = $id > 0 ? (new LaravelVerificationStore())->trouverUtilisateur($id) : null;

        if ($utilisateur === null || $utilisateur['email_verified_at'] !== null) {
            $request->session()->forget('verification_user_id');
            return redirect('/connexion');
        }

        return view('auth.verification-email', ['email' => $utilisateur['email']]);
    }

    public function verifier(Request $request)
    {
        $id = (int) $request->session()->get('verification_user_id', 0);
        if ($id <= 0) {
            return redirect('/connexion');
        }

        $resultat = (new VerifierCode(new LaravelVerificationStore()))->executer($id, (string) $request->input('code', ''));

        if (!$resultat['reussi']) {
            return back()->withErrors(['code' => $resultat['message']]);
        }

        $request->session()->forget('verification_user_id');
        return redirect('/connexion')->with('succes', 'Adresse e-mail vérifiée. Vous pouvez maintenant vous connecter.');
    }

    public function renvoyer(Request $request)
    {
        $id = (int) $request->session()->get('verification_user_id', 0);
        if ($id <= 0) {
            return redirect('/connexion');
        }

        $resultat = (new EnvoyerCodeVerification(new LaravelVerificationStore()))->executer($id);

        if (!$resultat['reussi']) {
            return back()->withErrors(['code' => $resultat['message']]);
        }

        return back()->with('succes', $resultat['message']);
    }
}