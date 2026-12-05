<?php
include 'includes/header.php';
include 'includes/db.php';

// 1. Kontrola, jestli je uživatel přihlášený
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href='login.php';</script>";
    exit;
}

$jmeno = $_SESSION['user_name']; // Tvoje jméno z přihlášení

// --- VÝPOČTY STATISTIK ---

// A) Celkem odehraných her
// Spočítáme řádky v tabulce výsledky, kde je tvoje jméno
$sql1 = "SELECT COUNT(*) as her FROM vysledky WHERE jmeno = '$jmeno'";
$vysledek1 = $conn->query($sql1);
$celkem_her = $vysledek1->fetch_assoc()['her'];

// B) Celková úspěšnost %
// Sečteme všechny body a vydělíme celkovým počtem otázek
$sql2 = "SELECT SUM(pocet_bodu) as body, SUM(celkem_otazek) as otazky FROM vysledky WHERE jmeno = '$jmeno'";
$vysledek2 = $conn->query($sql2);
$data = $vysledek2->fetch_assoc();

$celkem_bodu = $data['body'] ?? 0;
$celkem_otazek = $data['otazky'] ?? 1; // Abychom nedělili nulou, když jsi nic nehrál

// Výpočet procent (zaokrouhleno)
$uspesnost = 0;
if ($celkem_otazek > 0) {
    $uspesnost = round(($celkem_bodu / $celkem_otazek) * 100);
}

// C) Nejoblíbenější oblast
// Seskupíme podle oblasti a seřadíme podle počtu her
$sql3 = "SELECT oblast, COUNT(*) as pocet FROM vysledky WHERE jmeno = '$jmeno' GROUP BY oblast ORDER BY pocet DESC LIMIT 1";
$vysledek3 = $conn->query($sql3);
$oblibena = $vysledek3->fetch_assoc();
$top_oblast = $oblibena ? $oblibena['oblast'] : "Žádná";

// Převedeme "technický název" na hezký český
$nazvy = [
    'mesta_evropa' => '🏙️ Města (Evropa)',
    'evropa' => 'Evropa 🇪🇺', 
    'asie' => 'Asie ⛩️', 
    'afrika' => 'Afrika 🦁', 
    'severni_amerika' => 'Sev. Amerika 🗽',
    'stredni_amerika' => 'Střední Amerika 🌴', 
    'jizni_amerika' => 'Již. Amerika 💃', 
    'australie_a_oceanie' => 'Austrálie 🦘', 
    'svet' => 'Celý svět 🌎'
];
$top_oblast_hezky = $nazvy[$top_oblast] ?? $top_oblast;

?>

<div class="rozlozeni-stranky">
    <div class="hlavni-obsah">
        <section class="clanek" style="text-align: center;">
            <h1 style="margin-bottom: 10px;">📊 Tvoje statistiky</h1>
            <p style="color: #666;">Podívej se, jaký jsi expert na vlajky, <strong><?php echo htmlspecialchars($jmeno); ?></strong>!</p>

            <div class="stats-grid">
                <div class="stat-karta">
                    <div class="ikona-stats">🎮</div>
                    <div class="cislo"><?php echo $celkem_her; ?></div>
                    <div class="popis">Odehraných her</div>
                </div>
                
                <div class="stat-karta">
                    <div class="ikona-stats">🎯</div>
                    <div class="cislo" style="color: <?php echo ($uspesnost > 80 ? '#28a745' : '#ffc107'); ?>">
                        <?php echo $uspesnost; ?> %
                    </div>
                    <div class="popis">Celková úspěšnost</div>
                </div>

                <div class="stat-karta">
                    <div class="ikona-stats">❤️</div>
                    <div class="cislo" style="font-size: 1.5rem; line-height: 1.5;">
                        <?php echo $top_oblast_hezky; ?>
                    </div>
                    <div class="popis">Nejoblíbenější oblast</div>
                </div>
            </div>

            <br><br>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; display: inline-block;">
                <h3>💡 Tip pro tebe:</h3>
                <?php if ($uspesnost < 50): ?>
                    <p>Zatím se rozkoukáváš. Zkus trénovat <strong>Evropu</strong>, ta je nejlehčí!</p>
                <?php elseif ($uspesnost < 80): ?>
                    <p>Dobrá práce! Ale na mistra světa to ještě chce pár her.</p>
                <?php else: ?>
                    <p>Ty jsi stroj! 🔥 Měl bys zkusit <strong>Celý svět (Hardcore)</strong>!</p>
                <?php endif; ?>
            </div>

            <br><br>
            <a href="kviz.php" class="btn">Zlepšit statistiky 🚀</a>

        </section>
    </div>
    <?php include 'includes/sidebar.php'; ?>
</div>

<style>
    /* Styly jen pro tuto stránku */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
        margin-top: 40px;
    }
    .stat-karta {
        background: white;
        padding: 30px 20px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s;
        border: 1px solid #eee;
    }
    .stat-karta:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .ikona-stats {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    .cislo {
        font-size: 2.8rem;
        font-weight: 800;
        color: #007bff;
        margin-bottom: 5px;
    }
    .popis {
        color: #777;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }
</style>

<?php include 'includes/footer.php'; ?>