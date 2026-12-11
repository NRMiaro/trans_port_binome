<?php
namespace App\Model;

use PDO;

class ClientModel
{
    public function __construct(private PDO $db)
    {
    }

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
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    public function recherche(string $recherche) : array
    {
        $stmt = $this->db->prepare("SELECT * FROM  client WHERE telephone LIKE :valeur OR nom LIKE :valeur");
        $stmt->execute(['valeur' => '%' . $recherche . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>