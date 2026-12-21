INSERT INTO
    categories (nom)
VALUES
    ("Informatique"),
    ("Telephone"),
    ("Accessoires"),
    ("Gaming"),
    -- ==================================
    -- ==================================
INSERT INTO
    tags (nom)
VALUES
    ("Nouveau"),
    ("Promotion"),
    ("Populaire"),
    ("Meilleure vente");

-- ==================================
-- ==================================
INSERT INTO
    produits (nom, description, prix, quantite, categorie_id)
VALUES
    (
        'HP Pavilion',
        'Laptop HP i5 16GB RAM',
        7500.00,
        10,
        1
    ),
    (
        'iPhone 15',
        'Apple iPhone 15 128GB',
        9500.00,
        5,
        2
    ),
    (
        'Souris Logitech',
        'Wireless Mouse',
        250.00,
        30,
        3
    ),
    (
        'PlayStation 5',
        'Console Sony PS5',
        6500.00,
        8,
        4
    );

-- ==================================
-- ==================================
INSERT INTO
    inscriptions (produit_id, tag_id)
VALUES
    (1, 1),
    (1, 3),
    (2, 2),
    (2, 3),
    (3, 2),
    (4, 1),
    (4, 4);