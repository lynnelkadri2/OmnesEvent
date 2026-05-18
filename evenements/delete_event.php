<?php
session_start();

include("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../connexion.php");
    exit();
}

if (!isset($_GET["id"])) {
    die("Événement introuvable");
}

$id = $_GET["id"];

$sql = "SELECT * FROM events WHERE id = ?";
$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$event = $stmt->fetch();

if (
    $_SESSION["user_id"] == $event["organisateur_id"]
    ||
    $_SESSION["role"] == "admin"
) {

    $delete = "DELETE FROM events WHERE id = ?";

    $stmt = $pdo->prepare($delete);

    $stmt->execute([$id]);
}

header("Location: ../index.php");
exit();
?>