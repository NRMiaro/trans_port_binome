<?php

namespace App\Controller;

use App\Model\ClientModel;
use Flight;
use flight\Engine;

class ClientController
{
    private ClientModel $clientModel;

    public function __construct(private Engine $app)
    {
        $this->app = $app;
        $this->clientModel = new ClientModel(Flight::db());
    }

    public function index()
    {
        Flight::render('client/liste.php', [
            'clients' => $this->clientModel->findAll()
        ]);
    }

    public function ajoutClient()
    {

        $nom = trim(Flight::request()->data->nom ?? '');
        $telephone = trim(Flight::request()->data->telephone ?? '');
        $erreur = [];
        if (empty($nom)) {
            $erreur['nom'] = "le nom est obligatoire";
        }
        if (empty($telephone)) {
            $erreur['telephone'] = "le telephone est obligatoire";
        }

        if (!empty($erreur)) {
            Flight::render('formClient', [
                'erreur' => $erreur,
                'nom' => $nom,
                'telephone' => $telephone
            ]);
            return;
        }
        $clientModel = new ClientModel(Flight::db());
        $clientModel->ajoutClient($nom, $telephone);
        echo 'Client ajouter';
    }
}
