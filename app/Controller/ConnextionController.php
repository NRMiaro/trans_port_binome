<?php
    namespace App\Controller;

    use Flight;

    class ConnextionController{
        public function index(){
            Flight::render('connexion/connexion.php');
        }
    }
?>