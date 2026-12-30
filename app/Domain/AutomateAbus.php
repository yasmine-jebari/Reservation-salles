<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Automate fini déterministe de détection des annulations abusives.
 *
 * Alphabet : r = réservation créée, a = réservation annulée, h = réservation honorée.
 * États    : 0 (q0) comportement normal, 1 (q1) et 2 (q2) après une et deux annulations,
 *            3 (q3) état final : comportement suspect (état puits).
 *
 * Classe pure du Domain : aucune base de données, aucun HTTP.
 */
class AutomateAbus
{
    public const NORMAL  = 0;
    public const SUSPECT = 3;

    // Table de transition δ : TRANSITIONS[état][symbole] = nouvel état
    private const TRANSITIONS = [
        0 => ['r' => 0, 'a' => 1, 'h' => 0],
        1 => ['r' => 1, 'a' => 2, 'h' => 0],
        2 => ['r' => 2, 'a' => 3, 'h' => 0],
        3 => ['r' => 3, 'a' => 3, 'h' => 3],
    ];

    /** Applique une seule transition : δ(état, symbole). */
    public static function transition(int $etat, string $symbole): int
    {
        if (!isset(self::TRANSITIONS[$etat][$symbole])) {
            throw new InvalidArgumentException("Transition inconnue : état $etat, symbole '$symbole'.");
        }

        return self::TRANSITIONS[$etat][$symbole];
    }

    /** Lit un mot (ex. "rarhra") depuis un état et renvoie l'état d'arrivée. Utile pour les tests. */
    public static function lire(string $mot, int $etatInitial = self::NORMAL): int
    {
        $etat = $etatInitial;
        foreach (str_split($mot) as $symbole) {
            $etat = self::transition($etat, $symbole);
        }

        return $etat;
    }

    public static function estSuspect(int $etat): bool
    {
        return $etat === self::SUSPECT;
    }
}