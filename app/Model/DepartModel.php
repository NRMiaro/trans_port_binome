<?php

namespace App\Models;

use PDO;

class DepartModel
{
    public function __construct(
        private PDO $db
    ) {}

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM depart");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM depart WHERE id_depart = :id"
        );

        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findAllByItineraire(int $idItineraire){
        $stmt = $this->db->prepare(
            "SELECT * FROM depart WHERE id_itineraire = :id"
        );

        $stmt->execute(['id' => $idItineraire]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllDisponiblesByItineraire(int $idItineraire){
        $stmt = $this->db->prepare(
            "SELECT * FROM depart WHERE id_itineraire = :id
            WHERE date_depart >= :date"
        );
        $stmt->execute([
            'id' => $idItineraire,
            'date' => date('Y-m-d')
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}