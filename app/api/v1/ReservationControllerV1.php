<?php

namespace App\api\v1;

use App\Model\ReservationModel;
use Flight;

class ReservationControllerV1
{
    public static function lister(): void
    {
        $model = new ReservationModel(Flight::db());
        $liste = $model->findAll();
        Flight::json($liste);
    }


    public static function lire(int $id): void
    {
        $model = new ReservationModel(Flight::db());
        $reservation = $model->findById($id);
        if ($reservation){
            Flight::json($reservation, 200);
        } else {
            Flight::json([], 404);
        }
    }

}