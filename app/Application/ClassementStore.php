<?php

namespace App\Application;

use DateTimeImmutable;

interface ClassementStore
{
    /**
     * Pour chaque salle ACTIVE : ['id', 'name', 'total'] ou total est le nombre
     * de reservations confirmees qui commencent dans [$debut, $fin[.
     * Les salles sans reservation apparaissent avec un total de 0.
     */
    public function compterReservationsParSalle(DateTimeImmutable $debut, DateTimeImmutable $fin): array;
}