<?php

$host = "fdb1031.your-hosting.net";
$dbname = "4760352_grph";
$user = "4760352_grph";
$password = "Kadri20262006";

try{

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){

    die("Erreur : " . $e->getMessage());

}
?>