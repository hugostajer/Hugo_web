<?php
include 'includes/header.php';
include 'includes/db.php';

// 1. KONTROLA PŘIHLÁŠENÍ
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href='login.php';</script>";
    exit;
}

// 2. FUNKCE PRO HEZKÉ JMÉNO (Ořeže příponu a udělá hezká písmena)
function hezkeJmeno($soubor) {
    // Získáme název souboru bez přípony
    $nazev = pathinfo($soubor, PATHINFO_FILENAME);
    // Nahradíme podtržítka a pomlčky mezerami
    $nazev = str_replace(['_', '-'], ' ', $nazev);
    // První písmena velká (podpora češtiny)
    return mb_convert_case($nazev, MB_CASE_TITLE, "UTF-8");
}

// 3. PŘEPÍNÁNÍ OBLASTÍ
if (isset($_GET['oblast'])) {
    if (!isset($_SESSION['kviz_oblast']) || $_SESSION['kviz_oblast'] !== $_GET['oblast']) {
        unset($_SESSION['kviz_fronta']);
        unset($_SESSION['kviz_aktualni']);
        unset($_SESSION['kviz_skore_kola']);
        unset($_SESSION['kviz_celkem_otazek']);
        unset($_SESSION['kviz_start_cas']);
        unset($_SESSION['vysledek_ulozen']);
        $_SESSION['kviz_oblast'] = $_GET['oblast'];
    }
}

// 4. RESTART HRY
if (isset($_POST['restart']) || isset($_GET['zmenit_oblast'])) {
    unset($_SESSION['kviz_fronta']);
    unset($_SESSION['kviz_skore_kola']);
    unset($_SESSION['kviz_aktualni']);
    unset($_SESSION['kviz_zprava']);
    unset($_SESSION['kviz_celkem_otazek']);
    unset($_SESSION['kviz_start_cas']);
    unset($_SESSION['vysledek_ulozen']);
    
    if (isset($_GET['zmenit_oblast'])) {
        unset($_SESSION['kviz_oblast']);
    }
    
    header("Location: kviz.php" . (isset($_GET['oblast']) ? "?oblast=".$_GET['oblast'] : ""));
    exit;
}

// --- ČÁST A: ROZCESTNÍK (POKUD NENÍ VYBRANÁ OBLAST) ---
if (!isset($_SESSION['kviz_oblast'])) {
?>
    <div class="rozlozeni-stranky">
        <div class="hlavni-obsah">
            <section class="clanek" style="text-align: center;">
                <h1>🌍 Vyber si oblast kvízu</h1>
                <div style="margin: 20px 0;">
                    <a href="zebricek.php" class="btn" style="background: #ffc107; color: #333; display: inline-flex; align-items: center; gap: 10px;">
                        🏆 Zobrazit tabulku vítězů
                    </a>
                </div>
                <p>Které vlajky chceš trénovat?</p>
                
                <div style="margin: 30px 0; text-align: center;">
                    <a href="kviz_mesta.php" class="btn" style="background: linear-gradient(135deg, #003399 0%, #0055cc 100%); color: white; padding: 20px 40px; font-size: 1.2rem; border-radius: 50px; text-decoration: none; display: inline-block; box-shadow: 0 10px 20px rgba(37, 117, 252, 0.3);">
                        🏙️ Zkusit nový mód: Hlavní města (Evropa)
                    </a>
                </div>

                <div class="oblasti-grid">
                    <a href="kviz.php?oblast=evropa" class="btn-oblast evropa">🇪🇺 Evropa</a>
                    <a href="kviz.php?oblast=asie" class="btn-oblast asie">⛩️ Asie</a>
                    <a href="kviz.php?oblast=afrika" class="btn-oblast afrika">🦁 Afrika</a>
                    <a href="kviz.php?oblast=severni_amerika" class="btn-oblast amerika">🗽 Sev. Amerika</a>
                    <a href="kviz.php?oblast=stredni_amerika" class="btn-oblast stredni-amerika">🌴 Střední Amerika</a>
                    <a href="kviz.php?oblast=jizni_amerika" class="btn-oblast jizni-amerika">💃 Již. Amerika</a>
                    <a href="kviz.php?oblast=australie_a_oceanie" class="btn-oblast australie-oceanie">🦘 Austrálie + Oceánie</a>
                    <a href="kviz.php?oblast=svet" class="btn-oblast svet">🌎 Celý svět (Hardcore)</a>
                </div>
            </section>
        </div>
        <?php include 'includes/sidebar.php'; ?>
    </div>
    
    <style>
        .oblasti-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 30px; }
        .btn-oblast { display: flex; align-items: center; justify-content: center; padding: 20px; color: white; font-weight: bold; text-decoration: none; border-radius: 10px; font-size: 1.1rem; transition: transform 0.2s; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .btn-oblast:hover { transform: scale(1.05); box-shadow: 0 8px 20px rgba(0,0,0,0.2); color: white; }
        .evropa { background: linear-gradient(135deg, #003399, #0055cc); }
        .asie { background: linear-gradient(135deg, #cc0000, #ff3333); }
        .afrika { background: linear-gradient(135deg, #ff9900, #ffcc00); color: #333 !important; }
        .amerika { background: linear-gradient(135deg, #333399, #6666cc); }
        .stredni-amerika { background: linear-gradient(135deg, #5f995f, #2f462f); }
        .jizni-amerika { background: linear-gradient(135deg, #009933, #33cc33); }
        .australie-oceanie { background: linear-gradient(135deg, #0099cc, #33ccff); }
        .svet { background: linear-gradient(135deg, #111, #333); grid-column: 1 / -1; }
    </style>

<?php
    include 'includes/footer.php';
    exit;
}

// --- ČÁST B: HRA ---

// 5. Naplnění fronty otázek
if (!isset($_SESSION['kviz_fronta'])) {
    $_SESSION['kviz_start_cas'] = microtime(true);
    $vybrana_oblast = $_SESSION['kviz_oblast'];
    $soubory = [];
    $zakladni_cesta = __DIR__ . '/assets/images/vlajky/';
    
    function najdiVsechnyObrazky($adresar) {
        $vysledek = [];
        $pripony = ['*.png', '*.jpg', '*.jpeg', '*.gif'];
        foreach ($pripony as $pripona) {
            $naslo = glob($adresar . $pripona);
            if ($naslo) $vysledek = array_merge($vysledek, $naslo);
        }
        return $vysledek;
    }

    if ($vybrana_oblast === 'svet') {
        $slozky = glob($zakladni_cesta . '*', GLOB_ONLYDIR);
        if ($slozky) {
            foreach ($slozky as $slozka) {
                $soubory = array_merge($soubory, najdiVsechnyObrazky($slozka . '/'));
            }
        }
    } else {
        $soubory = najdiVsechnyObrazky($zakladni_cesta . $vybrana_oblast . '/');
    }
    
    if (!$soubory || count($soubory) === 0) {
        $chyba = "Chyba: Ve složce '$vybrana_oblast' nejsou žádné obrázky!";
    } else {
        $webove_soubory = [];
        foreach ($soubory as $plna_cesta) {
            $relativni = str_replace(__DIR__, '', $plna_cesta);
            $relativni = str_replace('\\', '/', $relativni);
            $relativni = ltrim($relativni, '/');
            $webove_soubory[] = $relativni;
        }

        $_SESSION['kviz_fronta'] = $webove_soubory;
        shuffle($_SESSION['kviz_fronta']);
        $_SESSION['kviz_skore_kola'] = 0;
        $_SESSION['kviz_celkem_otazek'] = count($_SESSION['kviz_fronta']);
        unset($_SESSION['kviz_aktualni']);
    }
}

// 6. Zpracování odpovědi (PHP část - pro jistotu)
$zprava = "";
if (isset($_POST['odpoved']) && isset($_SESSION['kviz_aktualni'])) {
    $hadana_zeme = trim(hezkeJmeno(basename($_SESSION['kviz_aktualni']))); // TRIM OŘEŽE MEZERY
    $odpoved_uzivatele = trim($_POST['odpoved']); // TRIM OŘEŽE MEZERY

    if ($odpoved_uzivatele === $hadana_zeme) {
        $zprava = "<div class='vysledek-box ok-velky'>✅ SPRÁVNĚ! ($hadana_zeme)</div>";
        $_SESSION['kviz_skore_kola']++;
        echo "<script>var playSound = 'ok';</script>";
    } else {
        $zprava = "<div class='vysledek-box ko-velky'>❌ ŠPATNĚ! Byla to $hadana_zeme.</div>";
        echo "<script>var playSound = 'ko';</script>";
    }
    unset($_SESSION['kviz_aktualni']);
}

// 7. Výběr další vlajky
if (!isset($_SESSION['kviz_aktualni']) && !empty($_SESSION['kviz_fronta'])) {
    $_SESSION['kviz_aktualni'] = array_shift($_SESSION['kviz_fronta']);
    if (!isset($_POST['odpoved'])) {
        $zprava = "";
    }
}

// 8. KONEC HRY
$je_konec = isset($_SESSION['kviz_fronta']) && empty($_SESSION['kviz_fronta']) && !isset($_SESSION['kviz_aktualni']);

if ($je_konec) {
    $konecny_cas_raw = microtime(true) - $_SESSION['kviz_start_cas'];
    $formatovany_cas = number_format($konecny_cas_raw, 2, ',', ' ') . " s";

    if (!isset($_SESSION['vysledek_ulozen'])) {
        $jmeno_hrace = $_SESSION['user_name'] ?? 'Neznámý';
        $oblast_hrani = $_SESSION['kviz_oblast'];
        $body = $_SESSION['kviz_skore_kola'];
        $otazky_celkem = $_SESSION['kviz_celkem_otazek'];
        
        $stmt = $conn->prepare("INSERT INTO vysledky (jmeno, oblast, pocet_bodu, celkem_otazek, cas, datum) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssiid", $jmeno_hrace, $oblast_hrani, $body, $otazky_celkem, $konecny_cas_raw);
        $stmt->execute();
        $stmt->close();
        
        $_SESSION['vysledek_ulozen'] = true;
    }
}

?>

<div class="rozlozeni-stranky">
    <div class="hlavni-obsah">
        <section class="clanek kviz-container">
            
            <style>
                .vlajka-img {
                    max-height: 200px;
                    width: auto;
                    max-width: 100%;
                    display: block;
                    margin: 10px auto;
                    object-fit: contain;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
                }
                .ok-velky { background: #28a745; color: white; padding: 10px; font-size: 1.2rem; font-weight: bold; text-align: center; border-radius: 8px; margin: 10px 0; }
                .ko-velky { background: #dc3545; color: white; padding: 10px; font-size: 1.2rem; font-weight: bold; text-align: center; border-radius: 8px; margin: 10px 0; }
            </style>

            <div style="text-align: left; margin-bottom: 10px;">
                <a href="kviz.php?zmenit_oblast=1" style="text-decoration: none; color: #555; font-size: 0.9rem;">⬅️ Zpět na výběr kontinentů</a>
            </div>

            <h1>
                <?php 
                $nazvy = [
                    'evropa' => '🇪🇺 Evropa',
                    'asie' => '⛩️ Asie',
                    'afrika' => '🦁 Afrika', 
                    'severni_amerika' => '🗽 Severní Amerika',
                    'stredni_amerika' => '🌴 Střední Amerika',
                    'jizni_amerika' => '💃 Jižní Amerika', 
                    'australie_a_oceanie' => '🦘 Austrálie + Oceánie',
                    'svet' => '🌎 Celý svět'
                ];
                echo $nazvy[$_SESSION['kviz_oblast']] ?? 'Vlajkový kvíz';
                ?>
            </h1>
            
            <?php if (isset($chyba)): ?>
                <p style="color:red; font-weight:bold;"><?php echo $chyba; ?></p>
            
            <?php elseif ($je_konec): ?>
                
                <div class="vysledek-box ok">
                    <h2>🎉 Kvíz dokončen!</h2>
                    <h1 style="font-size: 4rem; margin: 20px 0; color: #0f5132;">
                        <?php echo $_SESSION['kviz_skore_kola']; ?> / <?php echo $_SESSION['kviz_celkem_otazek']; ?>
                    </h1>
                    <div style="font-size: 1.5rem; margin-bottom: 20px; color: #555;">
                        ⏱️ Tvůj čas: <strong><?php echo $formatovany_cas; ?></strong>
                    </div>
                </div>
                <?php echo $zprava; ?>
                <form method="post">
                    <button type="submit" name="restart" class="btn">Hrát znovu 🔄</button>
                    <a href="kviz.php?zmenit_oblast=1" class="btn" style="background: #6c757d; margin-left: 10px;">Jiná oblast</a>
                </form>

            <?php else: ?>

                <div class="kviz-info" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span>Vlajka: <?php echo $_SESSION['kviz_celkem_otazek'] - count($_SESSION['kviz_fronta']); ?> / <?php echo $_SESSION['kviz_celkem_otazek']; ?></span>
                    <span style="font-size: 1.2rem; background: #fff; padding: 5px 10px; border-radius: 5px; border: 1px solid #ccc;">
                        ⏱️ <span id="zivy-cas">00:00</span>
                    </span>
                    <span>Body: <?php echo $_SESSION['kviz_skore_kola']; ?></span>
                </div>

                <?php echo $zprava; ?>
                
                <img src="<?php echo str_replace(' ', '%20', $_SESSION['kviz_aktualni']); ?>" alt="Vlajka" class="vlajka-img">

                <?php
                // Logika možností
                $aktualni_cesta = $_SESSION['kviz_aktualni'];
                // TADY POUŽIJEME TRIM, ABY TO SEDĚLO NA 100%
                $spravna = trim(hezkeJmeno(basename($aktualni_cesta)));
                
                if ($_SESSION['kviz_oblast'] === 'svet') {
                    $vsechna_soubory = glob(__DIR__ . '/assets/images/vlajky/*/*.{png,jpg,jpeg}', GLOB_BRACE);
                    if(!$vsechny_soubory) $vsechny_soubory = []; 
                } else {
                    $cesta_slozky = dirname(__DIR__ . '/' . $aktualni_cesta) . '/';
                    $png = glob($cesta_slozky . '*.png');
                    $jpg = glob($cesta_slozky . '*.jpg');
                    $vsechny_soubory = array_merge($png ?: [], $jpg ?: []);
                }

                $vsechny_staty = array_map(function($f) { return trim(hezkeJmeno(basename($f))); }, $vsechny_soubory);
                $vsechny_staty = array_unique($vsechny_staty);
                $spatne = array_diff($vsechny_staty, [$spravna]);
                shuffle($spatne);
                $moznosti = array_slice($spatne, 0, 3);
                $moznosti[] = $spravna;
                shuffle($moznosti);
                ?>

                <form method="post" class="kviz-moznosti" id="herni-formular">
                    <input type="hidden" name="odpoved" id="skryta-odpoved">
                    
                    <?php foreach ($moznosti as $moznost): ?>
                        <button type="button" value="<?php echo $moznost; ?>" class="btn-odpoved" onclick="kliknulNa(this)">
                            <?php echo $moznost; ?>
                        </button>
                    <?php endforeach; ?>
                </form>
                
                <br>
                <form method="post">
                    <button type="submit" name="restart" class="btn" style="background-color: #dc3545; font-size: 0.8rem;">⚠️ Restart</button>
                </form>

                <audio id="audio-ok" src="assets/sounds/ok.mp3"></audio>
                <audio id="audio-ko" src="assets/sounds/ko.mp3"></audio>

                <script>
                    var startCas = <?php echo $_SESSION['kviz_start_cas']; ?> * 1000;
                    var timerId = setInterval(aktualizujCas, 10);

                    function aktualizujCas() {
                        var ted = new Date().getTime();
                        var rozdil = ted - startCas;
                        var sekundy = Math.floor(rozdil / 1000);
                        var setiny = Math.floor((rozdil % 1000) / 10);
                        if (setiny < 10) setiny = "0" + setiny;
                        document.getElementById("zivy-cas").innerText = sekundy + "," + setiny;
                    }
                    
                    // Do proměnné uložíme správnou odpověď (ořezanou)
                    const spravnaOdpoved = "<?php echo $spravna; ?>";
                    
                    function kliknulNa(tlacitko) {
                        clearInterval(timerId); // ZASTAVÍME ČAS

                        var tipHrace = tlacitko.value;
                        
                        // ZDE JE TA MAGIE: Porovnáváme to ořezané (.trim()), takže mezery nehrají roli
                        if (tipHrace.trim() === spravnaOdpoved.trim()) {
                            tlacitko.style.background = "#28a745"; // Zelená
                            tlacitko.style.color = "white";
                            
                            var audio = document.getElementById("audio-ok");
                            audio.volume = 0.5;
                            audio.currentTime = 0; 
                            audio.play().catch(e => console.log(e));
                        } else {
                            tlacitko.style.background = "#dc3545"; // Červená
                            tlacitko.style.color = "white";
                            
                            var audio = document.getElementById("audio-ko");
                            audio.volume = 0.4;
                            audio.currentTime = 0;
                            audio.play().catch(e => console.log(e));
                        }

                        // Odeslání
                        document.getElementById("skryta-odpoved").value = tipHrace;

                        setTimeout(function() {
                            document.getElementById("herni-formular").submit();
                        }, 400); // Počkáme 400ms
                    }

                    // Přehrát zvuk i po obnovení (pokud PHP poslalo příkaz)
                    if (typeof playSound !== 'undefined') {
                        if(playSound === 'ok') document.getElementById('audio-ok').play().catch(e=>{});
                        if(playSound === 'ko') document.getElementById('audio-ko').play().catch(e=>{});
                    }

                    window.scrollTo({ top: 0, behavior: 'smooth' });
                </script>
            <?php endif; ?>
        </section>
    </div>
    <?php include 'includes/sidebar.php'; ?>
</div>
<?php include 'includes/footer.php'; ?>