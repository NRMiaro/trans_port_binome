<?php
namespace App\Controller;
use App\Model\ClientModel;
use App\Model\DepartModel;
use App\Model\ReservationModel;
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

    public function formulaireReservation($id)
    {
        $id_depart = (int) $id;
        $depart = new DepartModel(Flight::db());
        $liste = $depart->findById($id_depart);

        $client = new ClientModel(Flight::db());
        $liste_client = $client->findAll();

        Flight::render('reservation/formulaire.php', [
            'depart' => $liste,
            'liste' => $liste_client
        ]);
    }
    public function ajouter()
    {
        $data = Flight::request()->data;

        $id_depart = (int) $data->id_depart;
        $id_client = (int) $data->id_client;
        $nombre_places = (int) $data->nombre_places;

        try {

            $reservation = new ReservationModel(Flight::db());

            $id_reservation = $reservation->ajouterReservation(
                $id_client,
                $id_depart,
                $nombre_places,
                date('Y-m-d H:i:s')
            );

            Flight::render('reservation/confirmation.php', [
                'id_reservation' => $id_reservation
            ]);

        } catch (\Throwable $e) {

            Flight::halt(400, $e->getMessage());

        }
    }

    public function rechercher()
    {
        $recherche = trim(Flight::request()->query->recherche ?? '');

        if ($recherche === '') {
            Flight::json([]);
            return;
        }

        $client = new ClientModel(Flight::db());

        $resultat = $client->recherche($recherche);

        Flight::json($resultat);
    }
}
?>