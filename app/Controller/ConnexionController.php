<?php
namespace App\Controller;

use Flight;

class ConnexionController
{
    public function index()
    {
        Flight::render('connexion/connexion.php');
    }

    public function login(){
        
    }

    public function deconnexion()
    {
        Flight::session()->destroy();
        Flight::redirect('/');
    }
}
?>