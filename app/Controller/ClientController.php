<?php
    namespace App\Controller;

    use App\Model\ClientModel;
    use Flight;

    class ClientController{
        public function index(){
            Flight::render('client/ajout-client.php');
        }

        public function ajoutClient(){

            $nom = trim(Flight::request()->data->nom ?? '');
            $telephone = trim(Flight::request()->data->telephone ?? '');
            $erreur =[];
            if (empty($nom)) { $erreur['nom'] = "le nom est obligatoire";}
            if (empty($telephone)) { $erreur['telephone'] = "le telephone est obligatoire";}

            if (!empty($erreur)) {
                Flight::render('formClient', ['erreur'=>$erreur,
                'nom'=> $nom,
                'telephone'=> $telephone]);
            return;
            }
            $clientModel = new ClientModel(Flight::db());
            $clientModel->ajoutClient($nom,$telephone);
            echo 'Client ajouter';
        }
    }
?>