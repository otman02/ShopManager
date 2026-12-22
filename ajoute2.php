<?php 
$pdo= new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4","root","");

$tage_name=trim($_POST["nom"] ?? "");
if ($tage_name !=""){
    $stmt=$pdo->prepare("INSERT IGNORE  INTO tages (nom) values (?)");
    $stmt->execute([$tage_name]);

}

header("location: sealer.php");
exit;


?>