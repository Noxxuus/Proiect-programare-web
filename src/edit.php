<?php
session_start();

// Securitate strictă
if (!isset($_SESSION["myusername"]) || $_SESSION["myusername"] !== 'artist_test') {
    header("Location: index.php");
    exit;
}
include "classes/Database.php";
include "classes/Artwork.php";

$db = new Database();
$con = $db->getConnection();
$artworkObj = new Artwork($con);

if (!isset($_POST["submit"])) {
    $record = $artworkObj->getArtworkById($_GET['id']);
} else {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $rec = $artworkObj->getArtworkById($id);

    // Algoritmul tău din laborator: dacă nu se pune o imagine nouă, se păstrează cea veche
    if (!empty($_FILES['image']['name'])) {
        $target = "images/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $target = $rec['image'];
    }

    $artworkObj->updateArtwork($id, $title, $target);
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="UTF-8"><title>Editează Operă</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container mt-5" style="max-width: 500px;"><div class="card p-4 shadow-sm">
    <h3>Editează Opera</h3>
    <form method="post" action="edit.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
        <div class="mb-3"><label>Titlu Nou</label><input type="text" name="title" class="form-control" value="<?php echo $record['title']; ?>"></div>
        <div class="mb-3"><label>Imagine Nouă (Opțional)</label><input type="file" name="image" class="form-control"><small class="text-muted">Lasă gol pentru a păstra imaginea actuală.</small></div>
        <button type="submit" name="submit" class="btn btn-warning w-100">Salvează Modificările</button>
    </form>
</div></div></body></html>