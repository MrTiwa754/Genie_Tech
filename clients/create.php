<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../connexion.php");
?>


<?php
if(isset($_POST["nom"], $_POST["cni"], $_POST["numero"], $_POST["prenom"], $_POST["adresse"])){
    // var_dump($_POST);
    $nom = $_POST["nom"];
    $cni = $_POST["cni"];
    $numero = $_POST ["numero"];
    $prenom = $_POST ["prenom"];
    $prenom = $_POST ["adresse"];
    $sql = "INSERT INTO administrateur(nom,cni,numero,prenom,adresse)value(:nom,:cni,:numero,:prenom,:adresse); ";
    $statment = $connect->prepare($sql);
    $statment->bindValue(':nom', $nom, PDO::PARAM_STR);
    $statment->bindValue(':cni', $cni, PDO::PARAM_STR);
    $statment->bindValue(':numero', $numero, PDO::PARAM_STR);
    $statment->bindValue(':prenom', $prenom, PDO::PARAM_STR);
    $statment->bindValue(':adresse', $adresse, PDO::PARAM_STR);
    $statment->execute();
    header('Location: index.php');
    exit();
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">GESTION CLIENT</h2>   
<div class="container">
    <div class="card mt-5" style="margin-left: 15%;">
        <div class="card-header bg-primary">
            <h4 class="text-white">FORMULAIRES</h4>
        </div>
        <div class="card-body">
            <form action="" method="POST">
            <table class="table table-striped">
            <label for="nom">Nom</label>
            <input class="form-control" name="nom" type="nom">
            <label for="cni">cni</label>
            <input class="form-control" name="cni" type="cni">
            <label for="numero">numero</label>
            <input class="form-control" name="numero" type="numero">
            <label for="prenom">prenom</label>
            <input class="form-control" name="prenom" type="prenom">
            <label for="adresse">adresse</label>
            <input class="form-control" name="adresse" type="adresse">
            
        </div>
        <center class="mt-3">   
        <button class="btn btn-danger">Annuler</button>
        <button class="btn btn-secondary">Enregistrer</button>
        </center>
            </form>

    </div>
</div>
</div>

<?php
include("../layouts/footer.php");
?>