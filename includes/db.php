<?php
// Údaje z InfinityFree
$servername = "sql103.infinityfree.com"; // To je ten MySQL Host Name
$username = "if0_41057215";             // To je MySQL User Name
$password = "Hugisekboss123";  // Heslo z Client Area (krok 1)
$dbname = "if0_41057215_web";           // To je MySQL DB Name

// Vytvoření připojení (Na hostingu nepoužíváme port 3307, ten smažeme)
$conn = new mysqli($servername, $username, $password, $dbname);

// Kontrola
if ($conn->connect_error) {
    die("Připojení selhalo: " . $conn->connect_error);
}
?>