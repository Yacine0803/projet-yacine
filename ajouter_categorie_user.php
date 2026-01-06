<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $sql = "INSERT INTO categories (name) VALUES ('$name')";
    if (mysqli_query($conn, $sql)) {
        header("Location: user.php?msg=cat_added");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Catégorie | YACINE STORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fff5f7; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .serif { font-family: 'Playfair Display', serif; }
        .pink-gradient { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
        .card { background: white; border-radius: 4rem; padding: 4rem; box-shadow: 0 25px 50px -12px rgba(244, 114, 182, 0.15); width: 100%; max-width: 500px; }
    </style>
</head>
<body>

    <div class="card text-center">
        <header class="mb-10">
            <a href="user.php" class="serif text-3xl text-pink-600 italic font-bold block mb-6">Yacine.</a>
            <h2 class="serif text-4xl text-gray-800 italic">Nouveau <span class="text-pink-500">Rayon</span></h2>
        </header>

        <form action="" method="POST" class="space-y-8">
            <div class="text-left">
                <label class="text-[10px] font-black text-pink-400 uppercase tracking-[0.2em] ml-6 mb-2 block">Nom de la catégorie</label>
                <input type="text" name="name" placeholder="ex: Parfums" 
                    class="w-full px-8 py-5 rounded-full bg-pink-50 border border-pink-100 text-sm focus:outline-none focus:border-pink-400 transition-all" required autofocus>
            </div>

            <div class="space-y-4">
                <button type="submit" class="pink-gradient w-full py-5 rounded-full text-white font-bold uppercase text-[10px] tracking-[0.2em] shadow-lg hover:scale-105 transition-transform">
                    Enregistrer
                </button>
                <a href="user.php" class="block text-gray-300 text-[10px] font-bold uppercase tracking-widest hover:text-pink-400 transition-colors">
                    Retour à la boutique
                </a>
            </div>
        </form>
    </div>

</body>
</html>