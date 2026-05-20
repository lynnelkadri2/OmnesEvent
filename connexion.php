<?php
session_start();

include("config/db.php");

$message = "";
$showParticipantButton = false;
$email = "";
$blocked = false;

if (!isset($_SESSION["login_attempts"])) {
    $_SESSION["login_attempts"] = 0;
}

if (!isset($_SESSION["blocked_until"])) {
    $_SESSION["blocked_until"] = 0;
}

if (time() < $_SESSION["blocked_until"]) {

    $blocked = true;
    $remaining = $_SESSION["blocked_until"] - time();
    $message = "Trop de tentatives ratées. Réessayez dans " . $remaining . " secondes.";

} else {

    if ($_SESSION["blocked_until"] != 0) {
        $_SESSION["login_attempts"] = 0;
        $_SESSION["blocked_until"] = 0;
    }

    if (isset($_GET["success"])) {
        $message = "Inscription réussie. Vous pouvez maintenant vous connecter.";
    }

    if (isset($_GET["attente"])) {
        $message = "Votre compte organisateur est en attente de validation.";
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        if (isset($_POST["devenir_participant"])) {

            $email = $_POST["email"];

            $sql = "UPDATE users
                    SET role = 'participant',
                        statut = 'valide',
                        association = NULL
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

            if ($user && $user["statut"] === "banni") {

                $message = "Votre compte a été banni en raison de : " . $user["ban_reason"];

            } else if ($user && $user["statut"] === "en_attente") {

                $message = "Votre compte organisateur est en attente de validation.";

            } else if ($user && $user["statut"] === "refuse") {

                $message = "Accès refusé. Votre demande organisateur a été refusée.";
                $showParticipantButton = true;

            } else if ($user && password_verify($password, $user["password"])) {

                $_SESSION["login_attempts"] = 0;
                $_SESSION["blocked_until"] = 0;

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["nom"] = $user["nom"];
                $_SESSION["prenom"] = $user["prenom"];
                $_SESSION["role"] = $user["role"];
                $_SESSION["association"] = $user["association"];

                header("Location: index.php");
                exit();

            } else {

                $_SESSION["login_attempts"]++;

                if ($_SESSION["login_attempts"] >= 3) {

                    $_SESSION["blocked_until"] = time() + 5;
                    $blocked = true;
                    $message = "Trop de tentatives ratées. Réessayez dans 5 secondes.";

                } else {

                    $message = "Email ou mot de passe incorrect. Nombre d'essais : "
                    . $_SESSION["login_attempts"];

                }
            }
        }
    }
}
?>

<?php include("includes/header.php"); ?>

<h1>Connexion</h1>

<p><?php echo $message; ?></p>

<?php if ($showParticipantButton) { ?>

    <form action="" method="POST" class="auth-form">

        <input type="hidden" name="email" value="<?php echo $email; ?>">

        <button type="submit" name="devenir_participant">
            Continuer en tant que participant
        </button>

    </form>

<?php } ?>

<?php if (!$blocked) { ?>

    <form action="" method="POST" class="auth-form">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Mot de passe" required>

        <button type="submit">
            Se connecter
        </button>

        <p>
            Vous n'avez pas de compte ?
            <a href="inscription.php">Inscrivez-vous</a>
        </p>

    </form>

<?php } ?>

<?php if ($blocked) { ?>

    <meta http-equiv="refresh" content="5;url=connexion.php">

<?php } ?>

</body>
</html>