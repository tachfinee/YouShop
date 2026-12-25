<?php
$all_tags=array("nouveau","prmotion","gaming","telephone");
?>

<?php
require __DIR__ . '/../database.php';



$sql = 'SELECT * FROM tag';

$all_tags=$pdo->query($sql)->fetchAll();

// echo '<pre>';

// var_dump($all_tags);

// echo '</pre>';
?>