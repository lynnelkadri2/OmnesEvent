<?php
session_start();

include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

if ($_SESSION["role"] !== "participant") {
    header("Location: index.php");
    exit();
}

if (!isset($_GET["event_id"])) {
    header("Location: profil.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$event_id = $_GET["event_id"];

$sql = "SELECT events.* FROM reservations
        JOIN events ON reservations.event_id = events.id
        WHERE reservations.user_id = ?
        AND reservations.event_id = ?
        AND reservations.statut = 'active'";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $event_id]);

$event = $stmt->fetch();

if (!$event) {
    header("Location: profil.php");
    exit();
}

$qrText = "OmnesEvent-Billet-" . $user_id . "-" . $event_id;
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrText);
?>

<?php include("includes/header.php"); ?>

<h1>Mon billet</h1>

<div class="event-detail">

    <h2><?php echo $event["titre"]; ?></h2>

    <p>Date : <?php echo $event["date_event"]; ?></p>

    <p>Lieu : <?php echo $event["lieu"]; ?></p>

    <p>Organisateur : <?php echo $event["association"]; ?></p>

    <p>Nom : <?php echo $_SESSION["prenom"] . " " . $_SESSION["nom"]; ?></p>

    <img src="<?php echo $qrUrl; ?>" alt="QR Code du billet">

</div>

</body>
</html>