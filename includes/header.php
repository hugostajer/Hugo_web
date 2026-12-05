<?php
// Pokud session ještě neběží, zapneme ji. To musí být na 1. řádku!
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hugísek Web</title>
    
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

    <header>
        <nav>
            <div class="logo">HUGÍSEK</div>
            <ul>
                <li><a href="index.php">Domů</a></li>
                <li><a href="omne.php">O mně</a></li>
                <li><a href="projekty.php">Projekty</a></li>

                <li class="dropdown-obal">
                    <a href="kviz.php" class="hlavni-tlacitko">Vlajky Kvíz 🚩 <span style="font-size: 0.8em;">▼</span></a>
                    <div class="rozbalovaci-obsah">
                        <a href="kviz.php">🎮 Hrát hru</a>
                        <a href="statistiky.php">📊 Moje statistiky</a>
                        <a href="zebricek.php">🏆 Síň slávy</a>
                    </div>
                </li>
                
                <li><a href="kontakt.php">Kontakt</a></li>

                <?php
                // --- KONTROLA ADMINA ---
                if (isset($_SESSION['user_id'])) {
                    include_once 'includes/db.php';
                    $uid = $_SESSION['user_id'];
                    
                    // Zjistíme roli
                    $sql_admin = "SELECT role FROM uzivatele WHERE id = $uid";
                    $result_admin = $conn->query($sql_admin);
                    if ($result_admin && $result_admin->num_rows > 0) {
                        $role_data = $result_admin->fetch_assoc();
                        if ($role_data['role'] === 'admin') {
                            echo '<li><a href="admin.php" style="color: #ff4444; font-weight: bold;">👮‍♂️ ADMIN</a></li>';
                        }
                    }
                }
                ?>

                <?php if (isset($_SESSION['user_name'])): ?>
                    
                    <?php
                    // Zjistíme aktuální fotku z databáze
                    $avatar_img = 'default.png'; // Výchozí fotka
                    
                    if (isset($_SESSION['user_id'])) {
                        // DB už máme načtenou z admin kontroly výše, nebo ji načteme teď
                        include_once 'includes/db.php';
                        $uid_header = $_SESSION['user_id'];
                        $sql_av = "SELECT avatar FROM uzivatele WHERE id = $uid_header";
                        $res_av = $conn->query($sql_av);
                        
                        if ($res_av && $res_av->num_rows > 0) {
                            $radek_av = $res_av->fetch_assoc();
                            // Pokud v databázi něco je, použijeme to, jinak necháme default
                            if (!empty($radek_av['avatar'])) {
                                $avatar_img = $radek_av['avatar'];
                            }
                        }
                    }
                    ?>

                    <li style="margin-left: 20px; border-left: 1px solid rgba(255,255,255,0.3); padding-left: 20px; display: flex; align-items: center;">
                        <a href="profil.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                            <img src="assets/images/avatars/<?php echo $avatar_img; ?>" alt="Avatar" 
                                 style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                            
                            <span style="color: #d1e7dd; font-weight: bold;">
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </span>
                        </a>
                    </li>
                    <li><a href="logout.php" style="color: #ffcccc; margin-left: 15px; font-size: 0.9em;">Odhlásit</a></li>
                    
                <?php else: ?>
                    <li style="margin-left: 20px;">
                        <a href="login.php" class="btn" style="padding: 5px 15px; font-size: 0.9rem; background: white; color: #007bff;">Přihlásit</a>
                    </li>
                <?php endif; ?>

            </ul>
            
        </nav>
    </header>

    <main class="container">