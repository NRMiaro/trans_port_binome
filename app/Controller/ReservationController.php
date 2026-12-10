<?php
namespace App\Controller;
use App\Model\DepartModel;
use App\Model\ItineraireModel;
use Flight;

class ReservationController
{
    public function index()
    {
        $itineraire = new ItineraireModel(Flight::db());
        $liste = $itineraire->findAll();

        Flight::render('reservation/index.php', ['liste' => $liste]);
    }

    public function liste_depart($id)
    {
        $id_itineraire = (int) $id;
        $depart = new DepartModel(Flight::db());
        $liste = $depart->findAllByItineraire($id_itineraire);
        Flight::render('reservation/liste_depart.php', ['liste' => $liste]);
    }
}
?>