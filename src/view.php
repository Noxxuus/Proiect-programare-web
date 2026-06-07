<?php
session_start(); // Pornim sesiunea și aici pentru a citi starea utilizatorului
if (!isset($_SESSION["myusername"]) && isset($_COOKIE["remember_me_user"])) {
    $_SESSION["myusername"] = $_COOKIE["remember_me_user"];
}
include "classes/Database.php";
include "classes/Artwork.php";

$db = new Database();
$con = $db->getConnection();
$artworkObj = new Artwork($con);

$row = $artworkObj->getArtworkById($_GET['id']);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Vizualizare Operă - <?php echo htmlspecialchars($row['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
       <a class="navbar-brand" href="index.php">
    <img src="assets/img/logo.png" alt="Logo Portal Artă" style="height: 45px; width: auto; display: block;">
</a>
        <div>
            <?php if (isset($_SESSION["myusername"])): ?>
                <?php if ($_SESSION["myusername"] === 'artist_test'): ?>
                    <a href="dashboard.php" class="btn btn-outline-success me-2">Panou CRUD (Dashboard)</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-danger">Ieșire (<?php echo htmlspecialchars($_SESSION["myusername"]); ?>)</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light me-2">Autentificare</a>
                <a href="register.php" class="btn btn-warning">Înregistrare</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container my-5 flex-grow-1 text-center">
    <div class="card p-4 shadow-sm mx-auto" style="max-width: 600px;">
        <h1 class="mb-3 fw-bold text-dark"><?php echo $row['title']; ?></h1>
        <img src="<?php echo $row['image']; ?>" class="img-fluid rounded mb-4 shadow-sm" style="max-height: 450px; object-fit: contain;" alt="Artă">
        <div>
            <a href="index.php" class="btn btn-secondary">Înapoi la Galerie</a>
        </div>
    </div>
</main>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2026 Portal de Artă Interactivă.</p>
</footer>
</body>
</html>