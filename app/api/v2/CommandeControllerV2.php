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
                'champs' => $champs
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

    /**
     * Lire une réservation
     */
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
}

?>