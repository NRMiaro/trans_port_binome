<?php

namespace App\Models;

use PDO;

class HistoriquePrixItineraireModel
{
    public function __construct(
        private PDO $db
    ) {}

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM historique_prix_itineraire");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM historique_prix_itineraire WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findAllByItineraire(int $idItineraire): array{
        $stmt = $this->db->prepare(
            "SELECT * FROM historique_prix_itineraire WHERE id_itineraire = :id"
        );

        $stmt->execute(['id' => $idItineraire]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findLatestByItineraire(int $idItineraire){
        $stmt = $this->db->prepare(
            "SELECT * FROM historique_prix_itineraire 
            WHERE id_itineraire = :id 
            ORDER BY date_application DESC
            LIMIT 1"
        );

        $stmt->execute(['id' => $idItineraire]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}