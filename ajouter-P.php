<?php

$pdo= new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4","root","");

// $produit_name=trim($_POST["nom"] ?? "");
// $produit_prix=trim($_POST["prix"] ?? "");
// $produit_quantite=trim($_POST["quantite"] ?? "");
// $produit_categorie=trim($_POST["categorie"] ?? "");
// $produit_image=$_FILES["image"] ?? "";
// $produit_description=trim($_POST["description"] ?? "");
// $produit_tage=trim($_POST["tage"] ?? "");

// // $imagename=$_FILES["image"]["name"]


// print_r($produit_image["name"]) ;





?>


<?php
$pdo = new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4", "root", "");

$extension= strtolower(pathinfo($_FILES["image"]["name"] ?? "", PATHINFO_EXTENSION));

if (($_FILES["image"]["error"] ?? 4) !=0 || !in_array($extension,["jpg", "jpeg","png", "webp"])) {
    die("choisissez une image valide ");
}
$image = "images/" .uniqid() . "." . $extension;
if (!move_uploaded_file($_FILES["image"]["tmp_name"],$image)){
    die("echez de l'envoi de l'image");
}
$stmt =$pdo->prepare("INSERT INTO produits (reference, nom, prix, quantite,image, description, categorie_id) 
VALUES (?,?,?,?,?,?,?)");


$stmt->execute([

uniqid("p"),
$_POST["nom"],
$_POST["prix"],
(int) $_POST["quantite"],
$image,
$_POST["description"],
$_POST["categorie"],


]);
$id=$pdo->lastInsertId();
$stmt=$pdo->prepare(("INSERT INTO tage_produit (id_produit,id_tage) VALUES (?, ?)"));
foreach ($_POST["tags"] ?? [] AS $tag){
    $stmt->execute([$id,$tag]);
}

header("Location: sealer.php");
exit;

?>