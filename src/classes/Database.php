<?php
class Database {
    public $con;

    public function getConnection() {
        $this->con = mysqli_connect('mysql_db', 'root', 'toor', 'test_db');
        if (!$this->con) {
            die("Eroare conectare baza de date: " . mysqli_connect_error());
        }
        return $this->con;
    }
}
?>