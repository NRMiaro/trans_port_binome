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
        $prix = $depart->getPrixDepart($id_depart);
        Flight::render('depart/detail.php', ['liste' => $detail, 'prix' => $prix]);
    }
    public function index()
    {
        $vehicule = new VehiculeModel(Flight::db());
        $itineraire = new ItineraireModel(Flight::db());
        $categorie = new CategorieModel(Flight::db());
        $liste_vehicule = $vehicule->findAll();
        $liste_itineraire = $itineraire->findAll();
        $liste_categorie = $categorie->findAll();
        Flight::render('depart/ajout.php', [
            'itineraire' => $liste_itineraire,
            'categorie' => $liste_categorie,
            'vehicule' => $liste_vehicule
        ]);
    }

    public function ajoutDepart()
    {
        $id_itineraire = (int) Flight::request()->data->id_itineraire;
        $id_vehicule = (int) Flight::request()->data->id_vehicule;
        $id_categorie = (int) Flight::request()->data->id_categorie;
        $date_depart = (string) Flight::request()->data->date_depart;

        $date_depart = str_replace('T', ' ', $date_depart);
        $aujourd_hui = date('Y-m-d H:i');

        if ($date_depart < $aujourd_hui) {
            Flight::halt(400, "La date du départ doit être supérieure ou égale à aujourd'hui.");
        }
        $depart = new DepartModel(Flight::db());

        $depart->addDepart($id_itineraire, $id_vehicule, $id_categorie, $date_depart);
        Flight::render('depart/succes.php');

    }

    public function modification($id)
    {
        $id = (int) $id;

        $departModel = new DepartModel(Flight::db());

        $depart = $departModel->findForEdit($id);

        if (!$depart) {
            Flight::halt(404, "Depart introuvable");
        }

        $vehicule = new VehiculeModel(Flight::db());
        $itineraire = new ItineraireModel(Flight::db());
        $categorie = new CategorieModel(Flight::db());

        Flight::render('depart/modifier.php', [
            'depart' => $depart,
            'vehicule' => $vehicule->findAll(),
            'itineraire' => $itineraire->findAll(),
            'categorie' => $categorie->findAll()
        ]);
    }

    public function modifierDepart($id)
    {
        $id = (int) $id;

        $id_vehicule = (int) Flight::request()->data->id_vehicule;
        $id_itineraire = (int) Flight::request()->data->id_itineraire;
        $id_categorie = (int) Flight::request()->data->id_categorie;

        $date_depart = Flight::request()->data->date_depart;

        $date_depart = str_replace('T', ' ', $date_depart);

        if (strtotime($date_depart) === false || strtotime($date_depart) < time()) {
            Flight::halt(400, "La date du départ doit être supérieure ou égale à aujourd'hui.");
        }

        $depart = new DepartModel(Flight::db());

        $existant = $depart->findForEdit($id);

        if (!$existant) {
            Flight::halt(404, "Départ introuvable");
        }

        $resultat = $depart->updateDepart(
            $id,
            $id_vehicule,
            $id_itineraire,
            $id_categorie,
            $date_depart
        );

        if ($resultat) {
            Flight::redirect('/depart');
        } else {
            Flight::halt(500, "Erreur lors de la modification.");
        }
    }
}
?>