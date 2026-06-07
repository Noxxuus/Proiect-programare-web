<?php
class User {
    private $con;

    public function __construct($db_conn) {
        $this->con = $db_conn;
    }

    // Înregistrare utilizator cu avatar
    public function register($username, $password, $nume, $prenume, $telefon, $email, $image_name) {
        $pass = md5($password); // Folosește md5 exact ca în check_login4.php
        $sql = "INSERT INTO users (username, password, nume, prenume, telefon, email, imagine) 
                VALUES ('$username', '$pass', '$nume', '$prenume', '$telefon', '$email', '$image_name')";
        return mysqli_query($this->con, $sql);
    }

    // Autentificare utilizator
    public function login($username, $password) {
        $pass = md5($password);
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$pass'";
        $result = mysqli_query($this->con, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            return mysqli_fetch_array($result); // Returnează datele utilizatorului gasit
        }
        return false;
    }
}
?>