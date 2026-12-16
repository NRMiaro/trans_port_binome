<?php
class Database
{
    public static function getConnection(): PDO
    {
        return new PDO("sqlite:taxi_brousse.db");
    }
}
?>