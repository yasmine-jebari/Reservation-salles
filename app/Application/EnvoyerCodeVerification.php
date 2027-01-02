<?php

namespace App\Application;

use App\Domain\ReglesVerification;
use App\Mail\CodeVerificationMail;
use DateTimeImmutable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnvoyerCodeVerification
{
    public function __construct(private VerificationStore $store)
    {
    }

    public function executer(int $utilisateurId): array
    {
        $utilisateur = $this->store->trouverUtilisateur($utilisateurId);
        if ($utilisateur === null || $utilisateur['email_verified_at'] !== null) {
            return ['reussi' => false, 'message' => 'Aucun code à envoyer pour ce compte.'];
        }

        $maintenant = new DateTimeImmutable();
        $existant = $this->store->trouverCode($utilisateurId);
        if ($existant !== null && ReglesVerification::renvoiTropTot(new DateTimeImmutable($existant['last_sent_at']), $maintenant)) {
            return ['reussi' => false, 'message' => "Un code vient d'être envoyé. Patientez une minute avant d'en demander un autre."];
        }

        $code = ReglesVerification::genererCode();
        $expire = $maintenant->modify('+' . ReglesVerification::DUREE_VALIDITE_MINUTES . ' minutes');

        try {
            $this->store->enregistrerCode($utilisateurId, Hash::make($code), $expire);
            Mail::to($utilisateur['email'])->send(
                new CodeVerificationMail($utilisateur['name'], $code, ReglesVerification::DUREE_VALIDITE_MINUTES)
            );
        } catch (Throwable $erreur) {
            report($erreur);
            return ['reussi' => false, 'message' => "L'envoi de l'e-mail a échoué. Réessayez dans une minute."];
        }

        return ['reussi' => true, 'message' => 'Un code de vérification vient d\'être envoyé à votre adresse e-mail.'];
    }
}