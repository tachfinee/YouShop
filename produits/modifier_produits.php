<?php
require __DIR__ . '/../database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);


if(isset($id)){
    if (!$id || $id < 1) {
        http_response_code(400);
        exit('Identifiant invalide');
    }

$sql = 'SELECT produit.id,produit.description,produit.quantite, produit.image, produit.nom as nom_produit, categorie.nom as nom_categorie, produit.prix, GROUP_CONCAT(tag.nom) as nom_tag FROM produit
INNER JOIN categorie ON categorie.id=produit.categorie_id
INNER JOIN contient ON  produit.id=contient.produit_id
INNER JOIN tag ON contient.tag_id=tag.id
WHERE produit.id=?
GROUP BY produit.id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $edit_produit = $stmt->fetch();
    if (!$edit_produit) {
        http_response_code(404);
        exit('Produit introuvable');
    }


 

    
    
}





include "./../produits.php";


?>