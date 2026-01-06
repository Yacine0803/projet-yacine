<?php
session_start();
include 'db.php'; // Connexion via mysqli_connect

// Sécurité : Seul l'admin peut supprimer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { 
    exit("Accès refusé"); 
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // ÉTAPE 1 : Vérifier si la catégorie est vide
    $checkSql = "SELECT COUNT(*) as total FROM produits WHERE categorie_id = $id";
    $checkResult = mysqli_query($conn, $checkSql);
    $data = mysqli_fetch_assoc($checkResult);

    if ($data['total'] > 0) {
        // Bloquer la suppression si des produits existent
        header("Location: dashboard.php?error=cat_not_empty");
        exit();
    } else {
        // ÉTAPE 2 : Supprimer la catégorie
        $sql = "DELETE FROM categories WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php?msg=cat_deleted");
        } else {
            header("Location: dashboard.php?error=sql_error");
        }
    }
}
exit();