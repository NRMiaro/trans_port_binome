<?php

namespace App\api\v2;

use App\Model\ReservationModel;
use Flight;

class CommandeControllerV2
{
    private static function erreur(
        string $code,
        string $message,
        array $champs = [],
        int $status = 400
    ): void {
        Flight::json([
            'erreur' => [
                'code' => $code,
                'message' => $message,
                'champs' => (object) $champs
            ]
        ], $status);
    }
    public static function lister(): void
    {
        $model = new ReservationModel(Flight::db());

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limite = max(1, min(100, (int) ($_GET['limite'] ?? 10)));
        $statut = $_GET['statut'] ?? null;

        $decalage = ($page - 1) * $limite;

        $liste = $model->lister(
            $statut,
            $limite,
            $decalage
        );

        $resultat = array_map(
            [CommandePresenterV2::class, 'presenter'],
            $liste
        );

        $total = $model->compter($statut);

        Flight::json([
            'data' => $resultat,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total
            ]
        ]);
    }
    public static function lire($id): void
    {
        $model = new ReservationModel(Flight::db());

        $reservation = $model->findById($id);

        if (!$reservation) {
            self::erreur(
                'NOT_FOUND',
                'Réservation introuvable',
                [],
                404
            );
            return;
        }

        Flight::json([
            'data' => CommandePresenterV2::presenter($reservation)
        ]);
    }

    public static function creer(): void
    {
        $model = new ReservationModel(Flight::db());

        // Récupérer les données JSON
        $data = json_decode(file_get_contents('php://input'), true);

        if (!is_array($data)) {
            self::erreur(
                'INVALID_JSON',
                'Le contenu JSON est invalide.',
                [],
                400
            );
            return;
        }

        // Valider les données
        $erreurs = $model->valider($data);

        if (!empty($erreurs)) {
            self::erreur(
                'VALIDATION',
                'Les données envoyées sont invalides.',
                $erreurs,
                422
            );
            return;
        }

        try {
            $id = $model->ajouterReservation(
                (int) $data['id_client'],
                (int) $data['id_depart'],
                (int) $data['nombre_places'],
                $data['date_reservation']
            );

            Flight::json([
                'data' => [
                    'id' => $id,
                    'message' => 'Réservation créée avec succès.'
                ]
            ], 201);

        } catch (\Throwable $e) {
            self::erreur(
                'CREATION_FAILED',
                $e->getMessage(),
                [],
                400
            );
        }
    }
}

?>