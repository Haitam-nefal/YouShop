<?php


class PdoProduitsRepository
{
    public function __construct(public PDO $pdo)
    {
    }
    public function findAllProduits()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM produits WHERE deleted_at IS :deleted_at");
        $stmt->bindValue(":deleted_at", NULL, PDO::PARAM_NULL);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result ;
    }

    public function deleteProduit(int $id)
    {
        $stmt = $this->pdo->prepare("SELECT id, nom FROM produits WHERE id = :id_produit");
        $stmt->bindValue(":id_produit", $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($result)) {
            header("Location: /admin");
            exit;
        }

        $stmt = $this->pdo->prepare("UPDATE produits SET deleted_at=:deleted_at WHERE id = :id_produit");
        $stmt->bindValue(":deleted_at", date("Y-m-d"), PDO::PARAM_STR);
        $stmt->bindValue(":id_produit", $id, PDO::PARAM_INT);
        $stmt->execute();
        header("Location: /admin");
    }

}