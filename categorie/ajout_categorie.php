<?php
require __DIR__ . '/../database.php';
require __DIR__ . '/validation_categorie.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
$nom = validerCategorie();

$sql = 'INSERT INTO categorie (nom)
VALUES (?)';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom]);
header('Location: ../backoffice.php#categories');