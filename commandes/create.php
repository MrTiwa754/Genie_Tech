<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

// Récupérer tous les clients pour le select
$clients = $connect->query("SELECT * FROM utilisateurs WHERE role='etudiant'")->fetchAll();

if(isset($_POST["id_client"], $_POST["statut"])) {
    $id_client = $_POST["id_client"];
    $statut = $_POST["statut"];

    $sql = "INSERT INTO commandes (id_client, date_commande, statut) 
            VALUES (:id_client, NOW(), :statut)";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(':id_client', $id_client);
    $stmt->bindValue(':statut', $statut);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Nouvelle commande</h2>
<div class="card mt-3" style="margin-left:15%;">
    <div class="card-body">
        <form method="POST">
            <label>Client</label>
            <select class="form-control mb-2" name="id_client" required>
                <option value="">-- Choisir un client --</option>
                <?php foreach($clients as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?> (<?= $c['email'] ?>)</option>
                <?php endforeach; ?>
            </select>

            <label>Statut</label>
            <select class="form-control mb-2" name="statut">
                <option value="en cours">En cours</option>
                <option value="terminée">Terminée</option>
                <option value="annulée">Annulée</option>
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
