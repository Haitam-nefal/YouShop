CREATE DATABASE youshop;

USE youshop;

CREATE TABLE
    categories (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nom VARCHAR(255)
    );

CREATE TABLE
    tags (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nom VARCHAR(255)
    );

CREATE TABLE
    produits (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nom VARCHAR(255),
        description TEXT,
        quantite INT,
        prix DECIMAL(10, 2),
        categorie_id INT,
        FOREIGN KEY (categorie_id) REFERENCES categories (id)
    );

CREATE TABLE
    inscriptions (
        produit_id INT,
        tag_id INT,
        FOREIGN KEY (produit_id) REFERENCES produits (id),
        FOREIGN KEY (tag_id) REFERENCES tags (id),
        UNIQUE (produit_id, tag_id)
    )