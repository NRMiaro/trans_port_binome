<?php
class CommandePresenterV2
{
    public static function presenter(array $c): array
    {
        return [
            'id' => (int) $c['id'],
            'client' => $c['client'],
            'prix_unitaire' => ['valeur' => (int) $c['montant'], 'devise' => 'MGA'],
            'statut' => $c['statut'],
            'date_reservation' => $c['date_reservation'],
        ];
    }
}
?>