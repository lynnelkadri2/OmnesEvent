<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>OmnesEvent</title>

<link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>

    <h2>OmnesEvent</h2>

    <nav>

        <a href="/index.php">Accueil</a>

        <?php if(isset($_SESSION["user_id"])) { ?>

            <a href="/evenement/create_event.php">
                Créer un événement
            </a>

            <a href="/mes_billets.php">
                Mes billets
            </a>

            <a href="/deconnexion.php">
                Déconnexion
            </a>

        <?php } else { ?>

            <a href="/connexion.php">
                Connexion
            </a>

            <a href="/inscription.php">
                Inscription
            </a>

        <?php } ?>

    </nav>

</header>