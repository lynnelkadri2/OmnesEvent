<?php
session_start();

include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);

    $sql = "UPDATE users
            SET nom = ?, prenom = ?, email = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nom,
        $prenom,
        $email,
        $user_id
    ]);

    $_SESSION["nom"] = $nom;
    $_SESSION["prenom"] = $prenom;

    $message = "Profil mis à jour.";
}

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$sql = "SELECT events.* FROM reservations
        JOIN events ON reservations.event_id = events.id
        WHERE reservations.user_id = ?
        AND reservations.statut = 'active'
        AND events.date_event >= CURDATE()
        ORDER BY events.date_event ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$billetsAVenir = $stmt->fetchAll();

$sql = "SELECT events.* FROM reservations
        JOIN events ON reservations.event_id = events.id
        WHERE reservations.user_id = ?
        AND reservations.statut = 'active'
        AND events.date_event < CURDATE()
        ORDER BY events.date_event DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$historique = $stmt->fetchAll();
?>

<?php include("includes/header.php"); ?>

<h1>Profil</h1>

<p><?php echo $message; ?></p>

<form action="" method="POST" class="event-form">

    <input type="text" name="nom" value="<?php echo $user["nom"]; ?>" required>

    <input type="text" name="prenom" value="<?php echo $user["prenom"]; ?>" required>

    <input type="email" name="email" value="<?php echo $user["email"]; ?>" required>

    <button type="submit">
        Modifier mes informations
    </button>

</form>

<div class="event-detail">

    <p>Rôle : <?php echo $user["role"]; ?></p>

    <?php if ($user["association"]) { ?>

        <p>Association : <?php echo $user["association"]; ?></p>

    <?php } ?>

</div>

<h2>Mes billets à venir</h2>

<?php foreach($billetsAVenir as $billet) { ?>

    <div class="event-card">

        <div class="event-left">

            <h3><?php echo $billet["titre"]; ?></h3>

            <p>Date : <?php echo $billet["date_event"]; ?></p>

            <p>Lieu : <?php echo $billet["lieu"]; ?></p>

            <p>Catégorie : <?php echo $billet["categorie"]; ?></p>

            <a href="annuler_reservation.php?id=<?php echo $billet["id"]; ?>">
                Annuler
            </a>

            <a href="billet.php?event_id=<?php echo $billet["id"]; ?>">
    Voir mon billet
</a>

        </div>

    </div>

<?php } ?>

<h2>Historique des événements passés</h2>

<?php foreach($historique as $event) { ?>

    <div class="event-card">

        <div class="event-left">

            <h3><?php echo $event["titre"]; ?></h3>

            <p>Date : <?php echo $event["date_event"]; ?></p>

            <p>Lieu : <?php echo $event["lieu"]; ?></p>

            <p>Catégorie : <?php echo $event["categorie"]; ?></p>

        </div>

    </div>

<?php } ?>

</body>
</html>