<?php
session_start();

// Securitate strictă
if (!isset($_SESSION["myusername"]) || $_SESSION["myusername"] !== 'artist_test') {
    header("Location: index.php");
    exit;
}

include "classes/Database.php";
include "classes/Artwork.php";

if(isset($_GET['id'])) {
    $db = new Database();
    $con = $db->getConnection();
    $artworkObj = new Artwork($con);

    $artworkObj->deleteArtwork($_GET['id']);
}
header('location: dashboard.php');
exit;
?>