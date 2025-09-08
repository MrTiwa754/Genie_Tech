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
    echo "aucun element selectionner";
}

?>

<div class="col-md-9">
<h2 class="mt-3 text-center">GESTION DES CLIENTS</h2>   
<div class="container">
    <div class="card mt-5" style="margin-left: 15%;">
        <div class="card-header bg-primary">
            <h4 class="text-white">Liste des clients</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <h5 class="col-md-4"><b>Nom : </b></h5>
                <h5 class="col-md-8"><?=$client["nom"]?></h5>
                <hr>
                <h5 class="col-md-4"><b>cni : </b></h5>
                <h5 class="col-md-8"><?=$client["cni"]?></h5>
                <hr>
                <h5 class="col-md-4"><b>numero : </b></h5>
                <h5 class="col-md-8"><?=$client["numero"]?></h5>
                <hr>
                <h5 class="col-md-4"><b>prenom : </b></h5>
                <h5 class="col-md-8"><?=$client["prenom"]?></h5>
                <hr>
                <h5 class="col-md-4"><b>adresse : </b></h5>
                <h5 class="col-md-8"><?=$client["adresse"]?></h5>
            </div>
        </div>
    </div>     
</div>  
</div>

<?php
include("../layouts/footer.php");
?>