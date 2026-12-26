<?php
$host="localhost";
$user="root";
$password="";
$dbname="shopmanager";

try{
$sdn="mysql:host=".$host.";dbname=".$dbname;

$pdo = new PDO ($sdn,$user,$password);

$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_OBJ);
}catch(PDOException $error){
    echo "database error: " . $error->getMessage();
    die();
}