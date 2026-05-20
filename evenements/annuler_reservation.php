<?php
session_start();

include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

if (isset($_GET["id"])) {

    $event_id = $_GET["id"];

    $sql = "DELETE FROM reservations
            WHERE user_id = ?
            AND event_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_SESSION["user_id"],
        $event_id
    ]);
}

header("Location: profil.php");
exit();
?>