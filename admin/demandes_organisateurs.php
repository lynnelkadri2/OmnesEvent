<?php
session_start();

include("../config/db.php");

if (
    !isset($_SESSION["user_id"])
    || $_SESSION["role"] != "admin"
) {

    header("Location: ../index.php");
    exit();
}

if (isset($_GET["action"]) && isset($_GET["id"])) {

    $id = $_GET["id"];

    if ($_GET["action"] == "valider") {

        $sql = "UPDATE users
                SET statut = 'valide'
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }

    if ($_GET["action"] == "refuser") {

        $sql = "UPDATE users
                SET statut = 'refuse'
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }
}

$sqlCount = "SELECT COUNT(*) FROM users
             WHERE role = 'organisateur'
             AND statut = 'valide'";

$stmtCount = $pdo->query($sqlCount);

$nbOrganisateurs = $stmtCount->fetchColumn();

$sql = "SELECT * FROM users
        WHERE role = 'organisateur'
        AND statut = 'en_attente'";

$stmt = $pdo->query($sql);

$demandes = $stmt->fetchAll();
?>

<?php include("../includes/header.php"); ?>

<h1>Demandes organisateurs</h1>

<p>
Nombre d'organisateurs validés :
<?php echo $nbOrganisateurs; ?>
</p>

<?php foreach($demandes as $demande) { ?>

    <div class="event-card">

        <h3>
            <?php echo $demande["prenom"]; ?>
            <?php echo $demande["nom"]; ?>
        </h3>

        <p>
            <?php echo $demande["email"]; ?>
        </p>

        <a href="?action=valider&id=<?php echo $demande["id"]; ?>">
            Accepter
        </a>

        <a href="?action=refuser&id=<?php echo $demande["id"]; ?>">
            Refuser
        </a>

    </div>

<?php } ?>

</body>
</html>