<?php

namespace App\api\v1;

use App\Model\ReservationModel;
use App\api\Reponse;
use Flight;

class ReservationControllerV1
{
    public static function lister(): void
    {
        $model = new ReservationModel(Flight::db());
        $liste = $model->findAll();
        Flight::json($liste);
    }


    public static function lire($id): void
    {
        $model = new ReservationModel(Flight::db());
        $reservation = $model->findById($id);
        if ($reservation){
            Flight::json($reservation, 200);
        } else {
            // Flight::json([], 404);
            Reponse::erreur('Reservation inexistant',404);
        }
    }

}