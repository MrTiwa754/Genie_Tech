<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../config/db.php");

if(isset($_POST["nom"], $_POST["email"], $_POST["password"])) {
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"] ?? 'etudiant';

    // Vérification email
    $check = $connect->prepare("SELECT * FROM utilisateurs WHERE email=:email");
    $check->bindValue(':email', $email);
    $check->execute();

    if($check->rowCount() > 0) {
        $error = "Cet email est déjà utilisé !";
    } else {
        $sql = "INSERT INTO utilisateurs (nom, email, password, role) VALUES (:nom,:email,:password,:role)";
        $stmt = $connect->prepare($sql);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':password', $password);
        $stmt->bindValue(':role', $role);
        $stmt->execute();

        header("Location: index.php");
        exit();
    }
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">Ajouter un utilisateur</h2>
<div class="card mt-3" style="margin-left:15%;">
    <div class="card-body">
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <label>Nom</label>
            <input class="form-control mb-2" name="nom" required>
            <label>Email</label>
            <input class="form-control mb-2" type="email" name="email" required>
            <label>Mot de passe</label>
            <input class="form-control mb-2" type="password" name="password" required>
            <label>Rôle</label>
            <select class="form-control mb-2" name="role">
                <option value="etudiant">Etudiant</option>
                <option value="instructeur">Instructeur</option>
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
