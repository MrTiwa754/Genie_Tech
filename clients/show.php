<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

$id = $_GET['id'] ?? 0;
$sql = "SELECT * FROM utilisateurs WHERE id = :id";
$stmt = $connect->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch();

if(!$user) {
    die("Utilisateur introuvable !");
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Détails de l'utilisateur</h2>
<table class="table table-bordered mt-3" style="margin-left:15%;">
    <tr><th>ID</th><td><?= $user['id'] ?></td></tr>
    <tr><th>Nom</th><td><?= htmlspecialchars($user['nom']) ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($user['email']) ?></td></tr>
    <tr><th>Rôle</th><td><?= $user['role'] ?></td></tr>
    <tr><th>Créé le</th><td><?= $user['created_at'] ?></td></tr>
</table>
<a href="index.php" class="btn btn-primary" style="margin-left:15%;">Retour</a>
</div>

<?php include("../layouts/footer.php"); ?>
