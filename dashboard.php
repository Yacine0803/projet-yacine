<?php
session_start();
include 'db.php';

// Récupération des produits et des utilisateurs
$resProd = mysqli_query($conn, "SELECT p.*, c.name as cat_name FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC");
$resUser = mysqli_query($conn, "SELECT * FROM utilisateur");

// Message de succès après action
$msg = isset($_GET['msg']) ? $_GET['msg'] : "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yacine Store | Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #fff; font-family: 'Poppins', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .sidebar { background: #fff5f7; border-right: 1px solid #fce7f3; }
        .btn-action { transition: all 0.3s ease; }
        .btn-action:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-80 sidebar p-10 flex flex-col justify-between">
        <div>
            <div class="serif text-4xl font-bold text-pink-600 mb-20 italic">Yacine.</div>
            <nav class="space-y-8">
                <p class="text-[10px] font-black text-pink-300 uppercase tracking-widest mb-4">Gestion</p>
                <a href="dashboard.php" class="flex items-center gap-4 text-pink-900 font-bold border-r-4 border-pink-500 pr-4">
                    <i class="fas fa-chart-line text-xs"></i> Tableau de bord
                </a>
                <a href="ajouter_produit.php" class="flex items-center gap-4 text-pink-400 hover:text-pink-600 font-medium transition-all">
                    <i class="fas fa-plus-circle text-xs"></i> Nouveau Produit
                </a>
                <a href="ajouter_categorie.php" class="flex items-center gap-4 text-pink-400 hover:text-pink-600 font-medium transition-all">
                    <i class="fas fa-tags text-xs"></i> Catégories
                </a>
            </nav>
        </div>
        
        <div class="pt-10 border-t border-pink-100">
            <a href="logout.php" class="block w-full bg-white text-pink-500 text-center py-4 rounded-full font-bold shadow-sm border border-pink-50 hover:bg-pink-500 hover:text-white transition-all text-xs uppercase tracking-widest">
                Déconnexion
            </a>
        </div>
    </aside>

    <main class="flex-1 p-8 md:p-16">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-16 gap-6">
            <div>
                <h1 class="serif text-5xl text-gray-800 italic">Bienvenue, <span class="text-pink-500 font-bold"><?= $_SESSION['username'] ?></span></h1>
                <p class="text-gray-400 text-sm mt-2">Gestionnaire de stock Yacine Store</p>
            </div>
            
            <div class="bg-pink-50 px-8 py-4 rounded-[2rem] border border-pink-100">
                <p class="text-3xl font-light text-pink-600 italic"><?= mysqli_num_rows($resProd) ?></p>
                <p class="text-[9px] text-pink-300 font-bold uppercase tracking-widest">Articles en ligne</p>
            </div>
        </header>

        <section class="bg-white rounded-[3rem]">
            <div class="flex justify-between items-center mb-10">
                <h2 class="serif text-3xl text-pink-900 italic">Inventaire des Produits</h2>
                <?php if($msg): ?>
                    <span class="bg-green-100 text-green-600 text-[10px] font-bold px-4 py-2 rounded-full uppercase">Action réussie !</span>
                <?php endif; ?>
            </div>

            <div class="space-y-4">
                <?php while($p = mysqli_fetch_assoc($resProd)): ?>
                <div class="bg-white p-6 rounded-full flex flex-wrap justify-between items-center shadow-sm border border-pink-50 hover:shadow-md transition-all">
                    <div class="flex items-center gap-6 min-w-[250px]">
                        <div class="w-12 h-12 bg-pink-50 rounded-full flex items-center justify-center text-pink-400 italic font-bold shadow-inner">Y</div>
                        <div>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($p['name']) ?></p>
                            <p class="text-[9px] text-pink-400 font-black uppercase tracking-tighter"><?= htmlspecialchars($p['cat_name'] ?? 'SANS CATÉGORIE') ?></p>
                        </div>
                    </div>

                    <div class="px-6">
                        <span class="font-light text-2xl text-pink-600 italic"><?= number_format($p['prix'], 0, ',', ' ') ?> <small class="text-[10px] uppercase not-italic font-bold">F</small></span>
                    </div>

                    <div class="flex items-center gap-3 pr-2">
                        <a href="modifier_produit.php?id=<?= $p['id'] ?>" class="btn-action flex items-center gap-2 bg-pink-50 text-pink-600 px-6 py-3 rounded-full text-[10px] font-bold uppercase tracking-widest hover:bg-pink-500 hover:text-white">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        
                        <a href="supprimer_produit.php?id=<?= $p['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet article ?')" class="btn-action flex items-center gap-2 bg-red-50 text-red-400 px-6 py-3 rounded-full text-[10px] font-bold uppercase tracking-widest hover:bg-red-500 hover:text-white">
                            <i class="fas fa-trash-alt"></i> Supprimer
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>

</body>
</html>