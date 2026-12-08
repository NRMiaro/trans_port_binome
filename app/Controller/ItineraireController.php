<?php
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
