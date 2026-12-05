<?php
include 'includes/header.php';
include 'includes/db.php';

// 1. Kontrola přihlášení
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$zprava = "";
$chyba = "";

// 2. ZPRACOVÁNÍ NAHRÁNÍ FOTKY
if (isset($_POST['nahrat'])) {
    // Cesta, kam to uložíme
    $cilova_slozka = "assets/images/avatars/";
    $nazev_souboru = basename($_FILES["profilovka"]["name"]);
    
    // Aby se fotky nejmenovaly stejně, přidáme před název čas (např. 170555_mojefotka.jpg)
    $novy_nazev = time() . "_" . $nazev_souboru;
    $cilovy_soubor = $cilova_slozka . $novy_nazev;
    $typ_souboru = strtolower(pathinfo($cilovy_soubor, PATHINFO_EXTENSION));

    // Kontrola, jestli je to fakt obrázek
    $je_obrazek = getimagesize($_FILES["profilovka"]["tmp_name"]);
    
    if ($je_obrazek !== false) {
        // Kontrola velikosti (max 5 MB)
        if ($_FILES["profilovka"]["size"] > 5000000) {
            $chyba = "❌ Obrázek je moc velký! Maximum je 5 MB.";
        } 
        // Povolíme jen určité typy
        elseif($typ_souboru != "jpg" && $typ_souboru != "png" && $typ_souboru != "jpeg" && $typ_souboru != "gif" ) {
            $chyba = "❌ Povolené jsou jen JPG, JPEG, PNG a GIF.";
        } 
        else {
            // Vše ok, zkusíme nahrát
            if (move_uploaded_file($_FILES["profilovka"]["tmp_name"], $cilovy_soubor)) {
                // Smazat starou fotku (pokud to nebyla ta defaultní)
                // (To pro zjednodušení teď vynecháme, ať to není složité)

                // Uložit název do databáze
                $sql = "UPDATE uzivatele SET avatar = '$novy_nazev' WHERE id = $user_id";
                if ($conn->query($sql)) {
                    $zprava = "✅ Profilovka úspěšně změněna!";
                    // Aktualizujeme session, aby se to hned projevilo v menu
                    $_SESSION['user_avatar'] = $novy_nazev;
                } else {
                    $chyba = "❌ Chyba při ukládání do databáze.";
                }
            } else {
                $chyba = "❌ Nepodařilo se nahrát soubor na server.";
            }
        }
    } else {
        $chyba = "❌ Soubor není obrázek.";
    }
}

// 3. NAČTENÍ AKTUÁLNÍCH DAT
$sql = "SELECT * FROM uzivatele WHERE id = $user_id";
$vysledek = $conn->query($sql);
$uzivatel = $vysledek->fetch_assoc();
?>

<div class="rozlozeni-stranky">
    <div class="hlavni-obsah">
        <section class="clanek" style="text-align: center;">
            <h1>👤 Můj profil</h1>
            
            <?php 
            if($zprava) echo "<div class='vysledek-box ok'>$zprava</div>";
            if($chyba) echo "<div class='vysledek-box ko'>$chyba</div>";
            ?>

            <div class="profil-info">
                <div class="avatar-container">
                    <img src="assets/images/avatars/<?php echo $uzivatel['avatar']; ?>" alt="Profilovka" class="velka-profilovka">
                </div>

                <h2><?php echo htmlspecialchars($uzivatel['jmeno']); ?></h2>
                <p><?php echo htmlspecialchars($uzivatel['email']); ?></p>
                
                <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

                <h3>Změnit profilovou fotku</h3>
                <form action="" method="post" enctype="multipart/form-data" style="margin-top: 20px;">
                    <label class="custom-file-upload">
                        <input type="file" name="profilovka" required>
                        Vybrat fotku z počítače 📂
                    </label>
                    <br><br>
                    <button type="submit" name="nahrat" class="btn">Uložit novou fotku 💾</button>
                </form>
            </div>

        </section>
    </div>
    <?php include 'includes/sidebar.php'; ?>
</div>

<style>
    .velka-profilovka {
        width: 150px;
        height: 150px;
        border-radius: 50%; /* Udělá to kulaté */
        object-fit: cover; /* Aby se fotka nedeformovala */
        border: 5px solid #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* Skrytí ošklivého defaultního inputu */
    input[type="file"] {
        display: none;
    }
    
    .custom-file-upload {
        border: 2px solid #ccc;
        display: inline-block;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 5px;
        font-weight: bold;
        background: #f8f9fa;
        transition: 0.3s;
    }
    .custom-file-upload:hover {
        background: #e2e6ea;
        border-color: #007bff;
        color: #007bff;
    }
</style>

<?php include 'includes/footer.php'; ?>