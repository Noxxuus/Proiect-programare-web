<?php
session_start();

// Securitate strictă
if (!isset($_SESSION["myusername"]) || $_SESSION["myusername"] !== 'artist_test') {
    header("Location: index.php");
    exit;
}
include "classes/Database.php";
include "classes/Artwork.php";

if (isset($_POST['upload'])) {
    $db = new Database();
    $con = $db->getConnection();
    $artworkObj = new Artwork($con);

    // Salvare denumire unică exact ca în save3.php-ul tău
    $target = "images/" . md5(uniqid(time())) . basename($_FILES['image']['name']);
    $title = $_POST['text'];

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $artworkObj->addArtwork($title, $target);
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Eroare la încărcarea fișierului.";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="UTF-8"><title>Adaugă Operă</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container mt-5" style="max-width: 500px;"><div class="card p-4 shadow-sm">
    <h3 class="mb-4">Adaugă o Operă Nouă</h3>
    <form method="post" action="upload.php" enctype="multipart/form-data">
        <div class="mb-3"><label>Titlu Operă</label><input type="text" name="text" class="form-control" required></div>
        <div class="mb-3"><label>Fișier Imagine</label><input type="file" name="image" class="form-control" required></div>
        <button type="submit" name="upload" class="btn btn-success w-100">Urcă Imaginea</button>
    </form>
</div></div></body></html>