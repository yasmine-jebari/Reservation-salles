<?php

require_once __DIR__ . '/CatalogueStore.php';
require_once __DIR__ . '/../Domain/Creneau.php';

class ClassementSalles
{
    private CatalogueStore $catalogue;

    public function __construct(CatalogueStore $catalogue)
    {
        $this->catalogue = $catalogue;
    }

    public function executer(string $role, string $du, string $au): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'message' => "Cette page est réservée à l'administrateur."];
        }

        $debut = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $du);
        $fin   = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $au);
        if ($debut === false || $fin === false) {
            return ['reussi' => false, 'message' => 'La période est invalide.'];
        }

        try {
            new Creneau($debut, $fin);
        } catch (InvalidArgumentException $erreur) {
            return ['reussi' => false, 'message' => $erreur->getMessage()];
        }

        if ($fin->getTimestamp() - $debut->getTimestamp() > 366 * 86400) {
            return ['reussi' => false, 'message' => 'La période ne doit pas dépasser 366 jours.'];
        }

        $lignes = $this->catalogue->classementSalles($debut, $fin);

        // Rang : deux salles avec le même nombre de réservations sont ex aequo
        $classement = [];
        $rang = 0;
        $precedent = null;
        foreach ($lignes as $position => $ligne) {
            $total = (int) $ligne['total'];
            if ($total !== $precedent) {
                $rang = $position + 1;
                $precedent = $total;
            }
            $classement[] = ['rang' => $rang, 'nom' => $ligne['name'], 'reservations' => $total];
        }

        return ['reussi' => true, 'salles' => $classement];
    }
}