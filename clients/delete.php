<?php
include("../layouts/header.php");
include("../layouts/sidebar.php");
include("../connexion.php");
?>

<?php
if($_GET['id']){
    $id = $_GET['id'];
    $sql = "DELETE FROM client WHERE id_client = :id";
    $statment = $connect->prepare($sql);
    $statment->bindValue(':id', $id, PDO::PARAM_INT);
    $statment->execute();
    header('Location: index.php');
}else{
    echo "aucun element selectionner";
}
?>

<?php
include("../layouts/footer.php");
?>