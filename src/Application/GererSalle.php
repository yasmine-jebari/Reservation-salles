<?php

require_once __DIR__ . '/CatalogueStore.php';
require_once __DIR__ . '/PlanningStore.php';

class GererSalle
{
    private CatalogueStore $catalogue;
    private PlanningStore $planning;

    public function __construct(CatalogueStore $catalogue, PlanningStore $planning)
    {
        $this->catalogue = $catalogue;
        $this->planning = $planning;
    }

    public function creer(string $nom, string $capacite, string $batiment, string $etage, array $equipements = []): array
    {
        try {
            $donnees = $this->valider($nom, $capacite, $batiment, $etage);
        } catch (InvalidArgumentException $erreur) {
            return ['reussi' => false, 'message' => $erreur->getMessage()];
        }

        $id = $this->catalogue->creerSalle(
            $donnees['nom'],
            $donnees['capacite'],
            $donnees['batiment'],
            $donnees['etage']
        );
        $this->catalogue->definirEquipements($id, $this->equipementsValides($equipements));

        return ['reussi' => true, 'message' => 'Salle créée.', 'id' => $id];
    }

    public function modifier(int $salleId, string $nom, string $capacite, string $batiment, string $etage, array $equipements = []): array
    {
        if ($this->catalogue->trouverSalleAdmin($salleId) === null) {
            return ['reussi' => false, 'message' => 'Salle introuvable.'];
        }

        try {
            $donnees = $this->valider($nom, $capacite, $batiment, $etage);
        } catch (InvalidArgumentException $erreur) {
            return ['reussi' => false, 'message' => $erreur->getMessage()];
        }

        $this->catalogue->modifierSalle(
            $salleId,
            $donnees['nom'],
            $donnees['capacite'],
            $donnees['batiment'],
            $donnees['etage']
        );
        $this->catalogue->definirEquipements($salleId, $this->equipementsValides($equipements));

        return ['reussi' => true, 'message' => 'Salle modifiée.'];
    }

    public function ajouterEquipement(string $nom): array
    {
        $nom = trim($nom);

        if ($nom === '' || mb_strlen($nom) > 100) {
            return ['reussi' => false, 'message' => "Nom de l'équipement obligatoire (100 caractères maximum)."];
        }

        foreach ($this->catalogue->listerEquipements() as $existant) {
            if (mb_strtolower($existant['name']) === mb_strtolower($nom)) {
                return ['reussi' => false, 'message' => 'Cet équipement existe déjà.'];
            }
        }

        $this->catalogue->creerEquipement($nom);

        return ['reussi' => true, 'message' => 'Équipement « ' . $nom . ' » ajouté.'];
    }

    public function desactiver(int $salleId, DateTimeImmutable $maintenant): array
    {
        // Transaction + verrou : personne ne peut réserver cette salle pendant la vérification
        $this->planning->commencerTransaction();

        try {
            $salle = $this->planning->verrouillerSalle($salleId);

            if ($salle === null) {
                $this->planning->annulerTransaction();
                return ['reussi' => false, 'message' => 'Salle introuvable.'];
            }

            if ((int) $salle['is_active'] === 0) {
                $this->planning->annulerTransaction();
                return ['reussi' => false, 'message' => 'Cette salle est déjà désactivée.'];
            }

            // Réservations confirmées en cours ou à venir = qui se terminent après maintenant
            $jusquaLaFin = new DateTimeImmutable('9999-12-31 23:59:59');
            $actives = $this->planning->reservationsEnConflit($salleId, $maintenant, $jusquaLaFin);

            if ($actives > 0) {
                $this->planning->annulerTransaction();
                return [
                    'reussi'  => false,
                    'message' => 'Impossible de désactiver « ' . $salle['name'] . ' » : '
                        . $actives . ' réservation(s) confirmée(s) en cours ou à venir.',
                ];
            }

            $this->catalogue->desactiverSalle($salleId);
            $this->planning->validerTransaction();

            return ['reussi' => true, 'message' => 'Salle « ' . $salle['name'] . ' » désactivée.'];
        } catch (Throwable $erreur) {
            $this->planning->annulerTransaction();
            return ['reussi' => false, 'message' => "Une erreur est survenue, la salle n'a pas été désactivée."];
        }
    }

    public function reactiver(int $salleId): array
    {
        $salle = $this->catalogue->trouverSalleAdmin($salleId);

        if ($salle === null) {
            return ['reussi' => false, 'message' => 'Salle introuvable.'];
        }

        $this->catalogue->reactiverSalle($salleId);

        return ['reussi' => true, 'message' => 'Salle « ' . $salle['name'] . ' » réactivée.'];
    }

    // On ne garde que des équipements qui existent vraiment (le formulaire peut être falsifié)
    private function equipementsValides(array $ids): array
    {
        $existants = array_map(
            fn($equipement) => (int) $equipement['id'],
            $this->catalogue->listerEquipements()
        );

        return array_values(array_intersect(array_unique(array_map('intval', $ids)), $existants));
    }

    private function valider(string $nom, string $capacite, string $batiment, string $etage): array
    {
        $nom = trim($nom);
        $capacite = trim($capacite);
        $batiment = trim($batiment);
        $etage = trim($etage);

        if ($nom === '' || mb_strlen($nom) > 100) {
            throw new InvalidArgumentException('Nom obligatoire (100 caractères maximum).');
        }
        if (filter_var($capacite, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            throw new InvalidArgumentException('La capacité doit être un nombre entier supérieur ou égal à 1.');
        }
        if (mb_strlen($batiment) > 100) {
            throw new InvalidArgumentException('Bâtiment : 100 caractères maximum.');
        }
        if ($etage !== '' && filter_var($etage, FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException("L'étage doit être un nombre entier.");
        }

        return [
            'nom'      => $nom,
            'capacite' => (int) $capacite,
            'batiment' => $batiment !== '' ? $batiment : null,
            'etage'    => $etage !== '' ? (int) $etage : null,
        ];
    }
}