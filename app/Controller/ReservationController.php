<?php
namespace App\Controller;
use App\Model\ItineraireModel;
use Flight;

class ReservationController{
    public function index(){
        $itineraire =  new ItineraireModel(Flight::db());
        $liste = $itineraire->findAll();

        Flight::render('reservation/index.php', ['liste' => $liste]);
    }
}
?>
