<?php
session_start();

include("../config/db.php");

if (
    !isset($_SESSION["user_id"])
    || $_SESSION["role"] === "participant"
) {
    header("Location: ../connexion.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = htmlspecialchars($_POST["titre"]);
    $description = htmlspecialchars($_POST["description"]);
    $date_event = $_POST["date_event"];
    $lieu = htmlspecialchars($_POST["lieu"]);
    $capacite = $_POST["capacite"];
    $categorie = $_POST["categorie"];

    if ($_SESSION["role"] === "admin") {
        $association = $_POST["association"];
    } else {
        $association = $_SESSION["association"];
    }

    $image = null;

    if (!empty($_FILES["image"]["name"])) {

        $image = time() . "_" . basename($_FILES["image"]["name"]);

        move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            "../image/" . $image
        );
    }

    $organisateur_id = $_SESSION["user_id"];

    $sql = "INSERT INTO events
    (titre, description, date_event, lieu, capacite, categorie, association, image, organisateur_id)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $titre,
        $description,
        $date_event,
        $lieu,
        $capacite,
        $categorie,
        $association,
        $image,
        $organisateur_id
    ]);

    $message = "Événement créé avec succès";
}
?>

<?php include("../includes/header.php"); ?>

<h1>Créer un événement</h1>

<p><?php echo $message; ?></p>

<form action="" method="POST" enctype="multipart/form-data" class="event-form">

    <input type="text" name="titre" placeholder="Titre" required>

    <textarea name="description" placeholder="Description" required></textarea>

    <input type="date" name="date_event" required>

    <input type="text" name="lieu" placeholder="Lieu" required>

    <input type="number" name="capacite" placeholder="Capacité max" required>

    <select name="categorie" required>
        <option value="Sport">Sport</option>
        <option value="Soirée">Soirée</option>
        <option value="Conférence">Conférence</option>
    </select>

    <?php if ($_SESSION["role"] === "admin") { ?>

        <select name="association" required>
            <option value="BDS">BDS</option>
            <option value="BDE">BDE</option>
            <option value="Junior Entreprise">Junior Entreprise</option>
            <option value="Bureau des Conférences">Bureau des Conférences</option>
        </select>

    <?php } else { ?>

        <p>Association : <?php echo $_SESSION["association"]; ?></p>

    <?php } ?>

    <input type="file" name="image" accept="image/*">

    <button type="submit">Créer</button>

</form>

</body>
</html>