<?php

namespace App\Application;

use App\Domain\ReglesVerification;
use DateTimeImmutable;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class VerifierCode
{
    public function __construct(private VerificationStore $store)
    {
    }

    public function executer(int $utilisateurId, string $code): array
    {
        try {
            $code = ReglesVerification::verifierFormat($code);
        } catch (InvalidArgumentException $erreur) {
            return ['reussi' => false, 'message' => $erreur->getMessage()];
        }

        $utilisateur = $this->store->trouverUtilisateur($utilisateurId);
        if ($utilisateur === null) {
            return ['reussi' => false, 'message' => 'Compte introuvable.'];
        }
        if ($utilisateur['email_verified_at'] !== null) {
            return ['reussi' => true, 'message' => 'Adresse e-mail déjà vérifiée.'];
        }

        $ligne = $this->store->trouverCode($utilisateurId);
        if ($ligne === null) {
            return ['reussi' => false, 'message' => 'Aucun code actif. Demandez un nouveau code.'];
        }

        if (ReglesVerification::estExpire(new DateTimeImmutable($ligne['expires_at']), new DateTimeImmutable())) {
            $this->store->supprimerCode($utilisateurId);
            return ['reussi' => false, 'message' => 'Ce code a expiré. Demandez un nouveau code.'];
        }

        if ((int) $ligne['attempts'] >= ReglesVerification::MAX_ESSAIS) {
            $this->store->supprimerCode($utilisateurId);
            return ['reussi' => false, 'message' => 'Trop d\'essais. Demandez un nouveau code.'];
        }

        if (!Hash::check($code, $ligne['code_hash'])) {
            $this->store->incrementerEssais($utilisateurId);
            $restants = ReglesVerification::MAX_ESSAIS - ((int) $ligne['attempts'] + 1);
            if ($restants <= 0) {
                $this->store->supprimerCode($utilisateurId);
                return ['reussi' => false, 'message' => 'Code incorrect. Trop d\'essais : demandez un nouveau code.'];
            }
            return ['reussi' => false, 'message' => "Code incorrect. Il reste $restants essai(s)."];
        }

        $this->store->marquerVerifie($utilisateurId);
        $this->store->supprimerCode($utilisateurId);

        return ['reussi' => true, 'message' => 'Adresse e-mail vérifiée.'];
    }
}