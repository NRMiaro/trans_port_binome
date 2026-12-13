<?php

namespace App\Controller;

use App\Model\UtilisateurModel;
use Flight;
use flight\Engine;

class ConnexionController
{
    private UtilisateurModel $utilisateurModel;

    public function __construct(private Engine $app)
    {
        $this->app = $app;
        $this->utilisateurModel = new UtilisateurModel(Flight::db());
    }

    public function index()
    {
        if (isset($_SESSION['utilisateur']))
            $this->app->redirect('/accueil');
        else 
            $this->app->render('connexion/connexion.php');
    }

    public function login()
    {
        $data = $this->app->request()->data;

        $pseudo = $data['pseudo'] ?? null;
        $mdp = $data['mdp'] ?? null;

        $utilisateur = $this->utilisateurModel
            ->findByPseudoAndMdp($pseudo, $mdp);

        if (!$utilisateur) {
            $this->app->redirect('/');
            return;
        }
        
        $_SESSION['utilisateur'] = [
            'id' => $utilisateur['id'],
            'pseudo' => $utilisateur['pseudo'],
            'id_role' => $utilisateur['id_role'],
            'role' => $utilisateur['role']
        ];

        $this->app->redirect('/accueil');
    }

    public function deconnexion()
    {
        session_destroy();
        Flight::redirect('/');
    }
}
