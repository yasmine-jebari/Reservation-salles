<?php

namespace App\Application;

use App\Domain\ReglesSalle;
use InvalidArgumentException;

class GererSalles
{
    public function __construct(private GestionSallesStore $store)
    {
    }

    public function lister(string $role): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'salles' => []];
        }

        return ['reussi' => true, 'salles' => $this->store->listerToutes()];
    }

    public function listerEquipements(string $role): array
    {
        if ($role !== 'admin') {
            return [];
        }

        return $this->store->listerEquipements();
    }

    public function trouver(string $role, int $id): ?array
    {
        if ($role !== 'admin') {
            return null;
        }

        return $this->store->trouver($id);
    }

    public function creer(string $role, string $nom, string $capacite, string $batiment, string $etage, string $prix = '', array $equipements = []): array
    {
        try {
            ReglesSalle::verifierAdmin($role);
            $donnees = ReglesSalle::normaliser($nom, $capacite, $batiment, $etage, $prix);
            $donnees['equipements'] = $this->nettoyerEquipements($equipements);

            if ($this->store->nomExiste($donnees['nom'])) {
                return $this->echec('Une salle porte déjà ce nom.');
            }

            $this->store->creer($donnees);

            return ['reussi' => true, 'message' => 'Salle « ' . $donnees['nom'] . ' » créée.'];
        } catch (InvalidArgumentException $e) {
            return $this->echec($e->getMessage());
        }
    }

    public function modifier(string $role, int $id, string $nom, string $capacite, string $batiment, string $etage, string $prix = '', array $equipements = []): array
    {
        try {
            ReglesSalle::verifierAdmin($role);

            if ($this->store->trouver($id) === null) {
                return $this->echec('Salle introuvable.');
            }

            $donnees = ReglesSalle::normaliser($nom, $capacite, $batiment, $etage, $prix);
            $donnees['equipements'] = $this->nettoyerEquipements($equipements);

            if ($this->store->nomExiste($donnees['nom'], $id)) {
                return $this->echec('Une autre salle porte déjà ce nom.');
            }

            $this->store->modifier($id, $donnees);

            return ['reussi' => true, 'message' => 'Salle « ' . $donnees['nom'] . ' » modifiée.'];
        } catch (InvalidArgumentException $e) {
            return $this->echec($e->getMessage());
        }
    }

    public function changerActivation(string $role, int $id, bool $actif): array
    {
        try {
            ReglesSalle::verifierAdmin($role);

            $salle = $this->store->trouver($id);
            if ($salle === null) {
                return $this->echec('Salle introuvable.');
            }

            $this->store->changerActivation($id, $actif);

            return [
                'reussi'  => true,
                'message' => 'Salle « ' . $salle['name'] . ' » ' . ($actif ? 'réactivée.' : 'désactivée.'),
            ];
        } catch (InvalidArgumentException $e) {
            return $this->echec($e->getMessage());
        }
    }

    /** Garde uniquement des identifiants entiers, sans doublon. */
    private function nettoyerEquipements(array $brut): array
    {
        $ids = [];
        foreach ($brut as $valeur) {
            if (!is_scalar($valeur)) {
                continue;
            }
            $texte = trim((string) $valeur);
            if ($texte !== '' && ctype_digit($texte) && strlen($texte) <= 9) {
                $ids[] = (int) $texte;
            }
        }

        return array_values(array_unique($ids));
    }

    private function echec(string $message): array
    {
        return ['reussi' => false, 'message' => $message];
    }
}