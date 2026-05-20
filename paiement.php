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
    header("Location: index.php");
    exit();
}

$event_id = $_GET["event_id"];

$sql = "SELECT * FROM events WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = $_SESSION["user_id"];

    $check = "SELECT * FROM reservations
              WHERE user_id = ?
              AND event_id = ?";

    $stmt = $pdo->prepare($check);
    $stmt->execute([$user_id, $event_id]);

    $reservation = $stmt->fetch();

    if (!$reservation) {

        $sql = "INSERT INTO reservations
                (user_id, event_id, statut)
                VALUES (?, ?, 'active')";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $event_id]);
    }

    header("Location: profil.php");
    exit();
}
?>

<?php include("includes/header.php"); ?>

<h1>Paiement simulé</h1>

<div class="event-detail">

    <h2><?php echo $event["titre"]; ?></h2>

    <p>Prix : <?php echo $event["prix"]; ?> €</p>

    <p>Mode test : aucun vrai paiement ne sera effectué.</p>

    <form method="POST">
        <button type="submit">
            Payer et réserver
        </button>
    </form>

</div>

</body>
</html>