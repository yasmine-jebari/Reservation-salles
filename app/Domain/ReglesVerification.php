<?php

namespace App\Domain;

use DateTimeImmutable;
use InvalidArgumentException;

class ReglesVerification
{
    public const DUREE_VALIDITE_MINUTES = 15;
    public const MAX_ESSAIS = 5;
    public const DELAI_RENVOI_SECONDES = 60;

    public static function genererCode(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public static function verifierFormat(string $code): string
    {
        $code = preg_replace('/\s+/', '', $code);
        if (!preg_match('/^\d{6}$/', $code)) {
            throw new InvalidArgumentException('Le code doit contenir exactement 6 chiffres.');
        }
        return $code;
    }

    public static function estExpire(DateTimeImmutable $expireA, DateTimeImmutable $maintenant): bool
    {
        return $maintenant >= $expireA;
    }

    public static function renvoiTropTot(DateTimeImmutable $dernierEnvoi, DateTimeImmutable $maintenant): bool
    {
        return ($maintenant->getTimestamp() - $dernierEnvoi->getTimestamp()) < self::DELAI_RENVOI_SECONDES;
    }
}