<?php
require __DIR__ . '/../database.php';
$sql = 'SELECT * FROM categorie';
$categories = $pdo->query($sql)->fetchAll();

?>