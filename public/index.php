<?php

require __DIR__ . "/../core/Application.php";

$app = new Application();

$app->router->get("/", "index");

$app->router->get("/products", "products");

$app->router->get("/admin", "index");
$app->router->get("/admin/categories", "categories");
$app->router->get("/admin/tags", "tags");

$app->run();