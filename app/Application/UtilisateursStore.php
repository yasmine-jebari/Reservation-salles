<?php

namespace App\Application;

interface UtilisateursStore
{
    /**
     * Utilisateurs correspondant aux filtres : tableaux avec
     * id, name, email, role, created_at. Jamais le mot de passe.
     */
    public function rechercher(array $filtres): array;
}