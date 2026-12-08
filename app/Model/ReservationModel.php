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
        );)

        $stmt->execute(['id' => $idDepart]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}