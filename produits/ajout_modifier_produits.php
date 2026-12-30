<?php
require __DIR__ . '/../database.php';
require __DIR__ . '/validation_produits.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
[$nom,$prix,$description,$quantite,$categorie] = validerProduit();

$produit= [
    'nom' => $nom,
    'prix' => $prix,
    'description' => $description,
    'quantite' => $quantite,
    'categorie' => $categorie
];

var_dump($produit);






function addProduit ($pdo,$produit){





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
                $stmt->execute([$produit['nom'],$produit['prix'],$filename,$produit['description'],$produit['quantite'],$produit['categorie']]);
            }


            $sql_produit_id='SELECT MAX(id) as last_id FROM produit';
            $produit_id=$pdo->query($sql_produit_id)->fetch();

            foreach($_POST['tags'] as $tag ){
                    $sql_tag = 'INSERT INTO contient (produit_id,tag_id)
                    VALUES (?,?)';
                    $stmt_tag = $pdo->prepare($sql_tag);
                    $stmt_tag->execute([$produit_id['last_id'],$tag]);

            }


    
}

function updateProduit($pdo,$produit){
    $sql = 'UPDATE produit SET nom = ?,prix=?, image= ?,description= ?,quantite= ?,categorie_id= ? WHERE id = ?';
$stmt = $pdo->prepare($sql);


        // File name
        $filename = $_FILES['image']['name'];
        // Location
        $target_file = './../assets/images/'.$filename;

                    if(move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $target_file)
            ) {
                $stmt->execute([$produit['nom'],$produit['prix'],$filename,$produit['description'],$produit['quantite'],$produit['categorie'],$_POST['id']]);
            }


            $sql_produit_id='SELECT MAX(id) as last_id FROM produit';
            $produit_id=$pdo->query($sql_produit_id)->fetch();

            foreach($_POST['tags'] as $tag ){
                    $sql_tag = 'UPDATE contient SET tag_id=? WHERE produit_id= ?';
                    $stmt_tag = $pdo->prepare($sql_tag);
                    $stmt_tag->execute([$tag,$produit_id['last_id']]);

            }

}


if (empty($_POST['id'])){
    addProduit($pdo,$produit);
    
}



if (!empty($_POST['id'])){
    updateProduit($pdo,$produit);
}


header('Location: ../produits.php');