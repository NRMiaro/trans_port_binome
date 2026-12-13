<?php
namespace App\Controller;

use App\Model\CategorieModel;
use App\Model\DepartModel;
use App\Model\ItineraireModel;
use App\Model\VehiculeModel;
use Flight;

class DepartController
{
    public function listeDepart()
    {
        $depart = new DepartModel(Flight::db());
        $liste = $depart->findAll();
        Flight::render('depart/liste.php', ['liste' => $liste]);
    }

    public function detailDepart($id)
    {
        $id_depart = (int) $id;
        $depart = new DepartModel(Flight::db());
        $detail = $depart->findById($id_depart);
        Flight::render('depart/detail.php', ['liste' => $detail]);
    }
    public function index()
    {
        $vehicule = new VehiculeModel(Flight::db());
        $itineraire = new ItineraireModel(Flight::db());
        $categorie = new CategorieModel(Flight::db());
        $liste_vehicule = $vehicule->findAll();
        $liste_itineraire = $itineraire->findAll();
        $liste_categorie = $categorie->findAll();
        Flight::render('depart/ajout.php',[
            'itineraire'=>$liste_itineraire,
            'categorie'=>$liste_categorie,
            'vehicule'=>$liste_vehicule
        ]);
    }

    public function ajoutDepart(){
        
    }
}
?>