<?php

namespace App\api\v1;

use App\Model\ReservationModel;
use App\api\v1\CommandePresenterV1;
use App\api\Reponse;
use Flight;

class ReservationControllerV1
{
    public static function lister(): void
    {
        $model = new ReservationModel(Flight::db());
        $liste = $model->findAll();
        $resultat = array_map(
        [CommandePresenterV1::class, 'presenter'],
        $liste
    );

    Flight::json($resultat);

    }


    public static function lire($id): void
    {
        $model = new ReservationModel(Flight::db());
        $reservation = $model->findById($id);
        if ($reservation) {
            // Flight::json($reservation, 200);
            Reponse::ok($reservation);
        } else {
            // Flight::json([], 404);
            Reponse::erreur('Reservation inexistant', 404);
        }
    }

    public static function creer()
    {
        $data = json_decode(Flight::request()->getBody(), true);
        $model = new ReservationModel(Flight::db());

        /* === VERIFICATION DES DONNEES ALOHAN'NY ETAPE 5 === */
        
        // if (!is_array($data)) {
        //     Reponse::erreur('Corps JSON invalide', 400);
        // }

        // $champs = ['id_client', 'id_depart', 'nombre_places'];
        // foreach ($champs as $champ) {
        //     if (!isset($data[$champ])) {
        //         Reponse::erreur("Le champ $champ est obligatoire", 400);
        //     }
        // }

        // $idClient = $data['id_client'];
        // $idDepart = $data['id_depart'];
        // $nombrePlaces = $data['nombre_places'];

        // if (
        //     !$idClient || !$idDepart ||
        //     !$nombrePlaces || $nombrePlaces < 1
        // ) {
        //     Reponse::erreur('Les donnees envoyees sont invalides', 400);
        // }

        /* === VERIFICATION DES DONNEES APRES ETAPE 5 === */
        $erreurs = $model->valider($data);
        if (!empty($erreurs)){
            foreach ($erreurs as $cle => $valeur){
                Reponse::erreur("$cle: $valeur", 400);
                return;
            }
        }

        $idClient = $data['id_client'];
        $idDepart = $data['id_depart'];
        $nombrePlaces = $data['nombre_places'];

        $dateReservation = $data['date_reservation'] ?? date('Y-m-d H:i:s');
        $idReservation = $model->ajouterReservation(
            $idClient,
            $idDepart,
            $nombrePlaces,
            $dateReservation
        );

        return Reponse::ok([...$data, "id_reservation" => $idReservation], 201);
    }

    public static function modifier($id)
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            return Reponse::erreur('Corps JSON invalide', 400);
        }
        $champs = ['id_client', 'id_depart', 'nombre_places'];
        foreach ($champs as $champ) {
            if (!isset($data[$champ])) {
                return Reponse::erreur("Le champ $champ est obligatoire", 400);
            }
        }
        $id = $id;
        $idClient = $data['id_client'];
        $idDepart = $data['id_depart'];
        $nombrePlaces = $data['nombre_places'];

        if (!$id || !$idClient || !$idDepart || !$nombrePlaces || $nombrePlaces < 1) {
            return Reponse::erreur('Données invalides', 400);
        }

        $dateReservation = $data['date_reservation'] ?? date('Y-m-d H:i:s');

        $model = new ReservationModel(Flight::db());

        try {
            $model->modifierReservation(
                $id,
                $idClient,
                $idDepart,
                $nombrePlaces,
                $dateReservation
            );

            return Reponse::ok([
                'id_reservation' => $id,
                'message' => 'Réservation modifiée avec succès'
            ]);
        } catch (\RuntimeException $e) {
            return Reponse::erreur($e->getMessage(), 400);
        }
    }
    public static function supprimer($id)
    {
        if (!$id || $id <= 0) {
            return Reponse::erreur('Identifiant invalide', 400);
        }

        $model = new ReservationModel(Flight::db());
        $supprime = $model->supprimer($id);
        if (!$supprime) {
            return Reponse::erreur('Réservation introuvable', 404);
        }

        return Reponse::ok([
            'message' => 'Réservation supprimée avec succès'
        ]);
    }
}
