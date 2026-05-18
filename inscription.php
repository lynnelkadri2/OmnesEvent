<?php
include("config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $statut = "valide";

    if ($role === "organisateur") {
        $statut = "en_attente";
    }

    $sql = "INSERT INTO users
    (nom, prenom, email, password, role, statut)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nom,
        $prenom,
        $email,
        $password,
        $role,
        $statut
    ]);

    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Inscription</h1>

<p><?php echo $message; ?></p>

<form action="" method="POST">

    <input type="text" name="nom" placeholder="Nom" required>
    <br><br>

    <input type="text" name="prenom" placeholder="Prénom" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Mot de passe" required>
    <br><br>

    <select name="role" required>
        <option value="participant">Participant</option>
        <option value="organisateur">Organisateur</option>
    </select>

    <br><br>

    <button type="submit">S'inscrire</button>

</form>

</body>
</html>