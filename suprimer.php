<?php 
require_once "db.php";

$id=$_POST["id"];
$type=$_POST["type"];

if ($type=="categorie"){
try {
    $stmt=$pdo->prepare("DELETE FROM categories WHERE id= ?");
    $stmt->execute([$id]);


}catch(PDOException $err){
    die("vous peuvez pas le supprimer ");
}}
if ($type=="tag"){
$stmt=$pdo->prepare("DELETE FROM tage_produit WHERE id_tage = ?");
$stmt->execute([$id]);

$stmt=$pdo->prepare("DELETE FROM tages WHERE id =?");
$stmt->execute([$id]);

}
if ($type=="produit"){
$stmt=$pdo->prepare("DELETE FROM tage_produit WHERE id_produit = ?");
$stmt->execute([$id]);

$stmt=$pdo->prepare("DELETE FROM Produits WHERE id =?");
$stmt->execute([$id]);

}

header( "location: sealer.php");
exit;
?>