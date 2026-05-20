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

    <link rel="stylesheet" href="/css/style.css?v=2">
</head>

<body>

<header>

    <h2>OmnesEvent</h2>

    <button class="burger" onclick="toggleMenu()">
    ☰
</button>

    <nav id="menu">

        <a href="/index.php">Accueil</a>

        <?php if(isset($_SESSION["user_id"])) { ?>

            <?php if ($_SESSION["role"] === "organisateur") { ?>

                <a href="http://omnesevent/evenements/create_event.php">
                    Créer un événement
                </a>

            <?php } ?>

            <?php if ($_SESSION["role"] === "participant") { ?>

                <a href="http://omnesevent/profil.php">
                    Profil
                </a>

            <?php } ?>

            <?php if($_SESSION["role"] == "admin") { ?>

                <a href="http://omnesevent/admin/demandes_organisateurs.php">
                    Gestion
                </a>

            <?php } ?>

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

<script>
function toggleMenu() {
    document.getElementById("menu").classList.toggle("active");
}
</script>