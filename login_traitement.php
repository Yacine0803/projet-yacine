<?php
session_start();
include 'db.php'; // Connexion à la base gestion_produit

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Protection contre les injections SQL
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Recherche de l'utilisateur dans la table 'utilisateur'
    $sql = "SELECT * FROM utilisateur WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    // Vérification du mot de passe haché
    if ($user && password_verify($password, $user['password'])) {
        // Stockage des informations en session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirection conditionnelle selon le rôle
        if ($_SESSION['role'] === 'admin') {
            header("Location: dashboard.php");
        } else {
            // Redirige vers user.php (votre page rose poudré)
            header("Location: user.php");
        }
        exit();
    } else {
        // Redirection avec erreur si les identifiants sont faux
        header("Location: index.php?error=1");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>