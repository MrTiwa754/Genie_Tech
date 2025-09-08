<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

$id = $_GET['id'] ?? 0;

$sql = "SELECT commandes.id, commandes.date_commande, commandes.statut, utilisateurs.nom, utilisateurs.email
        FROM commandes
        JOIN utilisateurs ON commandes.id_client = utilisateurs.id
        WHERE commandes.id = :id";
$stmt = $connect->prepare($sql);
$stmt->bindValue(':id', $id);
$stmt->execute();
$cmd = $stmt->fetch();

if(!$cmd) die("Commande introuvable !");
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Détails de la commande</h2>
<table class="table table-bordered mt-3" style="margin-left:15%;">
    <tr><th>ID</th><td><?= $cmd['id'] ?></td></tr>
    <tr><th>Client</th><td><?= htmlspecialchars($cmd['nom']) ?> (<?= htmlspecialchars($cmd['email']) ?>)</td></tr>
    <tr><th>Date</th><td><?= $cmd['date_commande'] ?></td></tr>
    <tr><th>Statut</th><td><?= $cmd['statut'] ?></td></tr>
</table>
<a href="index.php" class="btn btn-primary" style="margin-left:15%;">Retour</a>
</div>

<?php include("../layouts/footer.php"); ?>
