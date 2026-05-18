<?php
session_start();

include("config/db.php");

$message = "";
$showParticipantButton = false;
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["devenir_participant"])) {

        $email = $_POST["email"];

        $sql = "UPDATE users
                SET role = 'participant',
                    statut = 'valide'
                WHERE email = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $message = "Votre compte est maintenant un compte participant. Vous pouvez vous connecter.";

    } else {

        $email = htmlspecialchars($_POST["email"]);
        $password = $_POST["password"];

        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if ($user && $user["statut"] === "en_attente") {

            $message = "Votre compte organisateur est en attente de validation.";

        } else if ($user && $user["statut"] === "refuse") {

            $message = "Accès refusé. Votre demande organisateur a été refusée.";
            $showParticipantButton = true;

        } else if ($user && password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["prenom"] = $user["prenom"];
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["role"] = $user["role"];

            header("Location: index.php");
            exit();

        } else {

            $message = "Email ou mot de passe incorrect";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Connexion</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Connexion</h1>

<p><?php echo $message; ?></p>

<?php if ($showParticipantButton) { ?>

    <form action="" method="POST">

        <input type="hidden" name="email"
        value="<?php echo $email; ?>">

        <button type="submit" name="devenir_participant">
            Continuer en tant que participant
        </button>

    </form>

    <br>

<?php } ?>

<form action="" method="POST">

    <input
    type="email"
    name="email"
    placeholder="Email"
    required>

    <br><br>

    <input
    type="password"
    name="password"
    placeholder="Mot de passe"
    required>

    <br><br>

    <button type="submit">
        Se connecter
    </button>

</form>

</body>
</html>