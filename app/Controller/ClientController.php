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

    public function ajoutForm(){
        Flight::render('client/ajout-client');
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

    public function detailler($id)
    {
        $client = $this->clientModel->findById($id);
        $this->app->render('client/detail', ['client' => $client]);
    }

    public function updateForm($id)
    {
        $client = $this->clientModel->findById($id);
        $this->app->render('client/update', ['client' => $client]);
    }

    public function update($id)
    {
        $data = $this->app->request()->data;
        $success = $this->clientModel->update($id, $data['nom'], $data['telephone'], $data['email']);

        $this->app->render('client/update', [
            'client' => $this->clientModel->findById($id),
            'success' => $success
        ]);
    }

    public function delete($id): void
    {
        $client = $this->clientModel->findById($id);

        if (!$client) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->clientModel->delete($id);
        $this->app->redirect('/gestion/clients');
    }
}
