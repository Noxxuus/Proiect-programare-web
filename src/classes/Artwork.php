<?php
class Artwork {
    private $con;

    public function __construct($db_conn) {
        $this->con = $db_conn;
    }

    // Salvare Operă (Din save3.php)
    public function addArtwork($title, $target_file) {
        $sql = "INSERT INTO images (image, title) VALUES ('$target_file', '$title')";
        return mysqli_query($this->con, $sql);
    }

    // Afișare / Căutare (Din index3.php)
    public function getArtworks($search = "") {
        if (!empty($search)) {
            $sql = "SELECT * FROM images WHERE title LIKE '%$search%'";
        } else {
            $sql = "SELECT * FROM images";
        }
        return mysqli_query($this->con, $sql);
    }

    // Preluare o singură operă după ID (Din edit3.php / view3.php)
    public function getArtworkById($id) {
        $sql = "SELECT * FROM images WHERE id='$id'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_array($result);
    }

    // Modificare Operă (Din edit3.php)
    public function updateArtwork($id, $title, $target_file) {
        $sql = "UPDATE images SET title='{$title}', image='{$target_file}' WHERE id='{$id}'";
        return mysqli_query($this->con, $sql);
    }

    // Ștergere Operă și Fișier (Din delete3.php)
    public function deleteArtwork($id) {
        $row = $this->getArtworkById($id);
        if ($row && file_exists($row["image"])) {
            unlink($row["image"]); // Șterge fizic poza de pe disc
        }
        $sql = "DELETE FROM images WHERE id='$id'";
        return mysqli_query($this->con, $sql);
    }
}
?>