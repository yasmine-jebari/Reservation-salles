<?php

namespace App\Domain;

use DateTimeImmutable;
use InvalidArgumentException;

class RegleClassement
{
    public const DUREE_MAX_JOURS = 366;

    public static function verifierPeriode(DateTimeImmutable $debut, DateTimeImmutable $fin): void
    {
        if ($fin <= $debut) {
            throw new InvalidArgumentException('La fin de la période doit être après le début.');
        }

        if ($fin->getTimestamp() - $debut->getTimestamp() > self::DUREE_MAX_JOURS * 86400) {
            throw new InvalidArgumentException('La période ne doit pas dépasser ' . self::DUREE_MAX_JOURS . ' jours.');
        }
    }

    /**
     * Trie par nombre de reservations decroissant (puis par nom) et attribue un rang.
     * Deux salles avec le meme total ont le meme rang (ex aequo), le rang suivant est saute.
     * Entree : lignes ['id', 'name', 'total']. Sortie : memes lignes + 'rang' et 'ex_aequo'.
     */
    public static function attribuerRangs(array $lignes): array
    {
        foreach ($lignes as &$ligne) {
            $ligne['total'] = (int) $ligne['total'];
        }
        unset($ligne);

        usort($lignes, fn ($a, $b) => [$b['total'], $a['name']] <=> [$a['total'], $b['name']]);

        $rang = 0;
        $totalPrecedent = null;
        foreach ($lignes as $position => &$ligne) {
            if ($ligne['total'] !== $totalPrecedent) {
                $rang = $position + 1;
                $totalPrecedent = $ligne['total'];
            }
            $ligne['rang'] = $rang;
        }
        unset($ligne);

        $effectifs = array_count_values(array_column($lignes, 'rang'));
        foreach ($lignes as &$ligne) {
            $ligne['ex_aequo'] = $effectifs[$ligne['rang']] > 1;
        }
        unset($ligne);

        return $lignes;
    }
}