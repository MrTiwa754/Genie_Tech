<?php
// config/db.php

$host = 'localhost';       // hôte de la base
$db   = 'genie_tech';      // nom de la base
$user = 'root';            // utilisateur MySQL (par défaut root sous XAMPP)
$pass = '';                // mot de passe MySQL (vide sous XAMPP)

try {
    // Connexion PDO
    $connect = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // Activation des erreurs PDO
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Mode de récupération par défaut : tableau associatif
    $connect->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
