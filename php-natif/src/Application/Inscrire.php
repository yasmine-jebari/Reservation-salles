<?php

require_once __DIR__ . '/ComptesStore.php';
require_once __DIR__ . '/../Domain/ReglesCompte.php';

class Inscrire
{
    private ComptesStore $store;

    public function __construct(ComptesStore $store)
    {
        $this->store = $store;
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
            $id = $this->store->create($nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT));
        } catch (Throwable $erreur) {
            return ['reussi' => false, 'message' => "Une erreur est survenue, le compte n'a pas été créé."];
        }

        $utilisateur = $this->store->findById($id);
        unset($utilisateur['password']);

        return ['reussi' => true, 'message' => 'Compte créé.', 'utilisateur' => $utilisateur];
    }
}