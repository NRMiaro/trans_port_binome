<?php

namespace App\Model;

use PDO;

class DepartModel
{
    public function __construct(
        private PDO $db
    ) {
    }

    public function findAll(): array
    {
        $sql = "SELECT
                    d.id_depart,
                    d.id_itineraire,
                    d.id_vehicule,
                    d.id_categorie,
                    d.date_depart,
                    ld.libelle AS lieu_depart,
                    la.libelle AS lieu_arrivee,
                    (ld.libelle || ' → ' || la.libelle) AS libelle_itineraire,
                    v.libelle AS vehicule,
                    v.nombre_place AS capacite,
                    COALESCE(res.places_reservees, 0) AS places_reservees,
                    (v.nombre_place - COALESCE(res.places_reservees, 0)) AS places_restantes,
                    c.libelle AS categorie
                FROM depart d
                JOIN itineraire i
                    ON d.id_itineraire = i.id_itineraire
                JOIN lieu ld
                    ON i.id_lieu_depart = ld.id_lieu
                JOIN lieu la
                    ON i.id_lieu_arrivee = la.id_lieu
                JOIN vehicule v
                    ON d.id_vehicule = v.id_vehicule
                JOIN categorie c
                    ON d.id_categorie = c.id_categorie
                LEFT JOIN (
                    SELECT id_depart, SUM(nombre_places) AS places_reservees
                    FROM reservation
                    GROUP BY id_depart
                ) res
                    ON d.id_depart = res.id_depart
                ORDER BY d.date_depart ASC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM v_detail_depart WHERE id_depart = :id"
        );

        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findAllByItineraire(int $idItineraire): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM v_depart WHERE id_itineraire = :id"
        );

        $stmt->execute(['id' => $idItineraire]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllDisponiblesByItineraire(int $idItineraire)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM depart WHERE v_depart = :id
            WHERE date_depart >= :date"
        );
        $stmt->execute([
            'id' => $idItineraire,
            'date' => date('Y-m-d')
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findForEdit(int $id): array|false
    {
        $sql = "SELECT * FROM depart WHERE id_depart = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function addDepart(
        int $id_vehicule,
        int $id_itineraire,
        int $id_categorie,
        string $date_depart
    ) {
        $sql = "INSERT INTO depart(id_vehicule, id_itineraire,id_categorie, date_depart) 
        VALUES (:vehicule,
                :itineraire,
                :categorie,
                :date_depart)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(
            [
                'vehicule' => $id_vehicule,
                'itineraire' => $id_itineraire,
                'categorie' => $id_categorie,
                'date_depart' => $date_depart,
            ]
        );

    }
    public function updateDepart(
        int $id,
        int $id_vehicule,
        int $id_itineraire,
        int $id_categorie,
        string $date_depart
    ): bool {

        $sql = "UPDATE depart SET
                id_vehicule = :vehicule,
                id_itineraire = :itineraire,
                id_categorie = :categorie,
                date_depart = :date_depart
            WHERE id_depart = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'vehicule' => $id_vehicule,
            'itineraire' => $id_itineraire,
            'categorie' => $id_categorie,
            'date_depart' => $date_depart,
            'id' => $id
        ]);
    }

    public function getPrixDepart(int $id_depart)
    {
        $stmt = $this->db->prepare(
            "SELECT
                d.id_depart,
                i.id_itineraire,
                c.libelle AS categorie,
                p.prix_unitaire
            FROM depart d
            JOIN historique_prix_itineraire p
                ON d.id_itineraire = p.id_itineraire
                AND d.id_categorie = p.id_categorie
            JOIN categorie c
                ON d.id_categorie = c.id_categorie
            JOIN itineraire i
                ON d.id_itineraire = i.id_itineraire
            WHERE d.id_depart = :id_depart
            AND p.date_application <= d.date_depart
            ORDER BY p.date_application DESC
            LIMIT 1;"
        );

        $stmt->execute(['id_depart' => $id_depart]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}