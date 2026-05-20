<?php
session_start();

include("config/db.php");

$categorie = "Tout";
$type = "Tous";

if (isset($_GET["categorie"])) {
    $categorie = $_GET["categorie"];
}

if (isset($_GET["type"])) {
    $type = $_GET["type"];
}

$sql = "SELECT * FROM events WHERE 1=1";
$params = [];

if ($categorie !== "Tout") {
    $sql .= " AND categorie = ?";
    $params[] = $categorie;
}

if ($type === "Gratuit") {
    $sql .= " AND prix = 0";
}

if ($type === "Payant") {
    $sql .= " AND prix > 0";
}

$sql .= " ORDER BY date_event ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$events = $stmt->fetchAll();
?>

<?php include("includes/header.php"); ?>

<h1>Bienvenue sur OmnesEvent</h1>

<?php if (isset($_SESSION["user_id"])) { ?>

    <p>Bonjour <?php echo $_SESSION["prenom"]; ?> 👋</p>

<?php } ?>

<div class="filters">

    <a href="index.php?categorie=Tout&type=<?php echo $type; ?>">Tout</a>
    <a href="index.php?categorie=Sport&type=<?php echo $type; ?>">Sport</a>
    <a href="index.php?categorie=Soirée&type=<?php echo $type; ?>">Soirée</a>
    <a href="index.php?categorie=Conférence&type=<?php echo $type; ?>">Conférence</a>

</div>

<div class="filters">

    <a href="index.php?categorie=<?php echo $categorie; ?>&type=Tous">Tous</a>
    <a href="index.php?categorie=<?php echo $categorie; ?>&type=Gratuit">Gratuit</a>
    <a href="index.php?categorie=<?php echo $categorie; ?>&type=Payant">Payant</a>

</div>

<h2>Événements à venir</h2>

<?php foreach($events as $event) { ?>

    <div class="event-card">

        <div class="event-left">

            <h3><?php echo $event["titre"]; ?></h3>

            <p>Date : <?php echo $event["date_event"]; ?></p>

            <p>Lieu : <?php echo $event["lieu"]; ?></p>

            <p>Organisateur : <?php echo $event["association"]; ?></p>

            <p>
                Prix :
                <?php
                if ($event["prix"] == 0) {
                    echo "Gratuit";
                } else {
                    echo $event["prix"] . " €";
                }
                ?>
            </p>

            <?php if (isset($_SESSION["user_id"])) { ?>

                <a href="evenements/event.php?id=<?php echo $event["id"]; ?>">
                    Voir l'événement
                </a>

            <?php } else { ?>

                <a href="connexion.php">
                    Voir l'événement
                </a>

            <?php } ?>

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

                <a href="evenements/update_event.php?id=<?php echo $event["id"]; ?>">
                    Modifier
                </a>

                <a href="evenements/delete_event.php?id=<?php echo $event["id"]; ?>">
                    Supprimer
                </a>

            <?php } ?>

        </div>

        <div class="event-right">

            <?php if ($event["image"]) { ?>

                <img
                src="image/<?php echo $event["image"]; ?>"
                class="event-image">

            <?php } ?>

        </div>

    </div>

<?php } ?>

</body>
</html>