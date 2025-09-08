<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

if(isset($_POST["nom"], $_POST["description"], $_POST["prix"], $_POST["quantite"])) {
    $nom = $_POST["nom"];
    $description = $_POST["description"];
    $prix = $_POST["prix"];
    $quantite = $_POST["quantite"];

    $sql = "INSERT INTO produits (nom, description, prix, quantite) 
            VALUES (:nom, :description, :prix, :quantite)";
    $stmt = $connect->prepare($sql);
    $stmt->bindValue(':nom', $nom);
    $stmt->bindValue(':description', $description);
    $stmt->bindValue(':prix', $prix);
    $stmt->bindValue(':quantite', $quantite);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Nouveau produit</h2>
<div class="card mt-3" style="margin-left:15%;">
    <div class="card-body">
        <form method="POST">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control mb-2" required>

            <label>Description</label>
            <textarea name="description" class="form-control mb-2"></textarea>

            <label>Prix (FCFA)</label>
            <input type="number" step="0.01" name="prix" class="form-control mb-2" required>

            <label>Quantité</label>
            <input type="number" name="quantite" class="form-control mb-2" required>

            <center>
                <button type="reset" class="btn btn-danger">Annuler</button>
                <button type="submit" class="btn btn-secondary">Enregistrer</button>
            </center>
        </form>
    </div>
</div>
</div>

<?php include("../layouts/footer.php"); ?>
