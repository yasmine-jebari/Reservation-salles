<?php

namespace App\Infrastructure;

use App\Application\VerificationStore;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class LaravelVerificationStore implements VerificationStore
{
    public function trouverUtilisateur(int $id): ?array
    {
        $ligne = DB::table('users')->select('id', 'name', 'email', 'email_verified_at')->where('id', $id)->first();
        return $ligne ? (array) $ligne : null;
    }

    public function enregistrerCode(int $utilisateurId, string $codeHache, DateTimeImmutable $expireA): void
    {
        DB::table('verification_codes')->updateOrInsert(
            ['user_id' => $utilisateurId],
            [
                'code_hash' => $codeHache,
                'attempts' => 0,
                'expires_at' => $expireA->format('Y-m-d H:i:s'),
                'last_sent_at' => now(),
            ]
        );
    }

    public function trouverCode(int $utilisateurId): ?array
    {
        $ligne = DB::table('verification_codes')->where('user_id', $utilisateurId)->first();
        return $ligne ? (array) $ligne : null;
    }

    public function incrementerEssais(int $utilisateurId): void
    {
        DB::table('verification_codes')->where('user_id', $utilisateurId)->increment('attempts');
    }

    public function supprimerCode(int $utilisateurId): void
    {
        DB::table('verification_codes')->where('user_id', $utilisateurId)->delete();
    }

    public function marquerVerifie(int $utilisateurId): void
    {
        DB::table('users')->where('id', $utilisateurId)->update([
            'email_verified_at' => now(),
            'updated_at' => now(),
        ]);
    }
}