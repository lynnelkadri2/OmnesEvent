<?php
session_start();

include("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../connexion.php");
    exit();
}

if ($_SESSION["role"] !== "participant") {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = $_SESSION["user_id"];
    $event_id = $_POST["event_id"];

    $sqlEvent = "SELECT * FROM events WHERE id = ?";
    $stmt = $pdo->prepare($sqlEvent);
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    $sqlCheck = "SELECT * FROM reservations
                 WHERE user_id = ?
                 AND event_id = ?";

    $stmt = $pdo->prepare($sqlCheck);
    $stmt->execute([$user_id, $event_id]);
    $reservation = $stmt->fetch();

    if ($reservation && $reservation["statut"] === "refuse") {
        header("Location: event.php?id=" . $event_id);
        exit();
    }

    if (!$reservation) {

        $sqlCount = "SELECT COUNT(*) FROM reservations
                     WHERE event_id = ?
                     AND statut = 'active'";

        $stmt = $pdo->prepare($sqlCount);
        $stmt->execute([$event_id]);
        $nbReservations = $stmt->fetchColumn();

        if ($nbReservations < $event["capacite"]) {

            if ($event["prix"] > 0) {
                header("Location: ../paiement.php?event_id=" . $event_id);
                exit();
            }

            $sql = "INSERT INTO reservations
                    (user_id, event_id, statut)
                    VALUES (?, ?, 'active')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id, $event_id]);
        }
    }

    header("Location: ../profil.php");
    exit();
}
?>