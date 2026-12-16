<?php 

use App\api\v1\ReservationControllerV1;
use App\api\v2\CommandeControllerV2;

Flight::group('/api/v1', function(){
    Flight::route('GET /commandes', [ReservationControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id', [ReservationControllerV1::class, 'lire']);
    Flight::route('POST /commandes', [ReservationControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id', [ReservationControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [ReservationControllerV1::class, 'supprimer']);
});


Flight::group('/api/v2', function () {
    Flight::route('GET /commandes', [CommandeControllerV2::class,'lister']);
    Flight::route('GET /commandes/@id', [CommandeControllerV2::class, 'lire']);
});