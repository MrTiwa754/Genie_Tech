<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

$id = $_GET['id'] ?? 0;

$stmt = $connect->prepare("SELECT * FROM produits WHERE id=:id");
$stmt->bindValue(':id', $id);
$stmt->execute();
$produit = $stmt->fetch();

if(!$produit) die("Produit introuvable !");

if(isset($_POST["nom"], $_POST["description"], $_POST["prix"], $_POST["quantite"])) {
    $nom = $_POST["nom"];
    $description = $_POST["description"];
    $prix = $_POST["prix"];
    $quantite = $_POST["quantite"];

    $sql = "UPDATE produits SET nom=:nom, description=:description, prix=:prix, quantite=:quantite WHERE id=:id";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(':nom', $nom);
    $stmt->bindValue(':description', $description);
    $stmt->bindValue(':prix', $prix);
    $stmt->bindValue(':quantite', $quantite);
    $stmt->bindValue(':id', $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Modifier le produit</h2>
<div class="card mt-3" style="margin-left:15%;">
    <div class="card-body">
        <form method="POST">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control mb-2" value="<?= htmlspecialchars($produit['nom']) ?>" required>

            <label>Description</label>
            <textarea name="description" class="form-control mb-2"><?= htmlspecialchars($produit['description']) ?></textarea>

            <label>Prix (FCFA)</label>
            <input type="number" step="0.01" name="prix" class="form-control mb-2" value="<?= $produit['prix'] ?>" required>

            <label>Quantité</label>
            <input type="number" name="quantite" class="form-control mb-2" value="<?= $produit['quantite'] ?>" required>

            <center>
                <button type="reset" class="btn btn-danger">Annuler</button>
                <button type="submit" class="btn btn-secondary">Enregistrer</button>
            </center>
        </form>
    </div>
</div>
</div>

<?php include("../layouts/footer.php"); ?>
