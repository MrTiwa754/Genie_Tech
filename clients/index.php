<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../connexion.php");
?>

<?php
$sql = "SELECT * FROM client";
$statment = $connect->prepare($sql);
$statment->execute();
$client = $statment->fetchAll(PDO::FETCH_ASSOC);
// var_dump($client); 
?>

    <div class="col-md-9">
    <h2 class="mt-3 text-center">GESTION DES CLIENTS</h2>   
<div class="container">
    <div class="card mt-5" style="margin-left: 15%;">
        <div class="card-header bg-primary">
            <h4 class="text-white">Liste des client</h4>
        </div>
        <div class="card-body">

        <a href="create.php"><button class="btn btn-success float-end">Ajouter</button></a>
            <table class="table table-striped">
            <thead>
                <tr class="bg-dark text-white text-center">
                <!-- <th scope="col">#</th> -->
                <th scope="col">Nom</th>
                 <th scope="col">cni</th>
                 <th scope="col">numero</th>
                 <th scope="col">prenom</th>
                 <th scope="col">adresse</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            
            <tbody>

            <?php
            foreach($client as $item){
                ?>
                <tr class="text-center">
                <!-- <th scope="row"><?=$item["id_client"]?></th> -->
                <td><?=$item["nom"]?></td>
                <td><?=$item["cni"]?></td>
                <td><?=$item["numero"]?></td>
                <td><?=$item["prenom"]?></td>
                <td><?=$item["adresse"]?></td>

  
                <td>
                    <a href="show.php?id=<?=$item["id_client"]?>" class="btn btn-primary">detail</a>
                    <a href="edit.php?id=<?=$item["id_client"]?>" class="btn btn-info">modif</a>
                    <a href="delete.php?id=<?=$item["id_client"]?>" class="btn btn-danger">supp</a>
                </td>
            </tr>

                <?php
                    }
                ?>
            </tbody>
            </table>
        </div>
    </div>     
</div>

    </div>



</div>
<?php
include("../layouts/footer.php");
?>