<?php
class CommandePresenterV2
{
    public static function presenter(array $c): array
    {
        return [
            'id' => (int) $c['id_reservation'],
            'client' => $c['id_client'],
            'prix_unitaire' => ['valeur' => (int) $c['prix_unitaire'], 'devise' => 'MGA'],
            'date_reservation' => $c['date_reservation'],
        ];
    }
}
?>