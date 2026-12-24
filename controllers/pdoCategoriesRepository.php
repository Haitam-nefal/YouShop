<?php


class PdoCategoriesRepository
{
    public function __construct(public PDO $pdo)
    {
    }
    public function findAllCategories()
    {
        return $this->pdo->query("SELECT * FROM categories")->fetchAll();
    }
    
}