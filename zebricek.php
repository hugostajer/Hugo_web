<?php
include 'includes/header.php';
include 'includes/db.php';

// Zjistíme, jakou oblast chceme zobrazit (defaultně Evropa)
$oblast = isset($_GET['oblast']) ? $_GET['oblast'] : 'evropa';

// Pole pro hezké názvy
$nazvy = [
    'mesta_evropa' => '🏙️ Města (Evropa)',
    'evropa' => 'Evropa 🇪🇺', 
    'asie' => 'Asie ⛩️', 
    'afrika' => 'Afrika 🦁', 
    'severni_amerika' => 'Sev. Amerika 🗽',
    'stredni_amerika' => 'Střední Amerika 🌴',
    'jizni_amerika' => 'Již. Amerika 💃', 
    'australie_a_oceanie' => 'Austrálie + Oceánie 🦘', 
    'svet' => 'Celý svět 🌎'
];
$nadpis = $nazvy[$oblast] ?? 'Žebříček';
?>

<div class="rozlozeni-stranky">
    <div class="hlavni-obsah">
        <section class="clanek">
            <h1>🏆 Síň slávy: <?php echo $nadpis; ?></h1>
            <p>Ti nejlepší z nejlepších. Jsi mezi nimi?</p>

            <div class="filtr-oblasti">
                <?php foreach ($nazvy as $key => $nazev): ?>
                    <a href="zebricek.php?oblast=<?php echo $key; ?>" class="btn-filtr <?php echo ($oblast == $key) ? 'aktivni' : ''; ?>">
                        <?php echo $nazev; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <table class="zebricek-tabulka">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Hráč</th> <th>Body</th>
                        <th>Čas</th>
                        <th>Datum</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // MAGIE S SQL: Propojíme tabulku vysledky (v) s tabulkou uzivatele (u)
                    // Díky tomu získáme fotku (avatar) k danému jménu
                    $sql = "SELECT v.*, u.avatar 
                            FROM vysledky v 
                            LEFT JOIN uzivatele u ON v.jmeno = u.jmeno 
                            WHERE v.oblast = '$oblast' 
                            ORDER BY v.pocet_bodu DESC, v.cas ASC 
                            LIMIT 100";
                    
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        $poradi = 1;
                        $zobrazena_jmena = [];

                        while($radek = $result->fetch_assoc()) {
                            if (in_array($radek['jmeno'], $zobrazena_jmena)) continue;
                            $zobrazena_jmena[] = $radek['jmeno'];

                            // Ikony pro první 3 místa
                            $rank_class = "";
                            $ikona = "cal"; 
                            if ($poradi == 1) { $ikona = "🥇"; $rank_class = "zlato"; }
                            elseif ($poradi == 2) { $ikona = "🥈"; $rank_class = "stribro"; }
                            elseif ($poradi == 3) { $ikona = "🥉"; $rank_class = "bronz"; }
                            else { $ikona = $poradi . "."; }

                            // Pokud uživatel nemá avatar (nebo byl smazán), dáme default
                            $avatar = !empty($radek['avatar']) ? $radek['avatar'] : 'default.png';

                            echo "<tr class='$rank_class'>";
                            echo "<td class='rank'>$ikona</td>";
                            
                            // TADY JE TA ZMĚNA: FOTKA + JMÉNO
                            echo "<td class='user-cell'>
                                    <img src='assets/images/avatars/$avatar' alt='Avatar'>
                                    <span>" . htmlspecialchars($radek['jmeno']) . "</span>
                                  </td>";
                            
                            echo "<td class='points'>" . $radek['pocet_bodu'] . "/" . $radek['celkem_otazek'] . "</td>";
                            echo "<td>" . number_format($radek['cas'], 2, ',', ' ') . " s</td>";
                            echo "<td class='datum'>" . date("d.m.", strtotime($radek['datum'])) . "</td>";
                            echo "</tr>";
                            
                            $poradi++;
                            if ($poradi > 10) break;
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>Zatím žádné výsledky. <a href='kviz.php'>Jdi hrát!</a></td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>
    <?php include 'includes/sidebar.php'; ?>
</div>

<style>
    /* STYLY PRO ŽEBŘÍČEK */
    .filtr-oblasti {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        justify-content: center;
    }
    .btn-filtr {
        padding: 8px 15px;
        background: #eee;
        border-radius: 20px;
        text-decoration: none;
        color: #555;
        font-size: 0.9rem;
        transition: 0.3s;
    }
    .btn-filtr:hover, .btn-filtr.aktivni {
        background: #007bff;
        color: white;
    }

    .zebricek-tabulka {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-radius: 10px;
        overflow: hidden;
    }
    .zebricek-tabulka th {
        background: #333;
        color: white;
        padding: 15px;
        text-align: left;
    }
    .zebricek-tabulka td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        vertical-align: middle; /* Zarovnání na střed */
    }
    
    /* Styl pro buňku s fotkou a jménem */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: bold;
        color: #333;
    }
    .user-cell img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .rank { font-size: 1.2rem; font-weight: bold; text-align: center; }
    .points { font-weight: bold; color: #007bff; }
    .datum { color: #999; font-size: 0.85rem; }

    /* Barvy pro první tři místa */
    .zlato { background: linear-gradient(to right, #fff, #fffbe6); border-left: 5px solid #ffd700; }
    .stribro { background: linear-gradient(to right, #fff, #f4f4f4); border-left: 5px solid #c0c0c0; }
    .bronz { background: linear-gradient(to right, #fff, #fff0e6); border-left: 5px solid #cd7f32; }
</style>

<?php include 'includes/footer.php'; ?>