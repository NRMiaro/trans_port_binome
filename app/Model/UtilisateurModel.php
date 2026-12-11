<?php

namespace App\Model;

use PDO;

class UtilisateurModel
{

    public function __construct(
        private PDO $db
    ) {}

    public function findByPseudoAndMdp($pseudo, $mdp)
    {
        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

        $stmt = $this->db->query(
            "SELECT * FROM utilisateur u
            WHERE u.pseudo = :pseudo"
        );

        $stmt->execute(['pseudo' => $pseudo]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$utilisateur || !password_verify($mdp, $utilisateur['mdp_hash'])) {
            return false;
        } else return $utilisateur;
    }
}
