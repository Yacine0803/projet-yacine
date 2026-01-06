<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM produits WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?msg=deleted");
    } else {
        header("Location: dashboard.php?error=sql");
    }
}
exit();