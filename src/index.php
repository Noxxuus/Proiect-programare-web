<?php
session_start(); // Pornim sesiunea pentru a verifica dacă utilizatorul este logat
if (!isset($_SESSION["myusername"]) && isset($_COOKIE["remember_me_user"])) {
    $_SESSION["myusername"] = $_COOKIE["remember_me_user"];
    // Opțional, poți reface și avatarul aici dacă e necesar, sau îl lași simplu
}
$visits = 1;
if(isset($_COOKIE["visits"])) {
    $visits = (int)$_COOKIE["visits"];
}
setcookie("visits", $visits + 1, time() + 60 * 60 * 24 * 30);

include "classes/Database.php";
include "classes/Artwork.php";

$db = new Database();
$con = $db->getConnection();
$artworkObj = new Artwork($con);

$search = isset($_GET['search']) ? $_GET['search'] : "";
$query = $artworkObj->getArtworks($search);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Portal de Artă Interactivă</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
    <img src="assets/img/logo.png" alt="Logo Portal Artă" style="height: 45px; width: auto; display: block;">
        </a>
        <div class="navbar-nav me-auto">
            <a class="nav-link text-white-50" href="despre.php">Despre</a>
        </div>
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

<header class="bg-success text-white text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Expoziție Virtuală</h1>
        <p class="lead">Descoperă operele artiștilor noștri independenți</p>
        
        <form method="get" action="index.php" class="row g-2 justify-content-center mt-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Caută o operă..." value="<?php echo $search; ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-light">Caută</button>
            </div>
        </form>
    </div>
</header>

<main class="container my-5 pb-5">
    <div class="row">
        <?php if(mysqli_num_rows($query) == 0): ?>
            <div class="col-12 text-center"><p class="text-muted">Nu s-au găsit opere de artă.</p></div>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_array($query)) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo $row['image']; ?>" class="card-img-top" style="height: 250px; object-fit: cover;" alt="Artă">
                    
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold"><?php echo $row['title']; ?></h5>
                        
                        <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary mb-3 w-100">Vizualizează</a>
                        
                        <hr>

                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <button class="btn btn-link p-0 text-secondary btn-like" data-id="<?php echo $row['id']; ?>" style="text-decoration: none; border: none; background: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-heart-fill interaction-heart" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                                </svg>
                            </button>
                            
                            <button class="btn btn-sm btn-outline-primary btn-share" data-id="<?php echo $row['id']; ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-share me-1" viewBox="0 0 16 16">
                                    <path d="M13.5 1a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.5 2.5 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5m-8.5 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m11 5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3"/>
                                </svg> Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<footer class="bg-dark text-white text-center py-3 fixed-bottom shadow-lg">
    <div class="container">
        <p class="mb-0">© 2026 Portal de Artă Interactivă.</p>
        <small class="text-warning">Ați vizitat această pagină de <?php echo $visits; ?> ori!</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/main.js"></script>

</body>
</html>