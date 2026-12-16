<?php

namespace App\Model;

use PDO;

class Database
{
    public static function getConnection(): PDO
    {
        $chemin = dirname(__DIR__, 2) . '/database/taxi_brousse.db';

        $db = new PDO("sqlite:" . $chemin);

        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $db;
    }
}

?>