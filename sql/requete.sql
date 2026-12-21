-- afficher les produits avec leur image, leur nom, leur prix, leur catégorie et leurs tags.
SELECT
    p.nom,
    p.image,
    p.prix,
    p.quantite,
    c.nom
FROM
    categories AS c
    INNER JOIN produits AS p ON c.id = p.categorie_id;

-- consulter la description complète et les informations d'un produit.
SELECT
    p.nom,
    p.image,
    p.prix,
    p.quantite,
    c.nom
FROM
    categories AS c
    INNER JOIN produits AS p ON c.id = p.categorie_id
WHERE
    id = 2;

-- rechercher les produits par nom et combiner les filtres par catégorie et par tag.
SELECT
    nom,
    image,
    prix,
    quantite,
    nom
FROM
    produits
WHERE
    nom LIKE = `nom`;