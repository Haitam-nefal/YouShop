<?php


class PdoTagsRepository
{
    public function __construct(public PDO $pdo)
    {
    }
    public function findAllTags()
    {
        return $this->pdo->query("SELECT * FROM tags")->fetchAll();
    }
}