<?php
session_start();

include("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../connexion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = $_SESSION["user_id"];
    $event_id = $_POST["event_id"];

    $sqlEvent = "SELECT capacite FROM events WHERE id = ?";
    $stmt = $pdo->prepare($sqlEvent);
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    $sqlCount = "SELECT COUNT(*) FROM reservations WHERE event_id = ?";
    $stmt = $pdo->prepare($sqlCount);
    $stmt->execute([$event_id]);
    $nbReservations = $stmt->fetchColumn();

    $check = "SELECT * FROM reservations WHERE user_id = ? AND event_id = ?";
    $stmt = $pdo->prepare($check);
    $stmt->execute([$user_id, $event_id]);
    $reservation = $stmt->fetch();

    if (!$reservation && $nbReservations < $event["capacite"]) {

        $sql = "INSERT INTO reservations (user_id, event_id)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $event_id]);
    }

    header("Location: ../mes_billets.php");
    exit();
}
?>