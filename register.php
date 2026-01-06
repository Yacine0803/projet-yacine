<?php
include 'db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Logique de rôle
    $role_saisi = $_POST['role']; // 'admin' ou 'client'
    $admin_code = $_POST['admin_code'] ?? '';
    $final_role = 'client'; // Par défaut

    if ($role_saisi === 'admin') {
        if ($admin_code === 'ADMIN123') {
            $final_role = 'admin';
        } else {
            $msg = "Code secret Admin incorrect. Inscription annulée.";
        }
    }

    if (empty($msg)) {
        $check = mysqli_query($conn, "SELECT id FROM utilisateur WHERE username='$username' OR email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $msg = "Ce nom d'utilisateur ou cet email est déjà utilisé.";
        } else {
            $sql = "INSERT INTO utilisateur (username, email, password, role) VALUES ('$username', '$email', '$password', '$final_role')";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php?registered=success");
                exit();
            } else {
                $msg = "Une erreur est survenue lors de l'insertion.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | YACINE STORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #fff5f7 0%, #fce7f3 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .serif { font-family: 'Playfair Display', serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 4rem; box-shadow: 0 25px 50px -12px rgba(244, 114, 182, 0.15); }
        .input-field { background: rgba(255, 255, 255, 0.6); border: 1px solid #fce7f3; transition: all 0.3s ease; }
        .input-field:focus { border-color: #f472b6; background: white; outline: none; box-shadow: 0 0 15px rgba(244, 114, 182, 0.1); }
        .btn-pink { background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); }
        #admin_secret_area { display: none; } /* Masqué par défaut */
    </style>
</head>
<body>

    <div class="w-full max-w-md p-4">
        <div class="glass-card p-10 md:p-14">
            <div class="text-center mb-8">
                <a href="index.php" class="serif text-4xl text-pink-600 mb-2 block italic font-bold">Yacine.</a>
                <p class="text-pink-300 text-[10px] uppercase tracking-[0.4em] font-bold">Rejoindre l'expérience</p>
            </div>

            <?php if($msg): ?>
                <div class="bg-red-50 text-red-400 text-[11px] font-bold text-center p-3 rounded-2xl mb-6 border border-red-100">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= $msg ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="text-[9px] font-black uppercase text-pink-400 tracking-widest ml-5 mb-1 block">Rôle</label>
                    <select name="role" id="roleSelect" onchange="toggleAdminField()" class="input-field w-full px-7 py-4 rounded-full text-sm text-gray-700 appearance-none cursor-pointer">
                        <option value="client">Client (Boutique)</option>
                        <option value="admin">Administrateur (Gestion)</option>
                    </select>
                </div>

                <div id="admin_secret_area" class="animate-pulse">
                    <label class="text-[9px] font-black uppercase text-pink-600 tracking-widest ml-5 mb-1 block">Code Secret Admin</label>
                    <input type="password" name="admin_code" placeholder="Saisir le code secret" 
                        class="input-field w-full px-7 py-4 rounded-full text-sm border-pink-300">
                </div>

                <div>
                    <label class="text-[9px] font-black uppercase text-pink-400 tracking-widest ml-5 mb-1 block">Nom d'utilisateur</label>
                    <input type="text" name="username" class="input-field w-full px-7 py-4 rounded-full text-sm" required>
                </div>

                <div>
                    <label class="text-[9px] font-black uppercase text-pink-400 tracking-widest ml-5 mb-1 block">Email</label>
                    <input type="email" name="email" class="input-field w-full px-7 py-4 rounded-full text-sm" required>
                </div>

                <div>
                    <label class="text-[9px] font-black uppercase text-pink-400 tracking-widest ml-5 mb-1 block">Mot de passe</label>
                    <input type="password" name="password" class="input-field w-full px-7 py-4 rounded-full text-sm" required>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn-pink w-full py-5 rounded-full text-white font-bold uppercase text-[10px] tracking-[0.2em] shadow-lg hover:scale-105 transition-transform">
                        Créer mon compte
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center border-t border-pink-50 pt-6">
                <a href="login.php" class="text-pink-500 font-black text-xs uppercase tracking-widest hover:text-pink-700 transition-colors">
                    Déjà inscrit ? Se connecter
                </a>
            </div>
        </div>
    </div>

    <script>
        function toggleAdminField() {
            const role = document.getElementById('roleSelect').value;
            const adminArea = document.getElementById('admin_secret_area');
            if(role === 'admin') {
                adminArea.style.display = 'block';
            } else {
                adminArea.style.display = 'none';
            }
        }
    </script>

</body>
</html>