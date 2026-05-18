<?php
session_start();
include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = htmlspecialchars($_POST["titre"]);
    $description = htmlspecialchars($_POST["description"]);
    $date_event = $_POST["date_event"];
    $lieu = htmlspecialchars($_POST["lieu"]);
    $capacite = $_POST["capacite"];

    $organisateur_id = $_SESSION["user_id"];

    $sql = "INSERT INTO events
    (titre, description, date_event, lieu, capacite, organisateur_id)

    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $titre,
        $description,
        $date_event,
        $lieu,
        $capacite,
        $organisateur_id
    ]);

    $message = "Événement créé avec succès";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Créer un événement</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Créer un événement</h1>

<p><?php echo $message; ?></p>

<form action="" method="POST">

    <input type="text" name="titre" placeholder="Titre" required>
    <br><br>

    <textarea name="description" placeholder="Description" required></textarea>
    <br><br>

    <input type="date" name="date_event" required>
    <br><br>

    <input type="text" name="lieu" placeholder="Lieu" required>
    <br><br>

    <input type="number" name="capacite" placeholder="Capacité max" required>
    <br><br>

    <button type="submit">Créer</button>

</form>

</body>
</html>