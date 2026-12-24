<?php
require __DIR__ . '/../database.php';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
http_response_code(400);
exit('Identifiant invalide');
}
$stmt = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
$stmt->execute([$id]);
$produit = $stmt->fetch();
if (!$produit) {
http_response_code(404);
exit('Produit introuvable');
}
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
?>
