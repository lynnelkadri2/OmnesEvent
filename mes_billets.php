<?php
session_start();

include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT events.* FROM reservations

JOIN events
ON reservations.event_id = events.id

WHERE reservations.user_id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$user_id]);

$billets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes billets</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Mes billets</h1>

<?php foreach($billets as $billet) { ?>

    <div>

        <h2><?php echo $billet["titre"]; ?></h2>

        <p><?php echo $billet["description"]; ?></p>

        <p>Date : <?php echo $billet["date_event"]; ?></p>

        <p>Lieu : <?php echo $billet["lieu"]; ?></p>

        <hr>

    </div>

<?php } ?>

</body>
</html>