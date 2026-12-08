<?php
    namespace App\Controller;
    use App\Models\ItineraireModel;
    use Flight;

    class ItineraireController{
        private ItineraireModel $itineraireModel;

        public function __construct(){
            $this->itineraireModel = new ItineraireModel();
        }
        public function listeItineraire(){
            $itineraire = $this->itineraireModel->findAll(); 
            Flight::render('depart.php', ['itineraire' => $itineraire]);
        } 
    }
?>