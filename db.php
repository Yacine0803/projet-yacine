<?php
$conn = mysqli_connect("localhost", "root", "", "gestion_produit");
if (!$conn) { die("Erreur de connexion : " . mysqli_connect_error()); }
?>