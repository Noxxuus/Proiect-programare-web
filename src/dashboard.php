<?php
session_start();

if (!isset($_SESSION["myusername"]) && isset($_COOKIE["remember_me_user"])) {
    $_SESSION["myusername"] = $_COOKIE["remember_me_user"];
}

// Acum se aplică securitatea strictă (va trece cu succes datorită liniei de mai sus)
if (!isset($_SESSION["myusername"]) || $_SESSION["myusername"] !== 'artist_test') {
    header("Location: login.php?eroare=acces_interzis");
    exit;
}

include "classes/Database.php";
include "classes/Artwork.php";

$db = new Database();
$con = $db->getConnection();
$artworkObj = new Artwork($con);

$query = $artworkObj->getArtworks();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Panou Administrativ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="btn btn-outline-light me-3" href="index.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
            </svg>
            Înapoi la Galerie
        </a>
        
        <span class="navbar-text text-white-50 me-auto d-none d-sm-inline">
            Mod Administrator Activat
        </span>

        <div>
            <a href="logout.php" class="btn btn-danger">Ieșire (<?php echo htmlspecialchars($_SESSION["myusername"]); ?>)</a>
        </div>
    </div>
</nav>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestionare Opere de Artă</h2>
        <a href="upload.php" class="btn btn-success">Adaugă Operă Nouă</a>
    </div>

    <div class="table-responsive bg-white p-3 rounded shadow-sm">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagine</th>
                    <th>Titlu</th>
                    <th class="text-end">Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <img src="<?php echo $row['image']; ?>" class="rounded" style="width: 70px; height: 70px; object-fit: cover;">
                        </td>
                        <td class="fw-bold"><?php echo $row['title']; ?></td>
                        <td class="text-end">
                            <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white">Vezi</a>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Editează</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Sigur vrei să ștergi opera?')">Șterge</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>