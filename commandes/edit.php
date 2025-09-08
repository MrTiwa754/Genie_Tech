<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

$id = $_GET['id'] ?? 0;

// Récupérer la commande
$stmt = $connect->prepare("SELECT * FROM commandes WHERE id=:id");
$stmt->bindValue(':id', $id);
$stmt->execute();
$cmd = $stmt->fetch();
if(!$cmd) die("Commande introuvable !");

$clients = $connect->query("SELECT * FROM utilisateurs WHERE role='etudiant'")->fetchAll();

// Traitement du formulaire
if(isset($_POST["id_client"], $_POST["statut"])) {
    $id_client = $_POST["id_client"];
    $statut = $_POST["statut"];

    $sql = "UPDATE commandes SET id_client=:id_client, statut=:statut WHERE id=:id";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(':id_client', $id_client);
    $stmt->bindValue(':statut', $statut);
    $stmt->bindValue(':id', $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Modifier la commande</h2>
<div class="card mt-3" style="margin-left:15%;">
    <div class="card-body">
        <form method="POST">
            <label>Client</label>
            <select class="form-control mb-2" name="id_client" required>
                <?php foreach($clients as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id']==$cmd['id_client']?'selected':'' ?>>
                        <?= htmlspecialchars($c['nom']) ?> (<?= htmlspecialchars($c['email']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Statut</label>
            <select class="form-control mb-2" name="statut">
                <option value="en cours" <?= $cmd['statut']=='en cours'?'selected':'' ?>>En cours</option>
                <option value="terminée" <?= $cmd['statut']=='terminée'?'selected':'' ?>>Terminée</option>
                <option value="annulée" <?= $cmd['statut']=='annulée'?'selected':'' ?>>Annulée</option>
            </select>

            <center>
                <button type="reset" class="btn btn-danger">Annuler</button>
                <button type="submit" class="btn btn-secondary">Enregistrer</button>
            </center>
        </form>
    </div>
</div>
</div>

<?php include("../layouts/footer.php"); ?>
