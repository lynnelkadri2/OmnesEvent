<?php
session_start();

include("../config/db.php");

if (!isset($_GET["id"])) {
    die("Événement introuvable");
}

$id = $_GET["id"];

$sql = "SELECT * FROM events WHERE id = ?";
$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$event = $stmt->fetch();

if (!$event) {
    die("Événement inexistant");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Événement</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<h1><?php echo $event["titre"]; ?></h1>

<p><?php echo $event["description"]; ?></p>

<p>Date : <?php echo $event["date_event"]; ?></p>

<p>Lieu : <?php echo $event["lieu"]; ?></p>

<p>Capacité : <?php echo $event["capacite"]; ?></p>
<form action="reserve.php" method="POST">

    <input type="hidden" name="event_id"
    value="<?php echo $event["id"]; ?>">

    <button type="submit">
        Réserver
    </button>

</form>

</body>
</html>