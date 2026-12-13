<?php
namespace App\Model;
use PDO;
class CategorieModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM categorie");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findById(int $id_categorie)
    {
        $stmt = $this->db->prepare("SELECT * FROM categorie WHERE id_categorie := id");
        $stmt->execute(['id'=> $id_categorie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addCategorie(int $id,string $libelle){
        $stmt = $this->db->prepare("INSERT INTO categorie values (id_categorie := id,libelle := libelle)");
        $stmt->execute(['id'=> $id,'libelle' => $libelle]);
    }
}
?>