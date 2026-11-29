<?php

require_once __DIR__ . '/ComptesStore.php';

class Connecter
{
    private ComptesStore $store;

    public function __construct(ComptesStore $store)
    {
        $this->store = $store;
    }

    public function executer(string $email, string $motDePasse): array
    {
        $email = strtolower(trim($email));
        $utilisateur = $this->store->findByEmail($email);

        // Même message si l'e-mail ou le mot de passe est faux : on ne révèle pas quels comptes existent
        if ($utilisateur === null || !password_verify($motDePasse, $utilisateur['password'])) {
            return ['reussi' => false, 'message' => 'E-mail ou mot de passe incorrect.'];
        }

        unset($utilisateur['password']);

        return ['reussi' => true, 'message' => 'Connexion réussie.', 'utilisateur' => $utilisateur];
    }
}