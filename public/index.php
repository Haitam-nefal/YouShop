<?php

require __DIR__ . "/../core/Application.php";
require __DIR__ . "/../controllers/Controller.php";

$app = new Application(dirname(__DIR__));

$app->router->get("/", "index");

$app->router->get("/products", "products");

$app->router->get("/admin", [Controller::class, "index"]);
$app->router->get("/admin/categories", [Controller::class, "categories"]);
$app->router->get("/admin/tags", [Controller::class, "tags"]);
$app->router->post("/admin/delete/produit", [Controller::class, "deleteProduit"]);

$app->run();

