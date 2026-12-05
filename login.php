<?php
session_start(); // Startujeme session (paměť prohlížeče)
include 'includes/db.php';
$chyba = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login']; // Může být jméno nebo email
    $heslo = $_POST['heslo'];

    // Hledáme uživatele podle jména NEBO emailu
    $stmt = $conn->prepare("SELECT id, jmeno, heslo FROM uzivatele WHERE jmeno = ? OR email = ?");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Uživatel nalezen, ověříme heslo
        if (password_verify($heslo, $row['heslo'])) {
            // Heslo sedí -> Uložíme info do session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['jmeno'];
            
            // Přesměrujeme na hlavní stránku
            header("Location: index.php");
            exit();
        } else {
            $chyba = "Špatné heslo.";
        }
    } else {
        $chyba = "Uživatel s tímto jménem neexistuje.";
    }
}
include 'includes/header.php';
?>

<div class="container" style="max-width: 400px; margin: 50px auto;">
    <section class="clanek">
        <h2 style="text-align: center;">Přihlášení</h2>
        <?php if (isset($_GET['status']) && $_GET['status'] == 'uspech'): ?>
            <div id="uspech-box" style="
                background-color: #d4edda; 
                color: #155724; 
                padding: 15px; 
                margin-bottom: 20px; 
                border: 1px solid #c3e6cb; 
                border-radius: 5px; 
                text-align: center;
                transition: opacity 1s ease-out;">
                ✅ Registrace byla úspěšná! Můžeš se přihlásit.
            </div>

            <script>
                // Počkáme 3 vteřiny (3000 ms) a pak spustíme funkci
                setTimeout(function() {
                    var box = document.getElementById('uspech-box');
                    // 1. Zprůhledníme ho (fade out efekt)
                    box.style.opacity = '0';
            
                    // 2. Počkáme vteřinu na dokončení animace a pak ho úplně odstraníme, aby nezabíral místo
                    setTimeout(function() {
                        box.style.display = 'none';
                    }, 1000);
                }, 3000);
            </script>
        <?php endif; ?>

        <?php if($chyba): ?>
            <p style="color: red; text-align: center;"><?php echo $chyba; ?></p>
        <?php endif; ?>

        <form method="post" class="kontakt-formular">
            <div class="form-group">
                <label>Jméno nebo Email:</label>
                <input type="text" name="login" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Heslo:</label>
                <input type="password" name="heslo" class="form-control" required>
            </div>

            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Přihlásit se</button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            <p>Nemáš účet? <a href="register.php">Zaregistruj se</a></p>
            <p><a href="#" onclick="alert('Promiň, tohle zatím neumím naprogramovat, zkus si vzpomenout! 😄')">Zapomněl jsi heslo?</a></p>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>