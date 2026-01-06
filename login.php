<?php
session_start();
include 'db.php';

// Si l'utilisateur est déjà connecté, on le redirige vers sa page respective
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: user.php");
    }
    exit();
}

$error = "";
if (isset($_GET['error'])) {
    $error = "Identifiants incorrects. Veuillez réessayer.";
}
if (isset($_GET['registered'])) {
    $success = "Inscription réussie ! Connectez-vous.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | YACINE STORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(135deg, #fff5f7 0%, #fce7f3 100%); 
            min-height: 100vh;
        }
        .serif { font-family: 'Playfair Display', serif; }
        .glass { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(15px); 
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .pink-gradient { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
        .input-focus:focus {
            border-color: #f472b6;
            box-shadow: 0 0 15px rgba(244, 114, 182, 0.1);
        }
    </style>
</head>
<body class="flex items-center justify-center p-6">

    <div class="glass w-full max-w-md p-10 md:p-14 rounded-[4rem] shadow-2xl relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-pink-100 rounded-full opacity-50"></div>
        
        <div class="text-center mb-10 relative">
            <a href="index.php" class="serif text-4xl text-pink-600 mb-2 block italic font-bold">Yacine.</a>
            <p class="text-pink-300 text-[10px] uppercase tracking-[0.4em] font-bold">Espace Membre</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-400 text-[11px] font-bold text-center p-3 rounded-2xl mb-6 border border-red-100">
                <i class="fas fa-exclamation-circle mr-2"></i><?= $error ?>
            </div>
        <?php endif; ?>

        <?php if(isset($success)): ?>
            <div class="bg-green-50 text-green-500 text-[11px] font-bold text-center p-3 rounded-2xl mb-6 border border-green-100">
                <i class="fas fa-check-circle mr-2"></i><?= $success ?>
            </div>
        <?php endif; ?>

        <form action="login_traitement.php" method="POST" class="space-y-6">
            <div class="relative">
                <label class="text-[9px] font-black uppercase text-pink-400 tracking-widest ml-5 mb-1 block">Utilisateur</label>
                <input type="text" name="username" placeholder="Votre nom" 
                    class="w-full px-7 py-4 rounded-full border border-pink-50 bg-white/50 text-sm focus:outline-none input-focus transition-all" required>
            </div>

            <div class="relative">
                <label class="text-[9px] font-black uppercase text-pink-400 tracking-widest ml-5 mb-1 block">Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" 
                    class="w-full px-7 py-4 rounded-full border border-pink-50 bg-white/50 text-sm focus:outline-none input-focus transition-all" required>
            </div>

            <div class="pt-4">
                <button type="submit" class="pink-gradient w-full py-5 rounded-full text-white font-bold uppercase text-[10px] tracking-[0.2em] shadow-lg hover:scale-105 transition-transform active:scale-95">
                    Se Connecter
                </button>
            </div>
        </form>

        <div class="mt-12 text-center border-t border-pink-50 pt-8">
            <p class="text-gray-400 text-[11px] mb-2">Pas encore de compte ?</p>
            <a href="register.php" class="text-pink-500 font-black text-xs uppercase tracking-widest hover:text-pink-700 transition-colors">
                Créer un compte
            </a>
            <div class="mt-6">
                <a href="index.php" class="text-gray-300 text-[9px] uppercase tracking-widest hover:text-pink-300">
                    <i class="fas fa-arrow-left mr-1"></i> Retour à la boutique
                </a>
            </div>
        </div>
    </div>

</body>
</html>