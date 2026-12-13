<?php
namespace App\Controller;

use App\Model\DepartModel;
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
    public function ajoutDepart()
    {

    }
}
?>