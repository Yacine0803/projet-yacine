<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];

    $sql = "INSERT INTO produits (name, description, prix, quantite, categorie_id) 
            VALUES ('$name', '$description', '$prix', '$quantite', '$categorie_id')";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?msg=added");
        exit();
    } else {
        $error = "Erreur : " . mysqli_error($conn);
    }
}

// Récupérer les catégories pour le menu déroulant
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Produit | YACINE STORE</title>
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
<body class="flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-80 bg-rose-50 p-10 flex flex-col justify-between border-r border-pink-100">
        <div>
            <div class="serif text-4xl text-pink-600 mb-16 italic font-bold">Yacine.</div>
            <nav class="space-y-6">
                <p class="text-[10px] font-black text-pink-300 uppercase tracking-widest mb-4">Navigation</p>
                <a href="dashboard.php" class="flex items-center gap-4 text-pink-900 font-semibold hover:translate-x-2 transition-transform">
                    <i class="fas fa-th-large text-xs"></i> Tableau de bord
                </a>
                <a href="user.php" class="flex items-center gap-4 text-pink-400 font-medium hover:text-pink-600 transition-colors">
                    <i class="fas fa-eye text-xs"></i> Voir la boutique
                </a>
            </nav>
        </div>
        <div class="pt-10 border-t border-pink-100">
            <a href="logout.php" class="text-[10px] font-black uppercase text-pink-400 hover:text-pink-600 tracking-widest">
                <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
            </a>
        </div>
    </aside>

    <main class="flex-1 p-8 md:p-16 bg-white">
        <div class="max-w-2xl">
            <header class="mb-12">
                <h1 class="serif text-5xl text-gray-800 italic mb-2">Nouveau <span class="text-pink-500">Produit</span></h1>
                <p class="text-gray-400 text-sm italic">Ajoutez une pièce d'exception à votre collection.</p>
            </header>

            <?php if(isset($error)): ?>
                <div class="bg-red-50 text-red-500 p-4 rounded-2xl mb-8 text-xs font-bold border border-red-100">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Nom de l'article</label>
                        <input type="text" name="name" placeholder="ex: Robe de Soie Nacrée" class="input-soft w-full px-6 py-4 rounded-full text-sm" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Prix (FCFA)</label>
                        <input type="number" name="prix" placeholder="0.00" class="input-soft w-full px-6 py-4 rounded-full text-sm" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Stock initial</label>
                        <input type="number" name="quantite" placeholder="ex: 10" class="input-soft w-full px-6 py-4 rounded-full text-sm" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Rayon / Catégorie</label>
                        <select name="categorie_id" class="input-soft w-full px-6 py-4 rounded-full text-sm appearance-none" required>
                            <option value="">Sélectionnez une catégorie...</option>
                            <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-bold text-pink-400 uppercase tracking-widest ml-4 mb-2 block">Description détaillée</label>
                        <textarea name="description" rows="4" placeholder="Décrivez les détails de ce produit..." class="input-soft w-full px-6 py-5 rounded-[2rem] text-sm"></textarea>
                    </div>
                </div>

                <div class="pt-8 flex items-center gap-6">
                    <button type="submit" class="pink-gradient text-white px-12 py-5 rounded-full text-[11px] font-bold uppercase tracking-[0.2em] shadow-xl hover:scale-105 transition-transform">
                        Enregistrer le produit
                    </button>
                    <a href="dashboard.php" class="text-gray-300 text-[10px] font-bold uppercase tracking-widest hover:text-pink-400">Annuler</a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>