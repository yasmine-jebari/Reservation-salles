<?php

require_once __DIR__ . '/PlanningStore.php';
require_once __DIR__ . '/../Domain/Creneau.php';
require_once __DIR__ . '/../Domain/ReglesReservation.php';

class ModifierMaintenance
{
    private PlanningStore $store;

    public function __construct(PlanningStore $store)
    {
        $this->store = $store;
    }

    public function executer(string $role, int $id, string $operation, DateTimeImmutable $maintenant): array
    {
        if ($role !== 'admin') {
            return $this->resultat(false, "Cette action est réservée à l'administrateur.");
        }

        try {
            $ligne = $this->store->trouverMaintenance($id);
            if ($ligne === null) {
                return $this->resultat(false, "Cette maintenance n'existe pas.");
            }

            $creneau = new Creneau(new DateTimeImmutable($ligne['starts_at']), new DateTimeImmutable($ligne['ends_at']));
            $etat = ReglesReservation::etatMaintenance($creneau, $maintenant);

            if ($operation === 'supprimer') {
                if ($etat !== 'a_venir') {
                    return $this->resultat(false, 'Seule une maintenance à venir peut être supprimée.');
                }
                $this->store->supprimerMaintenance($id);
                return $this->resultat(true, 'Maintenance supprimée.');
            }

            if ($operation === 'terminer') {
                if ($etat !== 'en_cours') {
                    return $this->resultat(false, 'Seule une maintenance en cours peut être terminée.');
                }
                $this->store->terminerMaintenance($id, $maintenant);
                return $this->resultat(true, 'Maintenance terminée : la salle est de nouveau disponible.');
            }

            return $this->resultat(false, 'Opération inconnue.');
        } catch (Throwable $erreur) {
            return $this->resultat(false, "Une erreur est survenue, rien n'a été modifié.");
        }
    }

    private function resultat(bool $reussi, string $message): array
    {
        return ['reussi' => $reussi, 'message' => $message];
    }
}