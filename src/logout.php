<?php
session_start();

// 1. Distrugem sesiunea din server
session_unset();
session_destroy();

// 2. Ștergem cookie-ul persistent de „Rămâi conectat” (punem timp în trecut)
if (isset($_COOKIE['remember_me_user'])) {
    setcookie("remember_me_user", "", time() - 3600, "/");
}

// Redirecționăm utilizatorul la pagina de start
header("Location: index.php");
exit;
?>