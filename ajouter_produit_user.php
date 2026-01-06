<?php
session_start();
include 'db.php';

// Sécurité : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];

    $sql = "INSERT INTO produits (name, description, prix, quantite, categorie_id) 
            VALUES ('$name', '$description', '$prix', '$quantite', '$categorie_id')";

    if (mysqli_query($conn, $sql)) {
        header("Location: user.php?msg=added");
        exit();
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposer un Produit | YACINE STORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fff; }
        .serif { font-family: 'Playfair Display', serif; }
        .pink-gradient { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
        .input-soft { background: #fff5f7; border: 1px solid #fce7f3; transition: all 0.3s ease; }
        .input-soft:focus { border-color: #f472b6; outline: none; background: white; }
    </style>
</head>
<body class="bg-white">

    <nav class="p-6 border-b border-pink-50 flex justify-between items-center max-w-7xl mx-auto">
        <a href="user.php" class="serif text-3xl text-pink-600 italic font-bold">Yacine.</a>
        <a href="user.php" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-pink-500">
            <i class="fas fa-times mr-2"></i> Annuler
        </a>
    </nav>

    <main class="max-w-2xl mx-auto p-8 md:py-16">
        <header class="mb-12 text-center">
            <h1 class="serif text-5xl text-gray-800 italic mb-2">Nouvel <span class="text-pink-500">Article</span></h1>
            <p class="text-gray-400 text-sm">Remplissez les détails pour ajouter un produit à la boutique.</p>
        </header>

        <form action="" method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Nom de l'article</label>
                    <input type="text" name="name" class="input-soft w-full px-6 py-4 rounded-full text-sm" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Prix (F)</label>
                    <input type="number" name="prix" class="input-soft w-full px-6 py-4 rounded-full text-sm" required>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Quantité</label>
                    <input type="number" name="quantite" class="input-soft w-full px-6 py-4 rounded-full text-sm" required>
                </div>
                <div class="md:col-span-2">
                    <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Catégorie</label>
                    <select name="categorie_id" class="input-soft w-full px-6 py-4 rounded-full text-sm appearance-none" required>
                        <option value="">Choisir...</option>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Description</label>
                    <textarea name="description" rows="3" class="input-soft w-full px-6 py-5 rounded-[2rem] text-sm"></textarea>
                </div>
            </div>

            <div class="pt-8">
                <button type="submit" class="pink-gradient w-full text-white py-5 rounded-full text-[11px] font-bold uppercase tracking-[0.2em] shadow-xl hover:scale-[1.02] transition-transform">
                    Publier l'article
                </button>
            </div>
        </form>
    </main>
</body>
</html>