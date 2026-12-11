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
            "SELECT 
                u.id as id,  
                u.pseudo as pseudo, 
                u.mdp_hash as mdp_hash,
                u.id_role as id_role,
                r.libelle as role
            FROM utilisateur u
            JOIN role r ON r.id = u.id_role
            WHERE u.pseudo = :pseudo"
        );

        $stmt->execute(['pseudo' => $pseudo]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$utilisateur || !password_verify($mdp, $utilisateur['mdp_hash'])) {
            return false;
        } else return $utilisateur;
    }
}
