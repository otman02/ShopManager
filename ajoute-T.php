<?php 
require_once "db.php";

$tage_name=trim($_POST["nom"] ?? "");
if ($tage_name !=""){
    $stmt=$pdo->prepare("INSERT IGNORE  INTO tages (nom) values (?)");
    $stmt->execute([$tage_name]);

}

header("location: sealer.php");
exit;


?>