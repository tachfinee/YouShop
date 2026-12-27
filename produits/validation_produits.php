<?php
function validerProduit(): array {
$nom = trim($_POST['nom'] ?? '');
$prix = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
$description = trim($_POST['description'] ?? '');
$quantite = filter_var($_POST['quantite'] ?? '', FILTER_VALIDATE_INT);
$categorie = filter_var($_POST['categorie_id'] ?? '', FILTER_VALIDATE_INT);
if ($nom === '' || mb_strlen($nom) > 100 ||
$description === '' || mb_strlen($description) > 200 ||
$prix === false || $prix <= 0 || $prix > 99999999.99 ||
$quantite === false || $quantite < 0 || $quantite > 2147483647 ||
$categorie === false || $categorie <= 0) {
http_response_code(400);
exit('Donnees invalides. Retourne au formulaire.');
}
return [$nom, $prix, $description, $quantite, $categorie];

}