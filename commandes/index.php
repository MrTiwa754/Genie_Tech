<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

// Récupérer toutes les commandes avec info client
$sql = "SELECT commandes.id, commandes.date_commande, commandes.statut, utilisateurs.nom 
        FROM commandes 
        JOIN utilisateurs ON commandes.id_client = utilisateurs.id
        ORDER BY commandes.date_commande DESC";
$stmt = $connect->query($sql);
$commandes = $stmt->fetchAll();
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">GESTION DES COMMANDES</h2>
<a href="create.php" class="btn btn-primary mb-3">Nouvelle commande</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($commandes as $cmd): ?>
        <tr>
            <td><?= $cmd['id'] ?></td>
            <td><?= htmlspecialchars($cmd['nom']) ?></td>
            <td><?= $cmd['date_commande'] ?></td>
            <td><?= $cmd['statut'] ?></td>
            <td>
                <a href="show.php?id=<?= $cmd['id'] ?>" class="btn btn-info btn-sm">Voir</a>
                <a href="edit.php?id=<?= $cmd['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                <a href="delete.php?id=<?= $cmd['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Voulez-vous vraiment supprimer cette commande ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php include("../layouts/footer.php"); ?>
