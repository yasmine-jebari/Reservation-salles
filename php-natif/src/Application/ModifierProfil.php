<?php

require_once __DIR__ . '/ComptesStore.php';
require_once __DIR__ . '/../Domain/ReglesCompte.php';

class ModifierProfil
{
    private ComptesStore $store;

    public function __construct(ComptesStore $store)
    {
        $this->store = $store;
    }

    public function executer(
        int $utilisateurId,
        string $nom,
        string $email,
        string $motDePasseActuel,
        string $nouveauMotDePasse
    ): array {
        $nom = trim($nom);
        $email = strtolower(trim($email));

        $utilisateur = $this->store->findById($utilisateurId);
        if ($utilisateur === null) {
            return ['reussi' => false, 'message' => 'Utilisateur introuvable.'];
        }

        try {
            ReglesCompte::verifierNom($nom);
            ReglesCompte::verifierEmail($email);

            if ($nouveauMotDePasse !== '') {
                if (!password_verify($motDePasseActuel, $utilisateur['password'])) {
                    throw new InvalidArgumentException('Mot de passe actuel incorrect.');
                }
                ReglesCompte::verifierMotDePasse($nouveauMotDePasse);
            }
        } catch (InvalidArgumentException $erreur) {
            return ['reussi' => false, 'message' => $erreur->getMessage()];
        }

        if ($this->store->emailExists($email, $utilisateurId)) {
            return ['reussi' => false, 'message' => 'Cette adresse e-mail est déjà utilisée.'];
        }

        $this->store->updateProfile($utilisateurId, $nom, $email);
        if ($nouveauMotDePasse !== '') {
            $this->store->updatePassword($utilisateurId, password_hash($nouveauMotDePasse, PASSWORD_DEFAULT));
        }

        $utilisateur = $this->store->findById($utilisateurId);
        unset($utilisateur['password']);

        return ['reussi' => true, 'message' => 'Profil mis à jour.', 'utilisateur' => $utilisateur];
    }
}