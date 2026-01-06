<?php
session_start();
include 'db.php';


$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $prix = $_POST['prix'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $qte = intval($_POST['quantite']);
    $cat = intval($_POST['categorie_id']);

    $sql = "UPDATE produits SET name='$name', prix='$prix', description='$desc', 
            quantite='$qte', categorie_id='$cat' WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?msg=updated");
        exit();
    }
}

// Récupération des données actuelles du produit
$res = mysqli_query($conn, "SELECT * FROM produits WHERE id=$id");
$prod = mysqli_fetch_assoc($res);

// Récupération des catégories pour le menu déroulant
$cats = mysqli_query($conn, "SELECT * FROM categories");

// Si le produit n'existe pas, retour au dashboard
if (!$prod) { header("Location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier <?= htmlspecialchars($prod['name']) ?> | YACINE STORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fff; }
        .serif { font-family: 'Playfair Display', serif; }
        .pink-gradient { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
        .input-soft { background: #fff5f7; border: 1px solid #fce7f3; transition: all 0.3s ease; }
        .input-soft:focus { border-color: #f472b6; outline: none; background: white; box-shadow: 0 0 15px rgba(244, 114, 182, 0.1); }
        .sidebar { background: #fff5f7; border-right: 1px solid #fce7f3; }
    </style>
</head>
<body class="flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-80 sidebar p-10 flex flex-col justify-between">
        <div>
            <div class="serif text-4xl text-pink-600 mb-16 italic font-bold">Yacine.</div>
            <nav class="space-y-6">
                <p class="text-[10px] font-black text-pink-300 uppercase tracking-widest mb-4">Actions</p>
                <a href="dashboard.php" class="flex items-center gap-4 text-pink-900 font-semibold hover:translate-x-2 transition-transform">
                    <i class="fas fa-chevron-left text-xs"></i> Retour Dashboard
                </a>
            </nav>
        </div>
        <div class="pt-10 border-t border-pink-100">
             <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-2">ID Produit : #<?= $id ?></p>
        </div>
    </aside>

    <main class="flex-1 p-8 md:p-16 bg-white">
        <div class="max-w-3xl">
            <header class="mb-12">
                <h1 class="serif text-5xl text-gray-800 italic mb-2">Éditer l' <span class="text-pink-500">Article</span></h1>
                <p class="text-gray-400 text-sm italic">Mise à jour de : <strong><?= htmlspecialchars($prod['name']) ?></strong></p>
            </header>

            <form action="" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black text-pink-400 uppercase tracking-widest ml-5 mb-2 block">Nom du produit</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($prod['name']) ?>" 
                            class="input-soft w-full px-6 py-4 rounded-full text-sm font-semibold" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-pink-400 uppercase tracking-widest ml-5 mb-2 block">Prix actuel (F)</label>
                        <input type="number" name="prix" value="<?= $prod['prix'] ?>" 
                            class="input-soft w-full px-6 py-4 rounded-full text-sm font-semibold" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-pink-400 uppercase tracking-widest ml-5 mb-2 block">Stock disponible</label>
                        <input type="number" name="quantite" value="<?= $prod['quantite'] ?>" 
                            class="input-soft w-full px-6 py-4 rounded-full text-sm font-semibold" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black text-pink-400 uppercase tracking-widest ml-5 mb-2 block">Catégorie</label>
                        <select name="categorie_id" class="input-soft w-full px-6 py-4 rounded-full text-sm appearance-none cursor-pointer" required>
                            <?php while($c = mysqli_fetch_assoc($cats)): ?>
                                <option value="<?= $c['id'] ?>" <?= ($c['id'] == $prod['categorie_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black text-pink-400 uppercase tracking-widest ml-5 mb-2 block">Description</label>
                        <textarea name="description" rows="4" 
                            class="input-soft w-full px-8 py-6 rounded-[2.5rem] text-sm"><?= htmlspecialchars($prod['description']) ?></textarea>
                    </div>
                </div>

                <div class="pt-10 flex items-center gap-8">
                    <button type="submit" class="pink-gradient text-white px-14 py-5 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] shadow-xl hover:scale-105 transition-all">
                        Enregistrer les modifications
                    </button>
                    <a href="dashboard.php" class="text-gray-300 text-[10px] font-bold uppercase tracking-widest hover:text-pink-400 transition-colors">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>