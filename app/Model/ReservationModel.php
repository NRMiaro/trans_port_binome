<?php

namespace App\Model;

use PDO;
use App\Model\Database;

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

        if (!isset($data['id_client']) || (int) $data['id_client'] <= 0) {
            $erreurs['id_client'] = "L'ID du client doit être positif.";
        }

        if (!isset($data['id_depart']) || (int) $data['id_depart'] <= 0) {
            $erreurs['id_depart'] = "L'ID du départ doit être positif.";
        }

        if (!isset($data['nombre_places']) || (int) $data['nombre_places'] <= 0) {
            $erreurs['nombre_places'] = "Le nombre de places doit être supérieur à zéro.";
        }

        return $erreurs;
    }

    public function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $sql = "
        SELECT
            r.id_reservation AS id,
            c.nom AS client,
            r.nombre_places,

            (
                SELECT h.prix_unitaire
                FROM historique_prix_itineraire h
                WHERE h.id_itineraire = d.id_itineraire
                  AND h.id_categorie = d.id_categorie
                  AND h.date_application <= d.date_depart
                ORDER BY h.date_application DESC
                LIMIT 1
            ) * r.nombre_places AS montant,

            s.libelle AS statut,
            r.date_reservation AS date_cmd

        FROM reservation r

        JOIN client c ON c.id_client = r.id_client
        JOIN depart d ON d.id_depart = r.id_depart
        JOIN statut s ON s.id_statut = r.id_statut

        WHERE 1 = 1
    ";

        $params = [];

        if ($statut !== null) {
            $sql .= " AND s.libelle = :statut";
            $params['statut'] = $statut;
        }

        $sql .= " ORDER BY r.id_reservation DESC";

        if ($limite !== null) {
            $sql .= " LIMIT :limite OFFSET :decalage";
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        if ($limite !== null) {
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function compter(?string $statut = null): int
{
    $sql = "
        SELECT COUNT(*)
        FROM reservation r
        JOIN statut s ON s.id_statut = r.id_statut
    ";

    $params = [];

    if ($statut !== null) {
        $sql .= " WHERE LOWER(s.libelle) = LOWER(:statut)";
        $params['statut'] = $statut;
    }

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return (int) $stmt->fetchColumn();
}
}
