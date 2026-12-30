<?php

namespace App\Application;

interface ComptesStore
{
    public function emailExists(string $email, ?int $exceptId = null): bool;

    public function create(string $nom, string $email, string $motDePasseHache): int;

    public function findById(int $id): ?array;

    public function updateProfile(int $id, string $nom, string $email): void;

    public function updatePassword(int $id, string $motDePasseHache): void;
}