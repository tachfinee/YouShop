<?php
require __DIR__ . '/../database.php';
// require __DIR__ . '/validation_categorie.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
// $nom = validerCategorie();

// $sql = 'INSERT INTO categorie (nom)
// VALUES (?)';
// $stmt = $pdo->prepare($sql);
// $stmt->execute([$nom]);


function addProduit ($pdo){





    $sql = 'INSERT INTO produit (nom,prix,image,description,quantite,categorie_id)
    VALUES (?,?,?,?,?,?)';
    $stmt = $pdo->prepare($sql);

        // File name
        $filename = $_FILES['image']['name'];
        // Location
        $target_file = './../assets/images/'.$filename;

            if(move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $target_file)
            ) {

                // Execute query
                $stmt->execute([$_POST['nom'],$_POST['prix'],$target_file,$_POST['description'],$_POST['quantite'],$_POST['categorie_id']]);
            }



    
}

function updateProduit($pdo,$nom){
    $sql = 'UPDATE categorie SET nom = ? WHERE id = ?';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom,$_POST['id']]);
}


if (empty($_POST['id'])){
    addProduit($pdo);
    
}



if (!empty($_POST['id'])){
    updateProduit($pdo,$nom);
}


// header('Location: ../produits.php');