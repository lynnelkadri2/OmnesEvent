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

if (
    $_SESSION["user_id"] != $event["organisateur_id"]
    &&
    $_SESSION["role"] != "admin"
) {
    die("Accès refusé");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = htmlspecialchars($_POST["titre"]);
    $description = htmlspecialchars($_POST["description"]);
    $date_event = $_POST["date_event"];
    $lieu = htmlspecialchars($_POST["lieu"]);
    $capacite = $_POST["capacite"];

    $update = "UPDATE events

    SET
    titre = ?,
    description = ?,
    date_event = ?,
    lieu = ?,
    capacite = ?

    WHERE id = ?";

    $stmt = $pdo->prepare($update);

    $stmt->execute([
        $titre,
        $description,
        $date_event,
        $lieu,
        $capacite,
        $id
    ]);

    header("Location: ../index.php");
    exit();
}
?>

<?php include("../includes/header.php"); ?>

<h1>Modifier un événement</h1>

<form action="" method="POST" class="event-form">

    <input
    type="text"
    name="titre"
    value="<?php echo $event["titre"]; ?>"
    required>

    <br><br>

    <textarea
    name="description"
    required><?php echo $event["description"]; ?></textarea>

    <br><br>

    <input
    type="date"
    name="date_event"
    value="<?php echo $event["date_event"]; ?>"
    required>

    <br><br>

    <input
    type="text"
    name="lieu"
    value="<?php echo $event["lieu"]; ?>"
    required>

    <br><br>

    <input
    type="number"
    name="capacite"
    value="<?php echo $event["capacite"]; ?>"
    required>

    <br><br>

    <button type="submit">
        Modifier
    </button>

</form>

</body>
</html>