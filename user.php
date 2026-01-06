<?php
session_start();
include 'db.php';

// Sécurité : Si l'utilisateur n'est pas connecté, retour au login
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// Récupération des produits pour la vue client
$produits = mysqli_query($conn, "SELECT p.*, c.name as cat_name FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC");

// Gestion des messages de succès
$message = "";
if(isset($_GET['msg'])) {
    if($_GET['msg'] == 'added') $message = "Produit ajouté avec succès !";
    if($_GET['msg'] == 'cat_added') $message = "Catégorie créée avec succès !";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace | YACINE STORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fff; }
        .serif { font-family: 'Playfair Display', serif; }
        .pink-soft { background: #fff5f6; }
        .pink-gradient { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
    </style>
</head>
<body class="flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-80 bg-rose-50 p-10 flex flex-col justify-between border-r border-pink-100">
        <div>
            <div class="serif text-4xl text-pink-600 mb-16 italic font-bold">Yacine.</div>
            <nav class="space-y-6">
                <p class="text-[10px] font-black text-pink-300 uppercase tracking-widest mb-4">Ma Gestion</p>
                
                <a href="user.php" class="flex items-center gap-4 text-pink-900 font-bold border-r-4 border-pink-500 pr-4">
                    <i class="fas fa-th-large text-xs"></i> Boutique
                </a>

                <a href="ajouter_produit_user.php" class="flex items-center gap-4 text-pink-500 font-medium hover:translate-x-2 transition-transform">
                    <span class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-xs shadow-sm"><i class="fas fa-plus"></i></span>
                    Ajouter Produit
                </a>

                <a href="ajouter_categorie_user.php" class="flex items-center gap-4 text-pink-500 font-medium hover:translate-x-2 transition-transform">
                    <span class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-xs shadow-sm"><i class="fas fa-tags"></i></span>
                    Ajouter Catégorie
                </a>
            </nav>
        </div>
        
        <div class="pt-10 border-t border-pink-100">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Session Client</p>
            <p class="text-xs font-bold text-pink-900 mb-6 italic"><?= htmlspecialchars($_SESSION['username']) ?></p>
            <a href="logout.php" class="inline-block w-full text-center bg-white border border-pink-100 py-3 rounded-full text-[10px] font-black uppercase text-pink-400 hover:bg-pink-500 hover:text-white transition-all tracking-widest">
                Déconnexion
            </a>
        </div>
    </aside>

    <main class="flex-1 p-8 md:p-16">
        <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h2 class="serif text-5xl text-gray-800 italic">La <span class="text-pink-500">Vitrine</span></h2>
                <p class="text-gray-400 text-sm mt-2">Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?>. Explorez ou enrichissez la collection.</p>
            </div>
            
            <?php if($message): ?>
                <div class="bg-green-50 text-green-600 px-6 py-3 rounded-full text-[10px] font-bold uppercase tracking-widest border border-green-100 animate-bounce">
                    <i class="fas fa-check-circle mr-2"></i> <?= $message ?>
                </div>
            <?php endif; ?>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <?php while($p = mysqli_fetch_assoc($produits)): ?>
            <div class="pink-soft rounded-[3rem] p-8 flex justify-between items-center group border border-transparent hover:border-pink-200 transition-all shadow-sm">
                <div>
                    <span class="text-[9px] font-bold text-pink-400 uppercase tracking-[0.2em] bg-white px-3 py-1 rounded-full">
                        <?= htmlspecialchars($p['cat_name'] ?? 'Collection') ?>
                    </span>
                    <h4 class="text-2xl font-bold text-gray-800 mt-4"><?= htmlspecialchars($p['name']) ?></h4>
                    <p class="text-2xl font-light text-pink-500 mt-1 italic"><?= number_format($p['prix'], 0, ',', ' ') ?> F</p>
                </div>
                
                <button class="w-14 h-14 pink-gradient text-white rounded-2xl flex items-center justify-center shadow-lg hover:scale-110 transition-transform active:scale-95">
                    <i class="fas fa-shopping-bag"></i>
                </button>
            </div>
            <?php endwhile; ?>
        </div>
    </main>

</body>
</html>