<?php
include("config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $check = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($check);
    $stmt->execute([$email]);

    $existingUser = $stmt->fetch();

    if ($existingUser && $existingUser["statut"] === "banni") {

        $message = "Impossible de créer un compte avec cet email.";

    } else if ($existingUser) {

        $message = "Un compte existe déjà avec cet email.";

    } else {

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

        if ($role === "organisateur") {
    header("Location: connexion.php?attente=1");
    exit();
} else {
    header("Location: connexion.php?success=1");
    exit();
}
    }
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

<?php include("includes/header.php"); ?>

<h1>Inscription</h1>

<p><?php echo $message; ?></p>

<form action="" method="POST" class="auth-form">

    <input type="text" name="nom" placeholder="Nom" required>

    <input type="text" name="prenom" placeholder="Prénom" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Mot de passe" required>

    <select name="role" required>
        <option value="participant">Participant</option>
        <option value="organisateur">Organisateur</option>
    </select>

    <button type="submit">S'inscrire</button>

    <p>
        Vous avez déjà un compte ?
        <a href="connexion.php">Connectez-vous</a>
    </p>

</form>

</body>
</html>