<?php

namespace App\Infrastructure;

use App\Application\ComptesStore;
use Illuminate\Support\Facades\DB;

class LaravelComptesStore implements ComptesStore
{
    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $requete = DB::table('users')->where('email', $email);
        if ($exceptId !== null) {
            $requete->where('id', '!=', $exceptId);
        }
        return $requete->exists();
    }

    public function create(string $nom, string $email, string $motDePasseHache): int
    {
        return (int) DB::table('users')->insertGetId([
            'name' => $nom,
            'email' => $email,
            'password' => $motDePasseHache,
            'role' => 'employee',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function findById(int $id): ?array
    {
        $ligne = DB::table('users')->where('id', $id)->first();
        return $ligne ? (array) $ligne : null;
    }

    public function updateProfile(int $id, string $nom, string $email): void
    {
        DB::table('users')->where('id', $id)->update([
            'name' => $nom,
            'email' => $email,
            'updated_at' => now(),
        ]);
    }

    public function updatePassword(int $id, string $motDePasseHache): void
    {
        DB::table('users')->where('id', $id)->update([
            'password' => $motDePasseHache,
            'updated_at' => now(),
        ]);
    }
}