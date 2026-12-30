<?php
class PlanningMySQL implements PlanningStore {
    private const FORMAT = 'Y-m-d H:i:s';

    public function trouverSalle(int $salleId): ?array {
        $requete = Database::connect()->prepare(
            'SELECT id, name, is_active FROM rooms WHERE id = :id'
        );
        $requete->execute([':id' => $salleId]);
        $salle = $requete->fetch();
        return $salle ?: null;
    }

    public function reservationsEnConflit(
        int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin
    ): int {
        $requete = Database::connect()->prepare(
            "SELECT COUNT(*) FROM reservations
             WHERE room_id = :salle
               AND status = 'confirmed'
               AND starts_at < :fin
               AND ends_at   > :debut"
        );
        $requete->execute([
            ':salle' => $salleId,
            ':debut' => $debut->format(self::FORMAT),
            ':fin'   => $fin->format(self::FORMAT),
        ]);
        return (int) $requete->fetchColumn();
    }

    public function maintenancesEnConflit(
        int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin
    ): int {
        $requete = Database::connect()->prepare(
            'SELECT COUNT(*) FROM maintenance_blocks
             WHERE room_id = :salle
               AND starts_at < :fin
               AND ends_at   > :debut'
        );
        $requete->execute([
            ':salle' => $salleId,
            ':debut' => $debut->format(self::FORMAT),
            ':fin'   => $fin->format(self::FORMAT),
        ]);
        return (int) $requete->fetchColumn();
    }
        public function commencerTransaction(): void
    {
        Database::connect()->beginTransaction();
    }

    public function validerTransaction(): void
    {
        Database::connect()->commit();
    }

    public function annulerTransaction(): void
    {
        $pdo = Database::connect();
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }

    public function verrouillerSalle(int $salleId): ?array
    {
        $requete = Database::connect()->prepare(
            'SELECT id, name, is_active FROM rooms WHERE id = :id FOR UPDATE'
        );
        $requete->execute([':id' => $salleId]);
        $salle = $requete->fetch();

        return $salle === false ? null : $salle;
    }

    public function creerReservation(int $utilisateurId, int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin): int
    {
        $pdo = Database::connect();
        $requete = $pdo->prepare(
            "INSERT INTO reservations (user_id, room_id, starts_at, ends_at, status)
             VALUES (:user_id, :room_id, :debut, :fin, 'confirmed')"
        );
        $requete->execute([
            ':user_id' => $utilisateurId,
            ':room_id' => $salleId,
            ':debut'   => $debut->format(self::FORMAT),
            ':fin'     => $fin->format(self::FORMAT),
        ]);

        return (int) $pdo->lastInsertId();
    }
        public function reservationsDeUtilisateur(int $utilisateurId): array
    {
        $requete = Database::connect()->prepare(
            'SELECT r.id, r.room_id, rooms.name AS salle, r.starts_at, r.ends_at, r.status
             FROM reservations r
             JOIN rooms ON rooms.id = r.room_id
             WHERE r.user_id = :user_id
             ORDER BY r.starts_at DESC'
        );
        $requete->execute([':user_id' => $utilisateurId]);

        return $requete->fetchAll();
    }
        public function trouverReservation(int $reservationId): ?array
    {
        $requete = Database::connect()->prepare(
            'SELECT id, user_id, room_id, starts_at, ends_at, status
             FROM reservations WHERE id = :id'
        );
        $requete->execute([':id' => $reservationId]);
        $ligne = $requete->fetch();

        return $ligne === false ? null : $ligne;
    }

    public function marquerAnnulee(int $reservationId): void
    {
        $requete = Database::connect()->prepare(
            "UPDATE reservations SET status = 'cancelled' WHERE id = :id"
        );
        $requete->execute([':id' => $reservationId]);
    }
        public function creerMaintenance(int $adminId, int $salleId, DateTimeImmutable $debut, DateTimeImmutable $fin, string $motif): int
    {
        $pdo = Database::connect();
        $requete = $pdo->prepare(
            'INSERT INTO maintenance_blocks (room_id, created_by, starts_at, ends_at, reason)
             VALUES (:room_id, :created_by, :debut, :fin, :motif)'
        );
        $requete->execute([
            ':room_id'    => $salleId,
            ':created_by' => $adminId,
            ':debut'      => $debut->format(self::FORMAT),
            ':fin'        => $fin->format(self::FORMAT),
            ':motif'      => $motif,
        ]);

        return (int) $pdo->lastInsertId();
    }

        public function occupationsDansPeriode(DateTimeImmutable $debut, DateTimeImmutable $fin): array
    {
        $pdo = Database::connect();
        $requete = $pdo->prepare(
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
             ORDER BY room_name, starts_at"
        );
        $requete->execute([
            ':fin1'   => $fin->format(self::FORMAT),
            ':debut1' => $debut->format(self::FORMAT),
            ':fin2'   => $fin->format(self::FORMAT),
            ':debut2' => $debut->format(self::FORMAT),
        ]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
        public function occupationParSalle(DateTimeImmutable $debut, DateTimeImmutable $fin): array
    {
        $pdo = Database::connect();
        $params = [
            ':debut' => $debut->format(self::FORMAT),
            ':fin'   => $fin->format(self::FORMAT),
        ];

        $salles = $pdo->query('SELECT id, name FROM rooms WHERE is_active = 1 ORDER BY name')
                      ->fetchAll(PDO::FETCH_ASSOC);

        $requete = $pdo->prepare(
            "SELECT room_id, starts_at, ends_at FROM reservations
             WHERE status = 'confirmed' AND starts_at < :fin AND ends_at > :debut"
        );
        $requete->execute($params);
        $reservations = $requete->fetchAll(PDO::FETCH_ASSOC);

        $requete = $pdo->prepare(
            'SELECT room_id, starts_at, ends_at FROM maintenance_blocks
             WHERE starts_at < :fin AND ends_at > :debut'
        );
        $requete->execute($params);
        $maintenances = $requete->fetchAll(PDO::FETCH_ASSOC);

        return ['salles' => $salles, 'reservations' => $reservations, 'maintenances' => $maintenances];
    }
        public function listerMaintenances(): array
    {
        $pdo = Database::connect();
        return $pdo->query(
            'SELECT m.id, rm.name AS room_name, m.starts_at, m.ends_at, m.reason, u.name AS admin_name
             FROM maintenance_blocks m
             JOIN rooms rm ON rm.id = m.room_id
             JOIN users u ON u.id = m.created_by
             ORDER BY m.starts_at DESC
             LIMIT 100'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverMaintenance(int $id): ?array
    {
        $requete = Database::connect()->prepare(
            'SELECT id, room_id, starts_at, ends_at FROM maintenance_blocks WHERE id = :id'
        );
        $requete->execute([':id' => $id]);
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : $ligne;
    }

    public function supprimerMaintenance(int $id): void
    {
        $requete = Database::connect()->prepare('DELETE FROM maintenance_blocks WHERE id = :id');
        $requete->execute([':id' => $id]);
    }

    public function terminerMaintenance(int $id, DateTimeImmutable $fin): void
    {
        $requete = Database::connect()->prepare('UPDATE maintenance_blocks SET ends_at = :fin WHERE id = :id');
        $requete->execute([':fin' => $fin->format(self::FORMAT), ':id' => $id]);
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
            $params[':du'] = $filtres['du']->format(self::FORMAT);
        }
        if (!empty($filtres['au'])) {
            $sql .= ' AND r.starts_at < :au';
            $params[':au'] = $filtres['au']->format(self::FORMAT);
        }
        if (!empty($filtres['salle_id'])) {
            $sql .= ' AND r.room_id = :salle';
            $params[':salle'] = (int) $filtres['salle_id'];
        }
        if (!empty($filtres['statut'])) {
            $sql .= ' AND r.status = :statut';
            $params[':statut'] = $filtres['statut'];
        }
        if (!empty($filtres['q'])) {
            $sql .= ' AND (u.name LIKE :q1 OR u.email LIKE :q2)';
            $params[':q1'] = '%' . $filtres['q'] . '%';
            $params[':q2'] = '%' . $filtres['q'] . '%';
        }

        $sql .= ' ORDER BY r.starts_at DESC LIMIT 200';

        $requete = Database::connect()->prepare($sql);
        $requete->execute($params);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
        public function etatAbusVerrouille(int $utilisateurId): int
    {
        $pdo = Database::connect();
        $pdo->prepare('INSERT IGNORE INTO abuse_states (user_id) VALUES (:u)')
            ->execute([':u' => $utilisateurId]);

        $requete = $pdo->prepare('SELECT state FROM abuse_states WHERE user_id = :u FOR UPDATE');
        $requete->execute([':u' => $utilisateurId]);

        return (int) $requete->fetchColumn();
    }

    public function enregistrerEtatAbus(int $utilisateurId, int $etat): void
    {
        $requete = Database::connect()->prepare(
            'UPDATE abuse_states SET state = :etat WHERE user_id = :u'
        );
        $requete->execute([':etat' => $etat, ':u' => $utilisateurId]);
    }

    public function reservationsHonoreesNonTraitees(int $utilisateurId, DateTimeImmutable $maintenant): array
    {
        $requete = Database::connect()->prepare(
            "SELECT id FROM reservations
             WHERE user_id = :u AND status = 'confirmed'
               AND honored_applied = 0 AND ends_at <= :maintenant
             ORDER BY ends_at"
        );
        $requete->execute([
            ':u'          => $utilisateurId,
            ':maintenant' => $maintenant->format(self::FORMAT),
        ]);

        return $requete->fetchAll(PDO::FETCH_COLUMN);
    }

    public function marquerHonoree(int $reservationId): void
    {
        $requete = Database::connect()->prepare(
            'UPDATE reservations SET honored_applied = 1 WHERE id = :id'
        );
        $requete->execute([':id' => $reservationId]);
    }
        public function listerComptesSuspects(): array
    {
        return Database::connect()->query(
            'SELECT u.id, u.name, u.email, a.updated_at
             FROM abuse_states a
             JOIN users u ON u.id = a.user_id
             WHERE a.state = 3
             ORDER BY a.updated_at DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reinitialiserEtatAbus(int $utilisateurId): void
    {
        $requete = Database::connect()->prepare(
            'UPDATE abuse_states SET state = 0 WHERE user_id = :u'
        );
        $requete->execute([':u' => $utilisateurId]);
    }
}
