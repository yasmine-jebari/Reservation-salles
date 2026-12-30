<?php

namespace App\Application;

use App\Domain\ReglesCompte;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use Throwable;

class Inscrire
{
    public function __construct(private ComptesStore $store)
    {
    }

    public function executer(string $nom, string $email, string $motDePasse, string $confirmation): array
    {
        $nom = trim($nom);
        $email = strtolower(trim($email));

        try {
            ReglesCompte::verifierNom($nom);
            ReglesCompte::verifierEmail($email);
            ReglesCompte::verifierMotDePasse($motDePasse);
            ReglesCompte::verifierConfirmation($motDePasse, $confirmation);
        } catch (InvalidArgumentException $erreur) {
            return ['reussi' => false, 'message' => $erreur->getMessage()];
        }

        if ($this->store->emailExists($email)) {
            return ['reussi' => false, 'message' => 'Cette adresse e-mail est déjà utilisée.'];
        }

        try {
            $id = $this->store->create($nom, $email, Hash::make($motDePasse));
        } catch (Throwable $erreur) {
            return ['reussi' => false, 'message' => "Une erreur est survenue, le compte n'a pas été créé."];
        }

        $utilisateur = $this->store->findById($id);
        unset($utilisateur['password']);

        return ['reussi' => true, 'message' => 'Compte créé.', 'utilisateur' => $utilisateur];
    }
}