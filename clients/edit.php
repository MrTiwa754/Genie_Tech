<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../connexion.php");
?>

<?php
if($_GET['id']){
    $id = $_GET['id'];
    $sql = "SELECT * FROM client WHERE id_client = :id";
    $statment = $connect->prepare($sql);
    $statment->bindValue(':id', $id, PDO::PARAM_INT);
    $statment->execute();
    $client = $statment->fetchAll(PDO::FETCH_ASSOC);
    $client = $client[0];
}else{
    echo "aucun eleement selectionner";
}

?>
<?php
if($_POST){
    if(isset($_POST['nom']) && isset($_POST['cni'])){
        $id = $_POST['id_client'];
        $nom = $_POST['nom'];
        $cni = $_POST['cni'];
        $cni = $_POST['numero'];
        $cni = $_POST['prenom'];
        $cni = $_POST['adresse'];
        $sql = "UPDATE client SET nom = :nom, cni =:cni, numero =:numero, prenom =:prenom, adresse =:adresse WHERE id_client =:id_client";
        $statment = $connect->prepare($sql);
        $statment->bindValue(':id_client',$id, PDO::PARAM_INT);
        $statment->bindValue(':nom',$nom, PDO::PARAM_STR);
        $statment->bindValue(':cni',$cni, PDO::PARAM_STR);
        $statment->bindValue(':numero',$numero, PDO::PARAM_STR);
        $statment->bindValue(':prenom',$prenom, PDO::PARAM_STR);
        $statment->bindValue(':adresse',$adresse, PDO::PARAM_STR);
        $statment->execute();
        header('Location:index.php');
    }  
}
?>

<div class="col-md-9">
<h2 class="mt-3 text-center">GESTION DES CLIENTS</h2>   
<div class="container">
    <div class="card mt-5" style="margin-left: 15%;">
        <div class="card-header bg-primary">
            <h4 class="text-white">FORMULAIRES</h4>
        </div>
        <div class="card-body">
            <form action="" method="POST">
            <input type="text" value="<?=$client["id_client"]?>" hidden name="id_client">   
            <table class="table table-striped">
            <label for="nom">Nom</label>
            <input class="form-control" value="<?=$client["nom"]?>" name="nom" type="nom">
            <label for="cni">cni</label>
            <input class="form-control" name="cni" value="<?=$client["cni"]?>" type="cni">
            <label for="numero">numero</label>
            <input class="form-control" name="numero" value="<?=$client["numero"]?>" type="numero">
            <label for="prenom">prenom</label>
            <input class="form-control" name="prenom" value="<?=$client["prenom"]?>" type="prenom">
            <label for="adresse">adresse</label>
            <input class="form-control" name="adresse" value="<?=$client["adresse"]?>" type="adresse">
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