<?php 

use App\api\v1\ReservationControllerV1;

Flight::group('/api/v1', function(){
    Flight::route('GET /reservation', [ReservationControllerV1::class, 'lister']);
    Flight::route('GET /reservation/@id', [ReservationControllerV1::class, 'lire']);
});