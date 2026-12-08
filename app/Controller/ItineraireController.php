<?php
<<<<<<< HEAD
    namespace App\Controller;
    use App\Model\ItineraireModel;
    use Flight;

    class ItineraireController{
        public function listeItineraire(){
            $itineraire = new ItineraireModel(Flight::db());

            $itineraire = $itineraire->findAll(); 
            Flight::render('depart.php', ['itineraire' => $itineraire]);
        } 
    }
?>
=======

declare(strict_types=1);

namespace App\Controller;

use App\Model\Post;
use App\Model\ItineraireModel;
use flight\database\SimplePdo;
use flight\Engine;

/**
 * Example CRUD-ish controller using ActiveRecord + SimplePdo.
 * Run `php runway migrate` first so the posts table exists.
 */
class ItineraireController
{
    /** @var Engine<object> */
    private $app;

    /** @var SimplePdo */
    private $db;

    /**
     * @param Engine<object> $app
     */

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function index(): void
    {
        $model = new ItineraireModel();
        $this->app->render('home_iti', [
            'itineraires' => $model->findAll(),
        ]);
    }
}
>>>>>>> origin/feature-models
