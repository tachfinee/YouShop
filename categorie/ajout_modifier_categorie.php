<?php
require __DIR__ . '/../database.php';
require __DIR__ . '/validation_categorie.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
$nom = validerCategorie();

// $sql = 'INSERT INTO categorie (nom)
// VALUES (?)';
// $stmt = $pdo->prepare($sql);
// $stmt->execute([$nom]);


function addCategorie ($pdo,$nom){
    $sql = 'INSERT INTO categorie (nom)
    VALUES (?)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom]);
}

function updateCategorie($pdo,$nom){
    $sql = 'UPDATE categorie SET nom = ? WHERE id = ?';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom,$_POST['id']]);
}


if (empty($_POST['id'])){
    addCategorie($pdo,$nom);
    
}

if (!empty($_POST['id'])){
    updateCategorie($pdo,$nom);
}


header('Location: ../categories.php');