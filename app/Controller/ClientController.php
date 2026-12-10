<?php
    namespace App\Controller;

    use App\Model\ClientModel;
    use Flight;

    class ClientController{
        public function index(){
            Flight::render('client/ajout-client.php');
        }

        public function ajoutClient(){
            $nom = Flight::request()->data->nom;
            $telephone = Flight::request()->data->telephone;
            $clientModel = new ClientModel(Flight::db());
            $clientModel->ajoutClient($nom,$telephone);
            echo 'Client ajouter';
        }
    }
?>