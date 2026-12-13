<?php

namespace App\Model;

use PDO;

class ClientModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM  client");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id_client)
    {
        $stmt = $this->db->prepare("SELECT * FROM  client WHERE id_client= :id");
        $stmt->execute(['id' => $id_client]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByTelephone($tel)
    {
        $stmt = $this->db->prepare("SELECT * FROM  client WHERE telephone= :telephone");
        $stmt->execute(['telephone' => $tel]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajoutClient($nom, $tel)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO client (nom, telephone) 
         VALUES (:nom, :telephone)"
        );

        return $stmt->execute([
            'nom' => $nom,
            'telephone' => $tel
        ]);
    }

    public function recherche(string $recherche): array
    {
        $sql = "
        SELECT *
        FROM client
        WHERE telephone LIKE :telephone
        OR nom LIKE :nom
    ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'telephone' => '%' . $recherche . '%',
            'nom' => '%' . $recherche . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id_client, $nom, $telephone, $email): bool {
        $sql = "
        UPDATE client
        SET
            nom = :nom,
            telephone = :telephone,
            email = :email
        WHERE id_client = :id_client
    ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id_client' => $id_client,
            'nom' => $nom,
            'telephone' => $telephone,
            'email' => $email
        ]);
    }

    public function delete($id){
        $sql = "
        DELETE FROM client
        WHERE id_client = :id
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

}
