<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

// Récupérer tous les utilisateurs
$sql = "SELECT * FROM utilisateurs ORDER BY created_at DESC";
$stmt = $connect->query($sql);
$utilisateurs = $stmt->fetchAll();
?>

<div class="col-md-9">
    <h2 class="mt-3 text-center">GESTION DES UTILISATEURS</h2>
    <a href="create.php" class="btn btn-primary mb-3">Ajouter un utilisateur</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($utilisateurs as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['nom']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= $user['role'] ?></td>
                <td>
                    <a href="show.php?id=<?= $user['id'] ?>" class="btn btn-info btn-sm">Voir</a>
                    <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm" 
                       onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include("../layouts/footer.php"); ?>
