<?php
session_start();
// Zrušíme všechny proměnné v session
$_SESSION = array();

// Pokud se používají cookies pro session, smažeme i je (pro jistotu)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Zničíme session
session_destroy();

// Přesměrujeme na hlavní stránku
header("Location: index.php");
exit();
?>