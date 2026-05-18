<?php
session_start();

include("config/db.php");

$sql = "SELECT * FROM events ORDER BY date_event ASC";

$stmt = $pdo->query($sql);

$events = $stmt->fetchAll();
?>

<?php include("includes/header.php"); ?>

<h1>Bienvenue sur OmnesEvent</h1>

<?php if (isset($_SESSION["user_id"])) { ?>

    <p>Bonjour <?php echo $_SESSION["prenom"]; ?> </p>

<?php } ?>

<hr>

<h2>Événements à venir</h2>

<?php foreach($events as $event) { ?>

    <div class="event-card">

        <h3><?php echo $event["titre"]; ?></h3>

        <p><?php echo $event["description"]; ?></p>

        <p>Date : <?php echo $event["date_event"]; ?></p>

        <p>Lieu : <?php echo $event["lieu"]; ?></p>

        <p>Capacité : <?php echo $event["capacite"]; ?></p>

        <a href="evenements/event.php?id=<?php echo $event["id"]; ?>">
            Voir l'événement
            <?php
if (
    isset($_SESSION["user_id"])
    &&
    (
        $_SESSION["user_id"] == $event["organisateur_id"]
        ||
        $_SESSION["role"] == "admin"
    )
) {
?>

    <a href="evenements/delete_event.php?id=<?php echo $event["id"]; ?>">
        Supprimer
    </a>

<?php } ?>
        </a>

        <hr>

    </div>

<?php } ?>

</body>
</html>