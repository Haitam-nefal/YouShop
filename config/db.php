<?php


$dsn = "mysql:host=localhost; dbname=youshop";
$userName = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $userName, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo $e->getMessage() . "</br>";
    echo "At Line : " . $e->getLine();
}