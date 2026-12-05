<?php
// Nejdřív PHP logika (zpracování formuláře)
include 'includes/db.php';
$chyba = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jmeno = $_POST['jmeno'];
    $email = $_POST['email'];
    $heslo1 = $_POST['heslo1'];
    $heslo2 = $_POST['heslo2'];

    // 1. Kontrola: Shodují se hesla?
    if ($heslo1 !== $heslo2) {
        $chyba = "Hesla se neshodují!";
    } 
    // 2. Kontrola: Délka hesla (min 5 znaků)
    elseif (strlen($heslo1) < 5) {
        $chyba = "Heslo musí mít alespoň 5 znaků.";
    }
    // 3. Kontrola: Velké písmeno (regulární výraz)
    elseif (!preg_match('/[A-Z]/', $heslo1)) {
        $chyba = "Heslo musí obsahovat alespoň jedno velké písmeno.";
    }
    else {
        // Vše OK -> Zašifrujeme heslo a uložíme
        $zasifrovane_heslo = password_hash($heslo1, PASSWORD_DEFAULT);
        
        // Vložíme do databáze (používáme prepare statement kvůli bezpečnosti)
        $stmt = $conn->prepare("INSERT INTO uzivatele (jmeno, email, heslo) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $jmeno, $email, $zasifrovane_heslo);

        if ($stmt->execute()) {
            // Povedlo se -> přesměruj na přihlášení s parametrem status
        header("Location: login.php?status=uspech");
        exit();
        } else {
            $chyba = "Někdo s tímto jménem nebo emailem už existuje.";
        }
        $stmt->close();
    }
}
include 'includes/header.php';
?>

<div class="container" style="max-width: 400px; margin: 50px auto;"> <section class="clanek">
        <h2 style="text-align: center;">Registrace nového účtu</h2>
        
        <?php if($chyba): ?>
            <p style="color: red; text-align: center; font-weight: bold;"><?php echo $chyba; ?></p>
        <?php endif; ?>

        <form method="post" class="kontakt-formular">
            <div class="form-group">
                <label>Uživatelské jméno:</label>
                <input type="text" name="jmeno" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Heslo:</label>
                <input type="password" name="heslo1" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Heslo znovu:</label>
                <input type="password" name="heslo2" class="form-control" required>
            </div>

            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Zaregistrovat se</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Už máš účet? <a href="login.php">Přihlaš se zde</a>
        </p>
    </section>
</div>

<?php include 'includes/footer.php'; ?>