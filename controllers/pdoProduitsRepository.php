<?php


class PdoProduitsRepository
{
    public function __construct(public PDO $pdo)
    {
    }
    public function findAllProduits()
    {
        return $this->pdo->query("SELECT * FROM produits")->fetchAll();
    }

    public function deleteProduit(){
        
    }

}