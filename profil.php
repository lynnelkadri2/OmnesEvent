<?php
session_start();

include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$user_id]);

$user = $stmt->fetch();

$sql = "SELECT events.* FROM reservations
        JOIN events
        ON reservations.event_id = events.id
        WHERE reservations.user_id = ?
        AND reservations.statut = 'active'
        ORDER BY events.date_event ASC";

$stmt = $pdo->prepare($sql);

$stmt->execute([$user_id]);

$billets = $stmt->fetchAll();
?>

<?php include("includes/header.php"); ?>

<h1>Profil</h1>

<div class="event-detail">

    <p>Nom : <?php echo $user["nom"]; ?></p>

    <p>Prénom : <?php echo $user["prenom"]; ?></p>

    <p>Email : <?php echo $user["email"]; ?></p>

    <p>Rôle : <?php echo $user["role"]; ?></p>

    <?php if ($user["association"]) { ?>

        <p>
            Association :
            <?php echo $user["association"]; ?>
        </p>

    <?php } ?>

</div>

<h2>Mes billets</h2>

<?php foreach($billets as $billet) { ?>

    <div class="event-card">

        <h3><?php echo $billet["titre"]; ?></h3>

        <p><?php echo $billet["description"]; ?></p>

        <p>Date : <?php echo $billet["date_event"]; ?></p>

        <p>Lieu : <?php echo $billet["lieu"]; ?></p>

        <p>Catégorie : <?php echo $billet["categorie"]; ?></p>

        <a href="annuler_reservation.php?id=<?php echo $billet["id"]; ?>">
            Annuler la réservation
        </a>

    </div>

<?php } ?>

</body>
</html>