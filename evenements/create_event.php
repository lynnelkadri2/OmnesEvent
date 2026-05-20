<?php
session_start();

include("../config/db.php");

if (
    !isset($_SESSION["user_id"])
    || $_SESSION["role"] !== "organisateur"
) {
    header("Location: ../index.php");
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
    $prix = $_POST["prix"];

    $association = $_SESSION["association"];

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
    (titre, description, date_event, lieu, capacite, categorie, association, image, prix, organisateur_id)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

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
        $prix,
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

    <input type="number" name="prix" placeholder="Prix en €" value="0" min="0" step="0.01" required>

    <select name="categorie" required>
        <option value="Sport">Sport</option>
        <option value="Soirée">Soirée</option>
        <option value="Conférence">Conférence</option>
    </select>

    <p>Association : <?php echo $_SESSION["association"]; ?></p>

    <input type="file" name="image" accept="image/*">

    <button type="submit">Créer</button>

</form>

</body>
</html>