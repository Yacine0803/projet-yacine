<?php
include 'db.php';
// Récupération des produits avec le nom de leur catégorie
$produits = mysqli_query($conn, "SELECT p.*, c.name as cat_name FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YACINE STORE | Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fff5f7; scroll-behavior: smooth; }
        .serif { font-family: 'Playfair Display', serif; }
        .pink-gradient { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
        .glass { background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(251, 207, 232, 0.5); }
        .product-card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .product-card:hover { transform: translateY(-12px); box-shadow: 0 20px 40px rgba(244, 114, 182, 0.15); }
        .btn-luxury { transition: all 0.3s ease; }
        .btn-luxury:hover { transform: scale(1.05); box-shadow: 0 10px 20px rgba(219, 39, 119, 0.2); }
    </style>
</head>
<body>

    <nav class="sticky top-0 z-50 glass">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="serif text-3xl font-bold text-pink-600 italic tracking-tighter">Yacine.</div>
            
            <div class="flex items-center gap-6">
                <a href="login.php" class="text-[11px] font-bold uppercase tracking-[0.2em] text-pink-500 hover:text-pink-700 transition-colors">
                    Connexion
                </a>
                <a href="register.php" class="pink-gradient text-white px-7 py-3 rounded-full text-[11px] font-bold uppercase tracking-[0.15em] shadow-lg btn-luxury">
                    Rejoindre
                </a>
            </div>
        </div>
    </nav>

    <header class="text-center py-28 px-4">
        <span class="text-pink-400 text-[10px] font-black uppercase tracking-[0.6em] mb-4 block">Exclusivité 2026</span>
        <h1 class="serif text-6xl md:text-8xl text-pink-900 mb-6 italic leading-tight">La Collection</h1>
        <p class="text-gray-400 max-w-lg mx-auto font-light italic text-sm md:text-base">
            Plongez dans un univers de raffinement où chaque pièce raconte une histoire d'élégance.
        </p>
    </header>

    <main class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 pb-32">
        <?php while($p = mysqli_fetch_assoc($produits)): ?>
        <div class="product-card bg-white rounded-[3.5rem] p-10 border border-pink-50 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-8">
                    <span class="bg-pink-50 text-[10px] font-bold text-pink-400 uppercase tracking-widest px-5 py-2 rounded-full">
                        <?= htmlspecialchars($p['cat_name'] ?? 'Essentiel') ?>
                    </span>
                    <button class="text-pink-100 hover:text-pink-400 transition-colors">
                        <i class="fas fa-heart text-xl"></i>
                    </button>
                </div>
                
                <h3 class="serif text-3xl text-gray-800 mb-4 leading-snug"><?= htmlspecialchars($p['name']) ?></h3>
            </div>
            
            <div class="flex justify-between items-end mt-12 pt-6 border-t border-pink-50">
                <div>
                    <p class="text-[9px] font-bold text-gray-300 uppercase tracking-widest mb-1">Prix</p>
                    <p class="text-3xl font-light text-pink-500 italic">
                        <?= number_format($p['prix'], 0, ',', ' ') ?> <small class="text-xs uppercase not-italic font-bold">F</small>
                    </p>
                </div>
                <a href="login.php" class="w-14 h-14 pink-gradient text-white rounded-2xl flex items-center justify-center shadow-lg btn-luxury">
                    <i class="fas fa-shopping-bag"></i>
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </main>

    <footer class="bg-white py-24 rounded-t-[5rem] text-center border-t border-pink-100 shadow-[0_-20px_50px_rgba(244,114,182,0.05)]">
        <div class="serif text-4xl text-pink-900 mb-4 italic">Devenez membre Yacine.</div>
        <p class="text-gray-400 text-sm mb-12 font-light">Profitez d'offres exclusives et d'un accès prioritaire à nos nouveautés.</p>
        
        <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
            <a href="register.php" class="pink-gradient text-white px-14 py-5 rounded-full text-[11px] font-bold uppercase tracking-[0.2em] shadow-xl btn-luxury w-64 sm:w-auto">
                Créer mon compte
            </a>
            <a href="login.php" class="border-2 border-pink-100 text-pink-500 px-14 py-5 rounded-full text-[11px] font-bold uppercase tracking-[0.2em] hover:bg-pink-50 transition-all w-64 sm:w-auto">
                Déjà inscrit ?
            </a>
        </div>
        
        <div class="mt-24 space-y-4">
            <div class="flex justify-center gap-8 text-pink-200 text-xl">
                <i class="fab fa-instagram hover:text-pink-500 cursor-pointer transition-colors"></i>
                <i class="fab fa-pinterest hover:text-pink-500 cursor-pointer transition-colors"></i>
                <i class="fab fa-facebook-f hover:text-pink-500 cursor-pointer transition-colors"></i>
            </div>
            <p class="text-[10px] text-gray-300 font-bold uppercase tracking-[0.5em]">Yacine Store &copy; 2026 — Sénégal</p>
        </div>
    </footer>

</body>
</html>