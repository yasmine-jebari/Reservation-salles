<?php

namespace App\Infrastructure;

use App\Application\PlanningStore;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class LaravelPlanningStore implements PlanningStore
{
    private const FORMAT = 'Y-m-d H:i:s';

    // Laravel renvoie des objets : on les convertit en tableaux, comme avant avec PDO.
    private function ligne(?object $ligne): ?array
    {
        return $ligne === null ? null : (array) $ligne;
    }

    private function lignes(array $lignes): array
    {
        return array_map(fn ($ligne) => (array) $ligne, $lignes);
    }

    // ---------- Lecture (disponibilité) ----------

    public function trouverSalle(int $salleId): ?array
    {
        return $this->ligne(DB::selectOne(
            'SELECT id, name, is_active FROM rooms WHERE id = :id',
            ['id' => $salleId]
        ));
    }

    public function reservationsEnConflit(int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin): int
    {
        return (int) DB::scalar(
            "SELECT COUNT(*) FROM reservations
             WHERE room_id = :salle
               AND status = 'confirmed'
               AND starts_at < :fin
               AND ends_at   > :debut",
            [
                'salle' => $salleId,
                'debut' => $debut->format(self::FORMAT),
                'fin'   => $fin->format(self::FORMAT),
            ]
        );
    }

    public function maintenancesEnConflit(int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin): int
    {
        return (int) DB::scalar(
            'SELECT COUNT(*) FROM maintenance_blocks
             WHERE room_id = :salle
               AND starts_at < :fin
               AND ends_at   > :debut',
            [
                'salle' => $salleId,
                'debut' => $debut->format(self::FORMAT),
                'fin'   => $fin->format(self::FORMAT),
            ]
        );
    }

    // ---------- Transaction et verrou ----------

    public function commencerTransaction(): void
    {
        DB::beginTransaction();
    }

    public function validerTransaction(): void
    {
        DB::commit();
    }

    public function annulerTransaction(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
    }

    public function verrouillerSalle(int $salleId): ?array
    {
        return $this->ligne(DB::selectOne(
            'SELECT id, name, is_active FROM rooms WHERE id = :id FOR UPDATE',
            ['id' => $salleId]
        ));
    }

    // ---------- Réservations ----------

    public function creerReservation(int $utilisateurId, int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin): int
    {
        return (int) DB::table('reservations')->insertGetId([
            'user_id'   => $utilisateurId,
            'room_id'   => $salleId,
            'starts_at' => $debut->format(self::FORMAT),
            'ends_at'   => $fin->format(self::FORMAT),
            'status'    => 'confirmed',
        ]);
    }

    public function reservationsDeUtilisateur(int $utilisateurId): array
    {
        return $this->lignes(DB::select(
            'SELECT r.id, r.room_id, rooms.name AS salle, r.starts_at, r.ends_at, r.status
             FROM reservations r
             JOIN rooms ON rooms.id = r.room_id
             WHERE r.user_id = :user_id
             ORDER BY r.starts_at DESC',
            ['user_id' => $utilisateurId]
        ));
    }

    public function trouverReservation(int $reservationId): ?array
    {
        return $this->ligne(DB::selectOne(
            'SELECT id, user_id, room_id, starts_at, ends_at, status
             FROM reservations WHERE id = :id',
            ['id' => $reservationId]
        ));
    }

    public function marquerAnnulee(int $reservationId): void
    {
        DB::update("UPDATE reservations SET status = 'cancelled' WHERE id = :id", ['id' => $reservationId]);
    }

    public function listerToutesReservations(array $filtres): array
    {
        $sql = "SELECT r.id, u.name AS user_name, u.email, rm.name AS room_name,
                       r.starts_at, r.ends_at, r.status
                FROM reservations r
                JOIN users u  ON u.id  = r.user_id
                JOIN rooms rm ON rm.id = r.room_id
                WHERE 1 = 1";
        $params = [];

        if (!empty($filtres['du'])) {
            $sql .= ' AND r.ends_at > :du';
            $params['du'] = $filtres['du']->format(self::FORMAT);
        }
        if (!empty($filtres['au'])) {
            $sql .= ' AND r.starts_at < :au';
            $params['au'] = $filtres['au']->format(self::FORMAT);
        }
        if (!empty($filtres['salle_id'])) {
            $sql .= ' AND r.room_id = :salle';
            $params['salle'] = (int) $filtres['salle_id'];
        }
        if (!empty($filtres['statut'])) {
            $sql .= ' AND r.status = :statut';
            $params['statut'] = $filtres['statut'];
        }
        if (!empty($filtres['q'])) {
            $sql .= ' AND (u.name LIKE :q1 OR u.email LIKE :q2)';
            $params['q1'] = '%' . $filtres['q'] . '%';
            $params['q2'] = '%' . $filtres['q'] . '%';
        }

        $sql .= ' ORDER BY r.starts_at DESC LIMIT 200';

        return $this->lignes(DB::select($sql, $params));
    }

    // ---------- Maintenance ----------

    public function creerMaintenance(int $adminId, int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin, string $motif): int
    {
        return (int) DB::table('maintenance_blocks')->insertGetId([
            'room_id'    => $salleId,
            'created_by' => $adminId,
            'starts_at'  => $debut->format(self::FORMAT),
            'ends_at'    => $fin->format(self::FORMAT),
            'reason'     => $motif,
        ]);
    }

    public function listerMaintenances(): array
    {
        return $this->lignes(DB::select(
            'SELECT m.id, rm.name AS room_name, m.starts_at, m.ends_at, m.reason, u.name AS admin_name
             FROM maintenance_blocks m
             JOIN rooms rm ON rm.id = m.room_id
             JOIN users u ON u.id = m.created_by
             ORDER BY m.starts_at DESC
             LIMIT 100'
        ));
    }

    public function trouverMaintenance(int $id): ?array
    {
        return $this->ligne(DB::selectOne(
            'SELECT id, room_id, starts_at, ends_at FROM maintenance_blocks WHERE id = :id',
            ['id' => $id]
        ));
    }

    public function supprimerMaintenance(int $id): void
    {
        DB::delete('DELETE FROM maintenance_blocks WHERE id = :id', ['id' => $id]);
    }

    public function terminerMaintenance(int $id, DateTimeImmutable $fin): void
    {
        DB::update(
            'UPDATE maintenance_blocks SET ends_at = :fin WHERE id = :id',
            ['fin' => $fin->format(self::FORMAT), 'id' => $id]
        );
    }

    // ---------- Calendrier et statistiques ----------

    public function occupationsDansPeriode(DateTimeImmutable $debut, DateTimeImmutable $fin): array
    {
        return $this->lignes(DB::select(
            "SELECT 'reservation' AS type, rm.name AS room_name, r.starts_at, r.ends_at, u.name AS detail
             FROM reservations r
             JOIN rooms rm ON rm.id = r.room_id
             JOIN users u ON u.id = r.user_id
             WHERE r.status = 'confirmed' AND r.starts_at < :fin1 AND r.ends_at > :debut1
             UNION ALL
             SELECT 'maintenance' AS type, rm.name AS room_name, m.starts_at, m.ends_at, m.reason AS detail
             FROM maintenance_blocks m
             JOIN rooms rm ON rm.id = m.room_id
             WHERE m.starts_at < :fin2 AND m.ends_at > :debut2
             ORDER BY room_name, starts_at",
            [
                'fin1'   => $fin->format(self::FORMAT),
                'debut1' => $debut->format(self::FORMAT),
                'fin2'   => $fin->format(self::FORMAT),
                'debut2' => $debut->format(self::FORMAT),
            ]
        ));
    }

    public function occupationParSalle(DateTimeImmutable $debut, DateTimeImmutable $fin): array
    {
        $params = [
            'debut' => $debut->format(self::FORMAT),
            'fin'   => $fin->format(self::FORMAT),
        ];

        $salles = DB::select('SELECT id, name FROM rooms WHERE is_active = 1 ORDER BY name');

        $reservations = DB::select(
            "SELECT room_id, starts_at, ends_at FROM reservations
             WHERE status = 'confirmed' AND starts_at < :fin AND ends_at > :debut",
            $params
        );

        $maintenances = DB::select(
            'SELECT room_id, starts_at, ends_at FROM maintenance_blocks
             WHERE starts_at < :fin AND ends_at > :debut',
            $params
        );

        return [
            'salles'       => $this->lignes($salles),
            'reservations' => $this->lignes($reservations),
            'maintenances' => $this->lignes($maintenances),
        ];
    }

    // ---------- Automate des abus ----------

    public function etatAbusVerrouille(int $utilisateurId): int
    {
        DB::insert('INSERT IGNORE INTO abuse_states (user_id) VALUES (:u)', ['u' => $utilisateurId]);

        return (int) DB::scalar(
            'SELECT state FROM abuse_states WHERE user_id = :u FOR UPDATE',
            ['u' => $utilisateurId]
        );
    }

    public function enregistrerEtatAbus(int $utilisateurId, int $etat): void
    {
        DB::update('UPDATE abuse_states SET state = :etat WHERE user_id = :u', ['etat' => $etat, 'u' => $utilisateurId]);
    }

    public function reservationsHonoreesNonTraitees(int $utilisateurId, DateTimeImmutable $maintenant): array
    {
        $lignes = DB::select(
            "SELECT id FROM reservations
             WHERE user_id = :u AND status = 'confirmed'
               AND honored_applied = 0 AND ends_at <= :maintenant
             ORDER BY ends_at",
            ['u' => $utilisateurId, 'maintenant' => $maintenant->format(self::FORMAT)]
        );

        return array_map(fn ($ligne) => (int) $ligne->id, $lignes);
    }

    public function marquerHonoree(int $reservationId): void
    {
        DB::update('UPDATE reservations SET honored_applied = 1 WHERE id = :id', ['id' => $reservationId]);
    }

    public function listerComptesSuspects(): array
    {
        return $this->lignes(DB::select(
            'SELECT u.id, u.name, u.email, a.updated_at
             FROM abuse_states a
             JOIN users u ON u.id = a.user_id
             WHERE a.state = 3
             ORDER BY a.updated_at DESC'
        ));
    }

    public function reinitialiserEtatAbus(int $utilisateurId): void
    {
        DB::update('UPDATE abuse_states SET state = 0 WHERE user_id = :u', ['u' => $utilisateurId]);
    }
  
    // ---------- Dashboard admin ----------

    public function compterReservationsParStatut(string $debut, string $fin): array
    {
        $lignes = DB::table('reservations')
            ->where('starts_at', '>=', $debut)
            ->where('starts_at', '<', $fin)
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'confirmed' => (int) ($lignes['confirmed'] ?? 0),
            'cancelled' => (int) ($lignes['cancelled'] ?? 0),
        ];
    }

    public function compterComptesSignales(): int
    {
        return (int) DB::scalar('SELECT COUNT(*) FROM abuse_states WHERE state = 3');
    }

    public function reservationsParHeure(string $debut, string $fin): array
    {
        return DB::table('reservations')
            ->where('status', 'confirmed')
            ->where('starts_at', '>=', $debut)
            ->where('starts_at', '<', $fin)
            ->selectRaw('HOUR(starts_at) AS h, COUNT(*) AS total')
            ->groupByRaw('HOUR(starts_at)')
            ->pluck('total', 'h')
            ->all();
    }

    public function reservationsParJourSemaine(string $debut, string $fin): array
    {
        return DB::table('reservations')
            ->where('status', 'confirmed')
            ->where('starts_at', '>=', $debut)
            ->where('starts_at', '<', $fin)
            ->selectRaw('WEEKDAY(starts_at) AS j, COUNT(*) AS total')
            ->groupByRaw('WEEKDAY(starts_at)')
            ->pluck('total', 'j')
            ->all();
    }
}