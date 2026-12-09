<?php
    namespace App\Controller;
    use App\Model\DepartModel;
    use App\Model\ItineraireModel;
    use Flight;

    class ItineraireController{
        public function listeItineraire(){
            $itineraire = new ItineraireModel(Flight::db());

            $iti = $itineraire->findAll(); 
            Flight::render('itineraire/Itineaire.php', ['itineraire' => $iti]);
        } 

        public function listeTrajetItineraire($id){
            $id_itineraire = (int) $id ; 
            $depart = new DepartModel(Flight::db());
            $trajet = $depart->findAllByItineraire($id_itineraire);
            Flight::render('trajet/trajet.php',['trajet' => $trajet]);
        }
    }
?>
