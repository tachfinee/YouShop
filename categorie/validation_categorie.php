<?php
function validerCategorie()  {
$nom = trim($_POST['nom'] ?? '');
if ($nom === '' || mb_strlen($nom)>100) {
    http_response_code(400);
    exit('Donnees invalides. Retourne au formulaire.');
}
return $nom;
}