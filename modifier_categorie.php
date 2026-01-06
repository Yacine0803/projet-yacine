<?php
session_start();
include 'db.php';

// Sécurité Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    mysqli_query($conn, "UPDATE categories SET name='$name' WHERE id=$id");
    header("Location: dashboard.php?msg=cat_updated");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM categories WHERE id=$id");
$cat = mysqli_fetch_assoc($res);

// Si la catégorie n'existe pas
if (!$cat) { header("Location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Catégorie | YACINE STORE</title>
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
                <p class="text-[10px] font-black text-pink-300 uppercase tracking-widest mb-4">Gestion</p>
                <a href="dashboard.php" class="flex items-center gap-4 text-pink-900 font-semibold hover:translate-x-2 transition-transform">
                    <i class="fas fa-arrow-left text-xs"></i> Retour Dashboard
                </a>
            </nav>
        </div>
        <div class="pt-10 border-t border-pink-100 text-center">
             <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Édition ID #<?= $id ?></p>
        </div>
    </aside>

    <main class="flex-1 p-8 md:p-16 flex items-center justify-center">
        <div class="w-full max-w-lg">
            <header class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-pink-50 text-pink-500 rounded-full mb-6">
                    <i class="fas fa-edit text-2xl"></i>
                </div>
                <h1 class="serif text-5xl text-gray-800 italic mb-3">Modifier le <span class="text-pink-500">Rayon</span></h1>
                <p class="text-gray-400 text-sm font-light italic">Ancien nom : "<?= htmlspecialchars($cat['name']) ?>"</p>
            </header>

            <form action="" method="POST" class="space-y-8">
                <div>
                    <label class="text-[10px] font-black text-pink-400 uppercase tracking-[0.2em] ml-6 mb-2 block">Nouveau nom de catégorie</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($cat['name']) ?>" 
                        class="input-soft w-full px-8 py-5 rounded-full text-sm font-medium text-gray-700" required autofocus>
                </div>

                <div class="pt-4 flex flex-col items-center gap-6">
                    <button type="submit" class="pink-gradient w-full py-5 rounded-full text-white font-bold uppercase text-[10px] tracking-[0.2em] shadow-xl hover:scale-105 transition-transform">
                        Appliquer les changements
                    </button>
                    <a href="dashboard.php" class="text-gray-300 text-[10px] font-bold uppercase tracking-widest hover:text-pink-400 transition-colors">
                        Abandonner
                    </a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>