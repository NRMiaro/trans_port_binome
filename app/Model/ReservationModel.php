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
    public function addReservation(){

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
}