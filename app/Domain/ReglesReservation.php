<?php

namespace App\Domain;

use DateTimeImmutable;
use InvalidArgumentException;

class ReglesReservation {
    const HEURE_OUVERTURE = '04:00';
    const HEURE_FERMETURE = '23:00';

    public static function verifierHoraires(Creneau $creneau): void {
        $debut = $creneau->debut();
        $fin   = $creneau->fin();

        if ($debut->format('Y-m-d') !== $fin->format('Y-m-d')) {
            throw new InvalidArgumentException(
                'La réservation doit commencer et finir le même jour.'
            );
        }

        if ($debut->format('H:i') < self::HEURE_OUVERTURE
            || $fin->format('H:i') > self::HEURE_FERMETURE) {
            throw new InvalidArgumentException(
                'Les réservations sont possibles de 04h00 à 23h00 uniquement.'
            );
        }

    }
        public static function verifierHeuresOuverture(DateTimeImmutable $debut, DateTimeImmutable $fin): void {
        $heureDebut = $debut->format('H:i');
        $heureFin   = $fin->format('H:i');

        if ($heureDebut < self::HEURE_OUVERTURE || $heureDebut > self::HEURE_FERMETURE
            || $heureFin < self::HEURE_OUVERTURE || $heureFin > self::HEURE_FERMETURE) {
            throw new InvalidArgumentException(
                'Les réservations sont possibles de 04h00 à 23h00 uniquement.'
            );
        }
    }

    public static function verifierDebutFutur(Creneau $creneau, DateTimeImmutable $maintenant): void {
        if ($creneau->debut() <= $maintenant) {
            throw new InvalidArgumentException('Le début doit être dans le futur.');
        }
    }

    public static function peutAnnuler(
        int $proprietaireId,
        int $utilisateurId,
        Creneau $creneau,
        DateTimeImmutable $maintenant
    ): bool {
        return $proprietaireId === $utilisateurId
            && $creneau->debut() > $maintenant;
    }

    public static function verifierFinFuture(Creneau $creneau, DateTimeImmutable $maintenant): void {
        if ($creneau->fin() <= $maintenant) {
            throw new InvalidArgumentException('La période bloquée doit se terminer dans le futur.');
        }
    }

    public static function verifierMotif(string $motif): void {
        if ($motif === '') {
            throw new InvalidArgumentException('Le motif est obligatoire.');
        }
        if (mb_strlen($motif) > 255) {
            throw new InvalidArgumentException('Le motif ne doit pas dépasser 255 caractères.');
        }
    }
        public static function etatMaintenance(Creneau $creneau, DateTimeImmutable $maintenant): string
    {
        if ($creneau->fin() <= $maintenant) {
            return 'passee';
        }
        if ($creneau->debut() >= $maintenant) {
            return 'a_venir';
        }
        return 'en_cours';
    }
    }