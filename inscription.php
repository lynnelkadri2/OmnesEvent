<?php
include("config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nom, prenom, email, password) 
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $email, $password]);

    $message = "Inscription réussie";
    header("Location: connexion.php");
exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        <button type="submit">S'inscrire</button>

    </form>

</body>
</html>