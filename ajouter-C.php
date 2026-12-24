<?php 
$pdo= new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4","root","");

$categorie_name=trim($_POST["nom"] ?? "");
$categorie_description=trim($_POST["description"] ?? "");

if ($categorie_name !="" && $categorie_description!=""){
    $stmt=$pdo->prepare("INSERT IGNORE  INTO categories (nom,description) values (?,?)");
    $stmt->execute([$categorie_name,$categorie_description]);

}

header("location: sealer.php");
exit;


?>