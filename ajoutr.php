<?php 
$pdo= new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4","root","");

$categorie_name=trim($_POST["nom"] ?? "");
if ($categorie_name !=""){
    $stmt=$pdo->prepare("INSERT IGNORE  INTO categories (nom) values (?)");
    $stmt->execute([$categorie_name]);

}

header("location: sealer.php");
exit;


?>