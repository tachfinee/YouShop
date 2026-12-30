<?php
require __DIR__ . '/../database.php';



$sql = 'SELECT produit.id, produit.image, produit.nom as nom_produit, categorie.nom as nom_categorie, produit.prix, GROUP_CONCAT(tag.nom) as nom_tag FROM produit
INNER JOIN categorie ON categorie.id=produit.categorie_id
INNER JOIN contient ON  produit.id=contient.produit_id
INNER JOIN tag ON contient.tag_id=tag.id
GROUP BY produit.id';

$produits=$pdo->query($sql)->fetchAll();

// echo '<pre>';

// var_dump($produits);

// echo '</pre>';
?>