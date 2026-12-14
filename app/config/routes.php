<?php

use flight\net\Router;

use App\Controller\ClientController;
use App\Controller\ConnexionController;
use App\Controller\ItineraireController;
use App\Controller\DepartController;
use App\Controller\ReservationController;

use App\Middleware\SecurityHeadersMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

// use App\Middleware\AdminMiddleware;
// use App\Middleware\GestionnaireMiddleware;

/**
 * Application routes.
 *
 * @var Router $router
 * @var flight\Engine $app
 */

// ==================================================
// MIDDLEWARE GLOBAL
// ==================================================

$router->group('', function (Router $router) use ($app) {

    // ==============================================
    // ROUTES PUBLIQUES
    // ==============================================

    $router->get('/', [ConnexionController::class, 'index']);
    $router->post('/login', [ConnexionController::class, 'login']);
    $router->get('/accueil', [ItineraireController::class, 'listeItineraire']);

    //POUR LE DEPART
    $router->get('/depart', [DepartController::class, 'listeDepart']);
    $router->get('/depart/ajout', [DepartController::class, 'index']);
    $router->get('/depart/modification/@id', [DepartController::class, 'modification']);
    $router->post('/ajout/depart', [DepartController::class, 'ajoutDepart']);
    $router->post('/depart/modifier/@id', [DepartController::class, 'modifierDepart']);
    $router->get('/depart/detail/@id', [DepartController::class, 'detailDepart']);


    // ==============================================
    // ROUTES AUTHENTIFIÉES
    // ==============================================
    $router->group('', function (Router $router) use ($app) {
        $router->get('/logout', [ConnexionController::class, 'deconnexion']);
        $router->get('/detail/itineraire/@id', [ItineraireController::class, 'listeTrajetItineraire']);
        $router->post('/clients', [ClientController::class, 'ajoutClient']);
        $router->get('/depart/@id', [ReservationController::class, 'liste_depart']);
        $router->get('/client/recherche', [ReservationController::class, 'rechercher']);
        
        // ==========================================
        // RÉSERVATIONS
        // ==========================================
        $router->group('/reservation', function (Router $router) {
            $router->get('', [ReservationController::class, 'index']);
            $router->get('/depart/@id', [ReservationController::class, 'formulaireReservation']);
            $router->post('/ajouter', [ReservationController::class, 'ajouter']);
            });
            
            
            // ==========================================
        // ADMINISTRATEUR
        // ==========================================
        $router->group('/admin', function (Router $router) use ($app) {
            $router->get('', function () use ($app) {
                $app->render('admin/index');
                });
        }, [new RoleMiddleware($app, ['admin'])]);
        
        // ==========================================
        // GESTIONNAIRE
        // ==========================================
        $router->group('/gestion', function (Router $router) {
            $router->group('/clients', function (Router $router) {
                $router->get('', [ClientController::class, 'index']);
                $router->get('/ajout', [ClientController::class, 'ajoutForm']);
                $router->get('/@id', [ClientController::class, 'detailler']);
                $router->get('/update/@id', [ClientController::class, 'updateForm']);
                $router->post('/update/@id', [ClientController::class, 'update']);
                $router->post('/delete/@id', [ClientController::class, 'delete']);
            });
        }, [new RoleMiddleware($app, ['gestionnaire'])]);
    }, [AuthMiddleware::class]);
}, [SecurityHeadersMiddleware::class]);