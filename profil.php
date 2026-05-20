<?php
session_start();

include("config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $age = $_POST["age"];
    $theme = $_POST["theme"];

    if (!empty($_FILES["photo"]["name"])) {

        $photo = time() . "_" . $_FILES["photo"]["name"];

        move_uploaded_file(
            $_FILES["photo"]["tmp_name"],
            "image/" . $photo
        );

        $sql = "UPDATE users
                SET age = ?, theme = ?, photo = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $age,
            $theme,
            $photo,
            $user_id
        ]);

    } else {

        $sql = "UPDATE users
                SET age = ?, theme = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $age,
            $theme,
            $user_id
        ]);
    }
}

$sql = "SELECT * FROM users WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$user_id]);

$user = $stmt->fetch();

$sql = "SELECT events.* FROM reservations

JOIN events
ON reservations.event_id = events.id

WHERE reservations.user_id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$user_id]);

$billets = $stmt->fetchAll();
?>

<?php include("includes/header.php"); ?>

<h1>Profil</h1>

<div class="event-detail">

    <?php if ($user["photo"]) { ?>

        <img
        src="image/<?php echo $user["photo"]; ?>"
        width="150"
        style="border-radius:50%; object-fit:cover;">

    <?php } ?>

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

<form
action=""
method="POST"
enctype="multipart/form-data"
class="event-form">

    <input
    type="number"
    name="age"
    placeholder="Votre âge"
    value="<?php echo $user["age"]; ?>"
    required>

    <select name="theme">

        <option
        value="clair"
        <?php if($user["theme"]=="clair") echo "selected"; ?>>
            Clair
        </option>

        <option
        value="sombre"
        <?php if($user["theme"]=="sombre") echo "selected"; ?>>
            Sombre
        </option>

    </select>

    <input type="file" name="photo">

    <button type="submit">
        Sauvegarder
    </button>

</form>

<h2>Mes billets</h2>

<?php foreach($billets as $billet) { ?>

    <div class="event-card">

        <h3><?php echo $billet["titre"]; ?></h3>

        <p><?php echo $billet["description"]; ?></p>

        <p>Date : <?php echo $billet["date_event"]; ?></p>

        <p>Lieu : <?php echo $billet["lieu"]; ?></p>

        <a href="annuler_reservation.php?id=<?php echo $billet["id"]; ?>">
            Annuler la réservation
        </a>

    </div>

<?php } ?>

</body>
</html>