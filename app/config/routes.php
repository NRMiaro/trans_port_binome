<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\ClientController;
use App\Controller\ConnexionController;
use App\Controller\HomeController;
use App\Controller\ItineraireController;
use App\Controller\ReservationController;
use App\Controller\PostController;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;


// Routes publiques 
$router->group('', function (Router $router) use ($config) {
    $router->get('/', [ConnexionController::class, 'index']);
    $router->post('/login', [ConnexionController::class, 'login']);
    $router->get('/accueil', [ItineraireController::class, 'listeItineraire']);
}, [SecurityHeadersMiddleware::class]);


// Routes mila authentification
$router->group('', function (Router $router) use ($config) {
    $router->get('/logout', [ConnexionController::class, 'deconnexion']);

    $router->get('/detail/itineraire/@id', [ItineraireController::class, 'listeTrajetItineraire']);
    $router->get('/formClient', [ClientController::class, 'index']);
    $router->post('/', [ClientController::class, 'ajoutClient']);
    $router->get('/depart/@id', [ReservationController::class, 'liste_depart']);
    $router->get('/client/recherche', [ReservationController::class, 'rechercher']);

    $router->group('/reservation', function (Router $router) {
        $router->get('', [ReservationController::class, 'index']);
        $router->get('/depart/@id', [ReservationController::class, 'formulaireReservation']);
        $router->post('/ajouter', [ReservationController::class, 'ajouter']);
    });
}, [SecurityHeadersMiddleware::class, AuthMiddleware::class]);

// Routes ho an'ny admin 
$router->group('/admin', function (Router $router) use ($config, $app){
    $router->get('', function() use ($app){
        $app->render('admin/index');
    });
}, [SecurityHeadersMiddleware::class, AdminMiddleware::class]);