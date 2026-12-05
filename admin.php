<?php
include 'includes/header.php';
include 'includes/db.php';

// 1. ZABEZPEČENÍ: Jsi přihlášený a jsi ADMIN?
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Musíme zjistit, jestli má uživatel roli 'admin'
$user_id = $_SESSION['user_id'];
$sql_role = "SELECT role FROM uzivatele WHERE id = $user_id";
$vysledek_role = $conn->query($sql_role);
$radek_role = $vysledek_role->fetch_assoc();

if ($radek_role['role'] !== 'admin') {
    // Pokud nejsi admin, vyhodíme tě na hlavní stránku
    echo "<div style='text-align:center; padding: 50px;'>
            <h1>⛔ Přístup zamítnut!</h1>
            <p>Sem mohou jen administrátoři.</p>
            <a href='index.php' class='btn'>Zpět na web</a>
          </div>";
    include 'includes/footer.php';
    exit;
}

// --- LOGIKA MAZÁNÍ ---

// A) Smazání uživatele
if (isset($_GET['smazat_uzivatele'])) {
    $id_ke_smazani = intval($_GET['smazat_uzivatele']);
    
    // Nechceme smazat sami sebe!
    if ($id_ke_smazani != $user_id) {
        // Smažeme jeho výsledky
        $conn->query("DELETE FROM vysledky WHERE jmeno = (SELECT jmeno FROM uzivatele WHERE id = $id_ke_smazani)");
        // Smažeme uživatele
        $conn->query("DELETE FROM uzivatele WHERE id = $id_ke_smazani");
        $zprava = "✅ Uživatel byl smazán.";
    } else {
        $chyba = "❌ Nemůžeš smazat sám sebe, šéfe!";
    }
}

// B) Smazání konkrétního výsledku z žebříčku
if (isset($_GET['smazat_vysledek'])) {
    $id_vysledku = intval($_GET['smazat_vysledek']);
    $conn->query("DELETE FROM vysledky WHERE id = $id_vysledku");
    $zprava = "✅ Výsledek byl odstraněn z žebříčku.";
}

?>

<div class="rozlozeni-stranky">
    <div class="hlavni-obsah">
        <section class="clanek">
            <h1>👮‍♂️ Admin Panel</h1>
            <p>Vítej v řídícím centru, <strong><?php echo $_SESSION['user_name']; ?></strong>.</p>

            <?php if(isset($zprava)) echo "<div class='vysledek-box ok' style='background:#d4edda; color:#155724;'>$zprava</div>"; ?>
            <?php if(isset($chyba)) echo "<div class='vysledek-box ko' style='background:#f8d7da; color:#721c24;'>$chyba</div>"; ?>

            <div style="display: flex; gap: 20px; margin: 30px 0;">
                <a href="#uzivatele" class="btn" style="background: #007bff;">👥 Spravovat uživatele</a>
                <a href="#vysledky" class="btn" style="background: #ffc107; color: #333;">🏆 Spravovat výsledky</a>
            </div>

            <hr>

            <h2 id="uzivatele">👥 Seznam uživatelů</h2>
            <table class="zebricek-tabulka">
                <thead style="background: #333; color: white;">
                    <tr>
                        <th>ID</th>
                        <th>Jméno</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Akce</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $vseci = $conn->query("SELECT * FROM uzivatele ORDER BY id DESC");
                    while($u = $vseci->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $u['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($u['jmeno']) . "</td>";
                        echo "<td>" . htmlspecialchars($u['email']) . "</td>";
                        
                        // Zvýraznění admina
                        $role_style = ($u['role'] === 'admin') ? "color: red; font-weight: bold;" : "";
                        echo "<td style='$role_style'>" . $u['role'] . "</td>";
                        
                        echo "<td>";
                        if ($u['id'] != $user_id) {
                            echo "<a href='admin.php?smazat_uzivatele=" . $u['id'] . "' onclick=\"return confirm('Opravdu smazat uživatele " . $u['jmeno'] . "?');\" style='color: red; text-decoration: none;'>🗑️ Smazat</a>";
                        } else {
                            echo "<span style='color: green;'>To jsi ty</span>";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>

            <br><hr><br>

            <h2 id="vysledky">🏆 Poslední výsledky (Ke kontrole)</h2>
            <p>Zde můžeš mazat podvodné nebo testovací záznamy.</p>
            
            <table class="zebricek-tabulka">
                <thead style="background: #333; color: white;">
                    <tr>
                        <th>Jméno</th>
                        <th>Oblast</th>
                        <th>Body</th>
                        <th>Čas</th>
                        <th>Akce</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Vybereme posledních 50 výsledků
                    $vysledky = $conn->query("SELECT * FROM vysledky ORDER BY id DESC LIMIT 50");
                    while($v = $vysledky->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($v['jmeno']) . "</td>";
                        echo "<td>" . $v['oblast'] . "</td>";
                        echo "<td>" . $v['pocet_bodu'] . "/" . $v['celkem_otazek'] . "</td>";
                        echo "<td>" . $v['cas'] . " s</td>";
                        echo "<td><a href='admin.php?smazat_vysledek=" . $v['id'] . "' onclick=\"return confirm('Smazat tento výsledek?');\" style='color: red; text-decoration: none;'>❌ Odstranit</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>

        </section>
    </div>
    <?php include 'includes/sidebar.php'; ?>
</div>

<style>
    .zebricek-tabulka { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .zebricek-tabulka th, .zebricek-tabulka td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
    .zebricek-tabulka tr:hover { background-color: #f5f5f5; }
</style>

<?php include 'includes/footer.php'; ?>