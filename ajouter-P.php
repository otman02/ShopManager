


<?php
require_once "db.php";

if (empty($_POST["nom"]) || ($_POST["prix"] ?? "")===0 ||  ($_POST["quantite"] ?? "")===""){
    die("nom ,prix,quantite");
}

$extension= strtolower(pathinfo($_FILES["image"]["name"] ?? "", PATHINFO_EXTENSION));

if (($_FILES["image"]["error"] ?? 4) !=0 || !in_array($extension,["jpg", "jpeg","png", "webp","jfif"])) {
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