<?php

namespace App\Models;

use PDO;

class ItineraireModel
{
    public function __construct(
        private PDO $db
    ) {}

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM itineraire");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM itineraire WHERE id_itineraire = :id"
        );

        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByLieux(string $lieuDepart, string $lieuArrivee): array
    {
        $sql = "SELECT * FROM v_lieux_itineraire WHERE 1=1 ";
        $params = [];

        if (!empty($lieuDepart)) {
            $sql .= "AND lieu_depart LIKE :depart";
            $params['depart'] = "%$lieuDepart%";
        }

        if (!empty($lieuArrivee)) {
            $sql .= "AND lieu_arrivee LIKE :arrivee";
            $params['arrivee'] = "%$lieuArrivee%";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
