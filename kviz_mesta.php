<?php
include 'includes/header.php';
include 'includes/db.php';

// 1. KONTROLA PŘIHLÁŠENÍ
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href='login.php';</script>";
    exit;
}

// 2. DATA
$evropa_data = [
    'alandy' => 'Mariehamn',
    'albánie' => 'Tirana',
    'andorra' => 'Andorra la Vella',
    'belgie' => 'Brusel',
    'bělorusko' => 'Minsk',
    'bosna a hercegovina' => 'Sarajevo',
    'bulharsko' => 'Sofia',
    'černá hora' => 'Podgorica',
    'česko' => 'Praha',
    'chorvatsko' => 'Záhřeb',
    'dánsko' => 'Kodaň',
    'estonsko' => 'Tallinn',
    'faerske ostrovy' => 'Tórshavn',
    'finsko' => 'Helsinky',
    'francie' => 'Paříž',
    'gibraltar' => 'Gibraltar',
    'guernsey' => 'Saint Peter Port',
    'irsko' => 'Dublin',
    'island' => 'Reykjavík',
    'itálie' => 'Řím',
    'jersey' => 'Saint Helier',
    'kosovo' => 'Priština',
    'kypr' => 'Nikósie',
    'lichtenštejnsko' => 'Vaduz',
    'litva' => 'Vilnius',
    'lotyšsko' => 'Riga',
    'lucembursko' => 'Lucemburk',
    'maďarsko' => 'Budapešť',
    'malta' => 'Valletta',
    'moldavsko' => 'Kišiněv',
    'monako' => 'Monako',
    'německo' => 'Berlín',
    'nizozemsko' => 'Amsterdam',
    'norsko' => 'Oslo',
    'ostrov man' => 'Douglas',
    'polsko' => 'Varšava',
    'portugalsko' => 'Lisabon',
    'rakousko' => 'Vídeň',
    'řecko' => 'Athény',
    'rumunsko' => 'Bukurešť',
    'rusko' => 'Moskva',
    'san marino' => 'San Marino',
    'severní makedonie' => 'Skopje',
    'skotsko' => 'Edinburgh',
    'slovensko' => 'Bratislava',
    'slovinsko' => 'Lublaň',
    'španělsko' => 'Madrid',
    'špicb. a jan mayen' => 'Longyearbyen',
    'srbsko' => 'Bělehrad',
    'švédsko' => 'Stockholm',
    'švýcarsko' => 'Bern',
    'turecko' => 'Ankara',
    'ukrajina' => 'Kyjev',
    'vatikán' => 'Vatikán',
    'velká británie' => 'Londýn',
    'wales' => 'Cardiff'
];

function hezkeJmeno($text) {
    return mb_convert_case($text, MB_CASE_TITLE, "UTF-8");
}

// 3. LOGIKA ODCHODU
if (isset($_POST['odejit'])) {
    unset($_SESSION['mesta_fronta']);
    unset($_SESSION['mesta_skore']);
    unset($_SESSION['mesta_aktualni']);
    unset($_SESSION['mesta_zprava']);
    unset($_SESSION['mesta_celkem']);
    unset($_SESSION['mesta_start_cas']);
    unset($_SESSION['mesta_bezi']);
    unset($_SESSION['mesta_ulozeno']);
    header("Location: kviz.php?zmenit_oblast=1");
    exit;
}

// 4. START A RESTART
if (!isset($_SESSION['mesta_bezi']) || isset($_POST['restart'])) {
    $_SESSION['mesta_fronta'] = array_keys($evropa_data);
    shuffle($_SESSION['mesta_fronta']);
    
    $_SESSION['mesta_skore'] = 0;
    $_SESSION['mesta_celkem'] = count($evropa_data);
    $_SESSION['mesta_aktualni'] = null;
    $_SESSION['mesta_zprava'] = "";
    
    $_SESSION['mesta_start_cas'] = microtime(true);
    $_SESSION['mesta_bezi'] = true; 
    unset($_SESSION['mesta_ulozeno']); 
}

// 5. ZPRACOVÁNÍ ODPOVĚDI
if (isset($_POST['odpoved']) && isset($_SESSION['mesta_aktualni'])) {
    $aktualni_stat = $_SESSION['mesta_aktualni'];
    $spravne_mesto = $evropa_data[$aktualni_stat];
    $tip = $_POST['odpoved'];

    if ($tip === $spravne_mesto) {
        $_SESSION['mesta_zprava'] = "<div class='vysledek-box ok-velky'>✅ SPRÁVNĚ! ($spravne_mesto)</div>";
        $_SESSION['mesta_skore']++;
        echo "<script>var playSound = 'ok';</script>";
    } else {
        $_SESSION['mesta_zprava'] = "<div class='vysledek-box ko-velky'>❌ ŠPATNĚ! Je to $spravne_mesto.</div>";
        echo "<script>var playSound = 'ko';</script>";
    }
    unset($_SESSION['mesta_aktualni']);
}

// 6. DALŠÍ OTÁZKA
if (!isset($_SESSION['mesta_aktualni']) && !empty($_SESSION['mesta_fronta'])) {
    $_SESSION['mesta_aktualni'] = array_shift($_SESSION['mesta_fronta']);
    if (!isset($_POST['odpoved'])) {
        $_SESSION['mesta_zprava'] = "";
    }
}

// 7. KONEC
$je_konec = empty($_SESSION['mesta_fronta']) && !isset($_SESSION['mesta_aktualni']);

if ($je_konec) {
    $cas_hry_raw = microtime(true) - $_SESSION['mesta_start_cas'];
    $formatovany_cas = number_format($cas_hry_raw, 2, ',', ' ') . " s";
    
    if (!isset($_SESSION['mesta_ulozeno'])) {
        $jmeno = $_SESSION['user_name'];
        $body = $_SESSION['mesta_skore'];
        $celkem = $_SESSION['mesta_celkem'];
        
        $stmt = $conn->prepare("INSERT INTO vysledky (jmeno, oblast, pocet_bodu, celkem_otazek, cas, datum) VALUES (?, 'mesta_evropa', ?, ?, ?, NOW())");
        $stmt->bind_param("siid", $jmeno, $body, $celkem, $cas_hry_raw);
        $stmt->execute();
        
        $_SESSION['mesta_ulozeno'] = true;
        unset($_SESSION['mesta_bezi']); 
    }
}
?>

<div class="rozlozeni-stranky">
    <div class="hlavni-obsah">
        <section class="clanek kviz-container" style="text-align: center;">

            <div style="text-align: left; margin-bottom: 10px;">
                <form method="post" style="display:inline;">
                    <button type="submit" name="odejit" style="background:none; border:none; color:#555; cursor:pointer; font-size:0.9rem; padding:0; text-decoration:none;">
                        ⬅️ Zpět na výběr kvízů
                    </button>
                </form>
            </div>

            <h1>🏙️ Města: Evropa</h1>
            
            <?php if ($je_konec): ?>
                
                <div class="vysledek-box ok">
                    <h2>🎉 Kvíz dokončen!</h2>
                    <h1 style="font-size: 4rem; margin: 20px 0; color: #0f5132;">
                        <?php echo $_SESSION['mesta_skore']; ?> / <?php echo $_SESSION['mesta_celkem']; ?>
                    </h1>
                    <div style="font-size: 1.5rem; margin-bottom: 20px; color: #555;">
                        ⏱️ Tvůj čas: <strong><?php echo $formatovany_cas; ?></strong>
                    </div>
                </div>
                
                <?php echo isset($_SESSION['mesta_zprava']) ? $_SESSION['mesta_zprava'] : ''; ?>
                
                <form method="post">
                    <button type="submit" name="restart" class="btn">Hrát znovu 🔄</button>
                    <a href="zebricek.php?oblast=mesta_evropa" class="btn" style="background: #ffc107; color: #333; margin-left: 10px;">🏆 Žebříček</a>
                    <button type="submit" name="odejit" class="btn" style="background: #6c757d; margin-left: 10px;">Zpět na výběr</button>
                </form>

            <?php else: ?>

                <div class="kviz-info" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span>Vlajka: <?php echo $_SESSION['mesta_celkem'] - count($_SESSION['mesta_fronta']); ?> / <?php echo $_SESSION['mesta_celkem']; ?></span>
                    <span style="font-size: 1.2rem; background: #fff; padding: 5px 10px; border-radius: 5px; border: 1px solid #ccc;">
                        ⏱️ <span id="zivy-cas">00:00</span>
                    </span>
                    <span>Body: <?php echo $_SESSION['mesta_skore']; ?></span>
                </div>

                <?php echo isset($_SESSION['mesta_zprava']) ? $_SESSION['mesta_zprava'] : ''; ?>
                
                <?php 
                    $klic_souboru = $_SESSION['mesta_aktualni'];
                    $nazev_statu = hezkeJmeno($klic_souboru);
                    $spravne = $evropa_data[$klic_souboru];
                    $cesta = "assets/images/vlajky/evropa/" . str_replace(' ', '%20', $klic_souboru) . ".png";
                ?>

                <img src="<?php echo $cesta; ?>" alt="Vlajka" class="vlajka-img" onerror="this.style.display='none'">
                
                <h3 style="margin-top: 10px; color: #333;">Jaké je hlavní město země <strong style="color:#007bff"><?php echo $nazev_statu; ?></strong>?</h3>

                <?php
                $vsechna_mesta = array_unique(array_values($evropa_data));
                $spatne = array_diff($vsechna_mesta, [$spravne]);
                shuffle($spatne);
                $moznosti = array_slice($spatne, 0, 3);
                $moznosti[] = $spravne;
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
                    var startCas = <?php echo $_SESSION['mesta_start_cas']; ?> * 1000;
                    var timerId = setInterval(aktualizujCas, 10);

                    function aktualizujCas() {
                        var ted = new Date().getTime();
                        var rozdil = ted - startCas;
                        var sekundy = Math.floor(rozdil / 1000);
                        var setiny = Math.floor((rozdil % 1000) / 10);
                        if (setiny < 10) setiny = "0" + setiny;
                        document.getElementById("zivy-cas").innerText = sekundy + "," + setiny;
                    }
                    
                    const spravnaOdpoved = "<?php echo $spravne; ?>";
                    
                    function kliknulNa(tlacitko) {
                        // 1. ZASTAVIT ČAS
                        clearInterval(timerId); 
                        
                        var tipHrace = tlacitko.value;
                        
                        // 2. OBARVIT TLAČÍTKO + ZVUK
                        if (tipHrace === spravnaOdpoved) {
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

                        // 3. ODESLAT
                        document.getElementById("skryta-odpoved").value = tipHrace;

                        setTimeout(function() {
                            document.getElementById("herni-formular").submit();
                        }, 400);
                    }
                    
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                </script>
            <?php endif; ?>
        </section>
    </div>
    <?php include 'includes/sidebar.php'; ?>
</div>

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
    .ok-velky {
        background-color: #28a745;
        color: white;
        padding: 10px;
        font-size: 1.2rem;
        font-weight: bold;
        text-align: center;
        border-radius: 8px;
        margin: 10px 0;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
    }
    .ko-velky {
        background-color: #dc3545;
        color: white;
        padding: 10px;
        font-size: 1.2rem;
        font-weight: bold;
        text-align: center;
        border-radius: 8px;
        margin: 10px 0;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
    }
</style>

<?php include 'includes/footer.php'; ?>