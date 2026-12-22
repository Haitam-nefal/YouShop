<?php

require __DIR__ . "/../core/Application.php";

$app = new Application();

$app->router->get("/", "index");

$app->router->get("/products", "products");



$app->run();