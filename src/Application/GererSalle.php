<?php

require_once __DIR__ . '/CatalogueStore.php';

class GererSalle
{
    private CatalogueStore $catalogue;

    public function __construct(CatalogueStore $catalogue)
    {
        $this->catalogue = $catalogue;
    }

    public function creer(string $nom, string $capacite, string $batiment, string $etage): array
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

        return ['reussi' => true, 'message' => 'Salle créée.', 'id' => $id];
    }

    public function modifier(int $salleId, string $nom, string $capacite, string $batiment, string $etage): array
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

        return ['reussi' => true, 'message' => 'Salle modifiée.'];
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