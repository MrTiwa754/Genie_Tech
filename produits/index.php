<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

// Récupérer tous les produits
$sql = "SELECT * FROM produits ORDER BY nom ASC";
$stmt = $connect->query($sql);
$produits = $stmt->fetchAll();
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">GESTION DES PRODUITS</h2>
<a href="create.php" class="btn btn-primary mb-3">Nouveau produit</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($produits as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['description']) ?></td>
            <td><?= number_format($p['prix'], 2, ',', ' ') ?> FCFA</td>
            <td><?= $p['quantite'] ?></td>
            <td>
                <a href="show.php?id=<?= $p['id'] ?>" class="btn btn-info btn-sm">Voir</a>
                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php include("../layouts/footer.php"); ?>
