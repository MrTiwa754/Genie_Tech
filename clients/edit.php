<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

$id = $_GET['id'] ?? 0;

// Récupérer l'utilisateur
$stmt = $connect->prepare("SELECT * FROM utilisateurs WHERE id=:id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch();

if(!$user) die("Utilisateur introuvable !");

// Traitement formulaire
if(isset($_POST["nom"], $_POST["email"], $_POST["role"])) {
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $role = $_POST["role"];

    // Optionnel : mettre à jour le mot de passe si rempli
    if(!empty($_POST["password"])) {
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
        $sql = "UPDATE utilisateurs SET nom=:nom,email=:email,role=:role,password=:password WHERE id=:id";
        $stmt = $connect->prepare($sql);
        $stmt->bindValue(':password', $password);
    } else {
        $sql = "UPDATE utilisateurs SET nom=:nom,email=:email,role=:role WHERE id=:id";
        $stmt = $connect->prepare($sql);
    }

    $stmt->bindValue(':nom', $nom);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':role', $role);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Modifier l'utilisateur</h2>
<div class="card mt-3" style="margin-left:15%;">
    <div class="card-body">
        <form method="POST">
            <label>Nom</label>
            <input class="form-control mb-2" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
            <label>Email</label>
            <input class="form-control mb-2" type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            <label>Mot de passe (laisser vide si inchangé)</label>
            <input class="form-control mb-2" type="password" name="password">
            <label>Rôle</label>
            <select class="form-control mb-2" name="role">
                <option value="etudiant" <?= $user['role']=='etudiant'?'selected':'' ?>>Etudiant</option>
                <option value="instructeur" <?= $user['role']=='instructeur'?'selected':'' ?>>Instructeur</option>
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
