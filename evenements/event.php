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

if (!$event) {
    die("Événement inexistant");
}

if (
    isset($_POST["refuser_acces"])
    && (
        $_SESSION["role"] === "admin"
        || $_SESSION["user_id"] == $event["organisateur_id"]
    )
) {
    $user_id = $_POST["user_id"];

    $sql = "UPDATE reservations
            SET statut = 'refuse'
            WHERE user_id = ?
            AND event_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $id]);
}

$sql = "SELECT users.id, users.nom, users.prenom, users.email
        FROM reservations
        JOIN users ON reservations.user_id = users.id
        WHERE reservations.event_id = ?
        AND reservations.statut = 'active'";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$participants = $stmt->fetchAll();
?>

<?php include("../includes/header.php"); ?>

<div class="event-detail">

    <?php if ($event["image"]) { ?>

        <img
        src="../image/<?php echo $event["image"]; ?>"
        class="event-image">

    <?php } ?>

    <h1><?php echo $event["titre"]; ?></h1>

    <p><?php echo $event["description"]; ?></p>

    <p>Date : <?php echo $event["date_event"]; ?></p>

    <p>Lieu : <?php echo $event["lieu"]; ?></p>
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

    <p>Catégorie : <?php echo $event["categorie"]; ?></p>

    <p>Organisateur : <?php echo $event["association"]; ?></p>

    <p>Capacité : <?php echo $event["capacite"]; ?></p>

    <?php if ($_SESSION["role"] === "participant") { ?>

        <form action="reserve.php" method="POST">

            <input
            type="hidden"
            name="event_id"
            value="<?php echo $event["id"]; ?>">

            <button type="submit">
                Réserver
            </button>

        </form>

    <?php } ?>

</div>

<?php if (
    $_SESSION["role"] === "admin"
    || $_SESSION["user_id"] == $event["organisateur_id"]
) { ?>

    <h2>Participants inscrits</h2>

    <?php foreach($participants as $participant) { ?>

        <div class="event-card">

            <div class="event-left">

                <h3>
                    <?php echo $participant["prenom"] . " " . $participant["nom"]; ?>
                </h3>

                <p><?php echo $participant["email"]; ?></p>

                <form method="POST">

                    <input
                    type="hidden"
                    name="user_id"
                    value="<?php echo $participant["id"]; ?>">

                    <button type="submit" name="refuser_acces">
                        Refuser l'accès
                    </button>

                </form>

            </div>

        </div>

    <?php } ?>

<?php } ?>

</body>
</html>