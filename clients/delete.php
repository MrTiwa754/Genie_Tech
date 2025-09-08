<?php
include("../config/db.php");

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM utilisateurs WHERE id=:id";
$stmt = $connect->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

header("Location: index.php");
exit();
