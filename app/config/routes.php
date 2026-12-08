<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\ItineraireController;
<<<<<<< HEAD
use App\Controller\PostController;
=======
>>>>>>> origin/feature-models
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

$router->group('', function (Router $router) use ($config) {
<<<<<<< HEAD
    $router->get('/', [ItineraireController::class, 'listeItineraire']);
=======
    $router->get('/', [ItineraireController::class, 'index']);
>>>>>>> origin/feature-models
}, [SecurityHeadersMiddleware::class]);
