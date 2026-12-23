<?php


require __DIR__ . "/../config/db.php";

class Controller
{

    public function index()
    {
        // echo "<pre>";
        // print_r(ConnectDb::connectToDataBase()->query("SELECT * FROM produits")->fetchAll());
        // echo "</pre>";
        // die;
        $products = ConnectDb::connectToDataBase()->query("SELECT * FROM produits")->fetchAll();
        return Application::$app->router->renderView("admin/index", $products);
    }

    public function categories()
    {
        return Application::$app->router->renderView("admin/categories");
    }

    public function tags()
    {
        return Application::$app->router->renderView("admin/tags");
    }

}
