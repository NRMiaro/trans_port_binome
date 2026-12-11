<?php
namespace App\Controller;

use Flight;

class ConnextionController
{
    public function index()
    {
        Flight::render('connexion/connexion.php');
    }

    public function deconnexion()
    {
        $_SESSION = [];

        session_destroy();

        Flight::redirect('/');
    }
}
?>