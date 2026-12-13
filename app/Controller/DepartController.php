<?php
    namespace App\Controller;

    use App\Model\DepartModel;
    use Flight;

    class DepartController{
        public function listeDepart(){
            $depart = new DepartModel(Flight::db());
            $liste =  $depart->findAll();
            Flight::render('depart/liste.php', ['liste'=> $liste]);
        }
    }
?>