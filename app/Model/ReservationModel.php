<?php 

namespace App\Model;

use PDO;

class ReservationModel {

    public function __construct(
        private PDO $db
    ) {}

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM reservation");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_reservation = :id"
        );

        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findAllByDepart(int $idDepart){
        $stmt = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_depart = :id"
        );

        $stmt->execute(['id' => $idDepart]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByClient(int $id_client){
        $stmt = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_client = :id"
        );
        $stmt->execute(['id' => $id_client]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function nombrePlaceRestanteParItineraire(int $id_itineraire){
        $stmt = $this->db->prepare(
            "SELECT * FROM v_place_restante_par_itineraire WHERE id_itineraire = :id"
        );
        $stmt->execute(['id' => $id_itineraire]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }   

    public function nombrePlaceRestanteParDepart(int $id_depart){
        $stmt = $this->db->prepare(
            "SELECT * FROM v_nombre_place_restante_par_depart WHERE id_depart = :id"
        );
        $stmt->execute(['id' => $id_depart]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }   


    // public function ajouterReservation(int $id_client,int $id_depart,int $nombre_places, string $date_reservation): int {
    //     // Vérifier le nombre de places
    //     if ($nombre_places <= 0) {
    //         throw new Exception("Le nombre de places doit être superieur à 0.");
    //     }

    //     $this->db->beginTransaction();

    //     try {
    //         // Verifier si le client existe
    //         $stmt = $this->db->prepare(
    //             "SELECT id_client FROM client WHERE id_client = :id"
    //         );

    //         $stmt->execute(['id' => $id_client]);

    //         if (!$stmt->fetch()) {
    //             throw new Exception("Client introuvable.");
    //         }
    //         //  Reciperer la capacité du véhicule
    //         $sql = "
    //             SELECT
    //                 v.nombre_place,
    //                 COALESCE(SUM(r.nombre_places), 0) AS places_reservees
    //             FROM depart d
    //             JOIN vehicule v ON d.id_vehicule = v.id_vehicule
    //             LEFT JOIN reservation r ON d.id_depart = r.id_depart
    //             WHERE d.id_depart = :id_depart
    //             GROUP BY d.id_depart
    //         ";

    //         $stmt = $this->db->prepare($sql);
    //         $stmt->execute(['id_depart' => $id_depart]);

    //         $depart = $stmt->fetch(PDO::FETCH_ASSOC);

    //         if (!$depart) {
    //             throw new Exception("Départ introuvable.");
    //         }

    //         // Verifier les places disponibles
    //         $places_restantes =
    //             $depart['nombre_place'] - $depart['places_reservees'];

    //         if ($nombre_places > $places_restantes) {
    //             throw new Exception("Il ne reste que $places_restantes place(s).");
    //         }

    //         //  Ajouter la reservation
    //         $sql = "
    //             INSERT INTO reservation l'identi
    //             (id_client, id_depart, nombre_places, date_reservation)
    //             VALUES
    //             (:id_client, :id_depart, :nombre_places, :date_reservation)
    //         ";

    //         $stmt = $this->db->prepare($sql);

    //         $stmt->execute([
    //             'id_client' => $id_client,
    //             'id_depart' => $id_depart,
    //             'nombre_places' => $nombre_places,
    //             'date_reservation' => $date_reservation   
    //             ]);

    //         // Recuperation de  l'identifiant
    //         $id_reservation = (int) $this->db->lastInsertId();

    //         // Valide si tout est ok
    //         $this->db->commit();

    //         return $id_reservation;

    //     } catch (Exception $e) {

    //         $this->db->rollBack();

    //         throw $e;
    //     }
    // }
    public function ajouterReservation(
    int $id_client,
    int $id_depart,
    int $nombre_places,
    string $date_reservation
): int {

    if ($nombre_places <= 0) {
        throw new \Exception("Le nombre de places doit être supérieur à 0.");
    }

    try {

        $this->db->beginTransaction();

        // Vérifier si le client existe
        $stmt = $this->db->prepare(
            "SELECT id_client FROM client WHERE id_client = :id"
        );

        $stmt->execute(['id' => $id_client]);

        if (!$stmt->fetch()) {
            throw new \Exception("Client introuvable.");
        }

        // Vérifier la capacité du véhicule
        $sql = "
            SELECT
                v.nombre_place,
                COALESCE(SUM(r.nombre_places), 0) AS places_reservees
            FROM depart d
            JOIN vehicule v ON d.id_vehicule = v.id_vehicule
            LEFT JOIN reservation r ON d.id_depart = r.id_depart
            WHERE d.id_depart = :id_depart
            GROUP BY d.id_depart
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_depart' => $id_depart]);

        $depart = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$depart) {
            throw new \Exception("Départ introuvable.");
        }

        // Calculer les places restantes
        $places_restantes =
            $depart['nombre_place'] - $depart['places_reservees'];

        if ($nombre_places > $places_restantes) {
            throw new \Exception(
                "Il ne reste que $places_restantes place(s)."
            );
        }

        // Insérer la réservation
        $sql = "
            INSERT INTO reservation
            (id_client, id_depart, nombre_places, date_reservation)
            VALUES
            (:id_client, :id_depart, :nombre_places, :date_reservation)
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_client' => $id_client,
            'id_depart' => $id_depart,
            'nombre_places' => $nombre_places,
            'date_reservation' => $date_reservation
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
}


