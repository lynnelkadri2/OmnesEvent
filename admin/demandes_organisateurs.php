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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["id"];

    if ($_POST["action"] === "valider") {

        $association = $_POST["association"];

        $sql = "UPDATE users
                SET statut = 'valide',
                    association = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$association, $id]);
    }

    if ($_POST["action"] === "refuser") {

        $sql = "UPDATE users
                SET statut = 'refuse'
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }

    if ($_POST["action"] === "retirer_droits") {

        $sql = "UPDATE users
                SET role = 'participant',
                    statut = 'refuse',
                    association = NULL
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }

    if ($_POST["action"] === "bannir") {

        $raison = htmlspecialchars($_POST["raison"]);

        $sql = "UPDATE users
                SET statut = 'banni',
                    ban_reason = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$raison, $id]);
    }
}

$demandes = $pdo->query(
    "SELECT * FROM users
     WHERE role = 'organisateur'
     AND statut = 'en_attente'"
)->fetchAll();

$organisateurs = $pdo->query(
    "SELECT * FROM users
     WHERE role = 'organisateur'
     AND statut = 'valide'"
)->fetchAll();

$participants = $pdo->query(
    "SELECT * FROM users
     WHERE role = 'participant'
     AND statut = 'valide'"
)->fetchAll();

$nbOrganisateurs = count($organisateurs);
$nbParticipants = count($participants);
?>

<?php include("../includes/header.php"); ?>

<h1>Espace Admin</h1>

<p>
Nombre d'organisateurs validés :
<?php echo $nbOrganisateurs; ?>
</p>

<p>
Nombre de participants :
<?php echo $nbParticipants; ?>
</p>

<h2>Demandes organisateurs</h2>

<?php foreach($demandes as $demande) { ?>

    <div class="event-card">

        <h3>
            <?php echo $demande["prenom"] . " " . $demande["nom"]; ?>
        </h3>

        <p><?php echo $demande["email"]; ?></p>

        <form method="POST">

            <input
            type="hidden"
            name="id"
            value="<?php echo $demande["id"]; ?>">

            <select name="association" required>

                <option value="BDE">BDE</option>

                <option value="BDS">BDS</option>

                <option value="Junior Entreprise">
                    Junior Entreprise
                </option>

                <option value="Bureau des Conférences">
                    Bureau des Conférences
                </option>

            </select>

            <br><br>

            <button name="action" value="valider">
                Accepter
            </button>

            <button name="action" value="refuser">
                Refuser
            </button>

        </form>

    </div>

<?php } ?>

<h2>Organisateurs validés</h2>

<?php foreach($organisateurs as $organisateur) { ?>

    <div class="event-card">

        <h3>
            <?php echo $organisateur["prenom"] . " " . $organisateur["nom"]; ?>
        </h3>

        <p><?php echo $organisateur["email"]; ?></p>

        <p>
            Association :
            <?php echo $organisateur["association"]; ?>
        </p>

        <form method="POST">

            <input
            type="hidden"
            name="id"
            value="<?php echo $organisateur["id"]; ?>">

            <button name="action" value="retirer_droits">
                Supprimer ses droits organisateur
            </button>

        </form>

        <form method="POST">

            <input
            type="hidden"
            name="id"
            value="<?php echo $organisateur["id"]; ?>">

            <textarea
            name="raison"
            placeholder="Raison du bannissement"
            required></textarea>

            <button name="action" value="bannir">
                Bannir
            </button>

        </form>

    </div>

<?php } ?>

<h2>Participants</h2>

<?php foreach($participants as $participant) { ?>

    <div class="event-card">

        <h3>
            <?php echo $participant["prenom"] . " " . $participant["nom"]; ?>
        </h3>

        <p><?php echo $participant["email"]; ?></p>

        <form method="POST">

            <input
            type="hidden"
            name="id"
            value="<?php echo $participant["id"]; ?>">

            <textarea
            name="raison"
            placeholder="Raison du bannissement"
            required></textarea>

            <button name="action" value="bannir">
                Bannir
            </button>

        </form>

    </div>

<?php } ?>

</body>
</html>