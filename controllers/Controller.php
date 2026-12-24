<?php


require __DIR__ . "/../config/db.php";
require __DIR__ . "/pdoProduitsRepository.php";
require __DIR__ . "/pdoCategoriesRepository.php";
require __DIR__ . "/pdoTagsRepository.php";

class Controller
{

    public $pdoProduits;
    public $pdoCategories;

    public $pdoTags;

    public function __construct()
    {
        $this->pdoProduits = new PdoProduitsRepository(ConnectDb::connectToDataBase());
        $this->pdoCategories = new PdoCategoriesRepository(ConnectDb::connectToDataBase());
        $this->pdoTags = new PdoTagsRepository(ConnectDb::connectToDataBase());
    }

    public function index()
    {
        $products = $this->pdoProduits->findAllProduits();
        return Application::$app->router->renderView("admin/index", $products, "admin");
    }

    public function deleteProduit()
    {
        $idProduit = (int) $_POST['id-produit'];
        $result = $this->pdoProduits->deleteProduit($idProduit);
    }

    public function categories()
    {
        $categoris = $this->pdoCategories->findAllCategories();
        return
            Application::$app->router->renderView("admin/categories", $categoris, "admin");
    }

    public function tags()
    {
        $tags = $this->pdoTags->findAllTags();
        return Application::$app->router->renderView("admin/tags", $tags, "admin");
    }

}
