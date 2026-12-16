<?php

namespace App\Model;

use Database;
use PDO;

class ReservationModel
{
    public function __construct(
        private PDO $db
    ) {
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM reservation ORDER BY date_reservation DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_reservation = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findAllByDepart($idDepart): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_depart = :id"
        );
        $stmt->execute(['id' => $idDepart]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByClient(int $id_client): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_client = :id"
        );
        $stmt->execute(['id' => $id_client]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function nombrePlaceRestanteParItineraire(int $id_itineraire): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM v_place_restante_par_itineraire WHERE id_itineraire = :id"
        );
        $stmt->execute(['id' => $id_itineraire]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function nombrePlaceRestanteParDepart(int $id_depart): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM v_nombre_place_restante_par_depart WHERE id_depart = :id"
        );
        $stmt->execute(['id' => $id_depart]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterReservation(
        int $id_client,
        int $id_depart,
        int $nombre_places,
        string $date_reservation
    ): int {
        if ($id_client <= 0) {
            throw new \InvalidArgumentException("Client invalide.");
        }

        if ($id_depart <= 0) {
            throw new \InvalidArgumentException("Départ invalide.");
        }

        if ($nombre_places <= 0) {
            throw new \InvalidArgumentException("Le nombre de places doit être supérieur à 0.");
        }

        try {
            $this->db->beginTransaction();

            // Vérifier si le client existe
            $stmt = $this->db->prepare(
                "SELECT id_client FROM client WHERE id_client = :id"
            );
            $stmt->execute(['id' => $id_client]);

            if (!$stmt->fetch()) {
                throw new \RuntimeException("Client introuvable.");
            }

            // Vérifier la capacité du véhicule et les places déjà réservées
            $sql = "
                SELECT
                    v.nombre_place,
                    COALESCE(SUM(r.nombre_places), 0) AS places_reservees
                FROM depart d
                JOIN vehicule v ON d.id_vehicule = v.id_vehicule
                LEFT JOIN reservation r ON d.id_depart = r.id_depart
                WHERE d.id_depart = :id_depart
                GROUP BY d.id_depart, v.nombre_place
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id_depart' => $id_depart]);
            $depart = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$depart) {
                throw new \RuntimeException("Départ introuvable.");
            }

            $places_restantes = (int) $depart['nombre_place'] - (int) $depart['places_reservees'];

            if ($places_restantes <= 0) {
                throw new \RuntimeException("Ce départ est complet.");
            }

            if ($nombre_places > $places_restantes) {
                throw new \RuntimeException("Il ne reste que $places_restantes place(s).");
            }

            // Insérer la réservation
            $insertSql = "
                INSERT INTO reservation
                    (id_client, id_depart, nombre_places, date_reservation)
                VALUES
                    (:id_client, :id_depart, :nombre_places, :date_reservation)
            ";

            $stmt = $this->db->prepare($insertSql);
            $stmt->execute([
                'id_client' => $id_client,
                'id_depart' => $id_depart,
                'nombre_places' => $nombre_places,
                'date_reservation' => $date_reservation,
            ]);

            $id_reservation = (int) $this->db->lastInsertId();
            $this->db->commit();

            return $id_reservation;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function supprimer(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM reservation WHERE id_reservation = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function modifierReservation(
        int $id_reservation,
        int $id_client,
        int $id_depart,
        int $nombre_places,
        string $date_reservation
    ): bool {

        if ($id_reservation <= 0 || $id_client <= 0 || $id_depart <= 0 || $nombre_places <= 0) {
            throw new \InvalidArgumentException("Données invalides.");
        }

        try {
            $this->db->beginTransaction();

            // Vérifier que la réservation existe
            $stmt = $this->db->prepare(
                "SELECT id_reservation FROM reservation WHERE id_reservation = :id"
            );
            $stmt->execute(['id' => $id_reservation]);

            if (!$stmt->fetch()) {
                throw new \RuntimeException("Réservation introuvable.");
            }

            // Vérifier que le client existe
            $stmt = $this->db->prepare(
                "SELECT id_client FROM client WHERE id_client = :id"
            );
            $stmt->execute(['id' => $id_client]);

            if (!$stmt->fetch()) {
                throw new \RuntimeException("Client introuvable.");
            }

            // Vérifier les places disponibles en excluant la réservation actuelle
            $sql = "
            SELECT
                v.nombre_place,
                COALESCE(SUM(r.nombre_places), 0) AS places_reservees
            FROM depart d
            JOIN vehicule v ON d.id_vehicule = v.id_vehicule
            LEFT JOIN reservation r
                ON d.id_depart = r.id_depart
                AND r.id_reservation != :id_reservation
            WHERE d.id_depart = :id_depart
            GROUP BY d.id_depart, v.nombre_place
        ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_reservation' => $id_reservation,
                'id_depart' => $id_depart
            ]);

            $depart = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$depart) {
                throw new \RuntimeException("Départ introuvable.");
            }

            $places_restantes =
                (int) $depart['nombre_place'] -
                (int) $depart['places_reservees'];

            if ($nombre_places > $places_restantes) {
                throw new \RuntimeException(
                    "Il ne reste que $places_restantes place(s)."
                );
            }

            // Modifier la réservation
            $sql = "
            UPDATE reservation
            SET
                id_client = :id_client,
                id_depart = :id_depart,
                nombre_places = :nombre_places,
                date_reservation = :date_reservation
            WHERE id_reservation = :id_reservation
        ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_client' => $id_client,
                'id_depart' => $id_depart,
                'nombre_places' => $nombre_places,
                'date_reservation' => $date_reservation,
                'id_reservation' => $id_reservation
            ]);

            $this->db->commit();

            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function valider(array $data)
    {
        $erreurs = [];
        /*
            id_reservation INTEGER PRIMARY KEY AUTOINCREMENT,
            id_client INTEGER NOT NULL,
            id_depart INTEGER NOT NULL,
            nombre_places INTEGER NOT NULL CHECK (nombre_places > 0),
        */

        if (!isset($data['id_client']) || (int) ($data['id_client']) < 0)
            $erreurs['id_client'] = "L'ID du client est obligatoire et doit etre positif";
        if (!isset($data['id_depart']) || (int) ($data['id_depart']) < 0)
            $erreurs['id_depart'] = "ID du depart est obligatoire et doit etre positif";
        if (!isset($data['nombre_places']) || (int) ($data['nombre_places']) < 0)
            $erreurs['nombre_places'] = "Le nombre de places doit etre un entier positif";

        return $erreurs;
    }

    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $db = Database::getConnection();

        $sql = "SELECT * FROM reservation WHERE 1=1";
        $params = [];

        if ($statut !== null) {
            $sql .= " AND statut = :statut";
            $params['statut'] = $statut;
        }

        if ($limite !== null) {
            $sql .= " LIMIT :limite OFFSET :decalage";

            $params['limite'] = $limite;
            $params['decalage'] = $decalage;
        }

        $stmt = $db->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $db = Database::getConnection();

        $sql = "SELECT COUNT(*) FROM reservation";
        $params = [];

        if ($statut !== null) {
            $sql .= " WHERE statut = :statut";
            $params['statut'] = $statut;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }
}
