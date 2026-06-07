<?php
include "classes/Database.php";
include "classes/User.php";

$db = new Database();
$con = $db->getConnection();
$userObj = new User($con);

$usernameErr = $passwordErr = $numeErr = $prenumeErr = $telefonErr = $emailErr = "";
$username = $nume = $prenume = $telefon = $email = "";
$err = 0;

if (isset($_POST["submit"])) {
    // Validări preluate din register.php din laborator
    if (empty($_POST["username"])) { $usernameErr = "Username obligatoriu"; $err=1; } else { $username = $_POST["username"]; }
    if (empty($_POST["password"]) || strlen($_POST["password"]) < 4) { $passwordErr = "Parola prea scurtă"; $err=1; }
    
    if (empty($_POST["nume"])) { $numeErr = "Numele este obligatoriu"; $err=1; } 
    else { $nume = $_POST["nume"]; if (!preg_match("/^[a-zA-Z ]*$/", $nume)) { $numeErr = "Doar litere și spații"; $err=1; } }

    if (empty($_POST["prenume"])) { $prenumeErr = "Prenumele este obligatoriu"; $err=1; } 
    else { $prenume = $_POST["prenume"]; if (!preg_match("/^[a-zA-Z ]*$/", $prenume)) { $prenumeErr = "Doar litere și spații"; $err=1; } }

    if (empty($_POST["telefon"])) { $telefonErr = "Telefon obligatoriu"; $err=1; } 
    else { $telefon = $_POST["telefon"]; if (!preg_match("/^[0-9]*$/", $telefon) || strlen($telefon) != 10) { $telefonErr = "Trebuie 10 cifre"; $err=1; } }

    if (empty($_POST["email"])) { $emailErr = "Email obligatoriu"; $err=1; } 
    else { $email = $_POST["email"]; if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $emailErr = "Format email invalid"; $err=1; } }

    // Procesare imagine profil (Din register4.php)
    $image_name = "";
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0 && $err == 0) {
        $image_name = "images/" . time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_name);
    }

    // Salvare dacă nu sunt erori
    if ($err == 0) {
        if ($userObj->register($username, $_POST["password"], $nume, $prenume, $telefon, $email, $image_name)) {
            echo "<script>alert('Cont creat cu succes!'); window.location.href='login.php';</script>";
        } else {
            echo "Eroare la înregistrare: " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8"><title>Înregistrare Artist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 600px;">
    <div class="card p-4 shadow-sm">
        <h2 class="text-center mb-4">Creează Cont de Artist</h2>
        <form method="post" action="register.php" enctype="multipart/form-data">
            <div class="mb-3"><label>Username:</label><input type="text" name="username" class="form-control" value="<?php echo $username; ?>"><span class="text-danger"><?php echo $usernameErr; ?></span></div>
            <div class="mb-3"><label>Parolă:</label><input type="password" name="password" class="form-control"><span class="text-danger"><?php echo $passwordErr; ?></span></div>
            <div class="mb-3"><label>Nume:</label><input type="text" name="nume" class="form-control" value="<?php echo $nume; ?>"><span class="text-danger"><?php echo $numeErr; ?></span></div>
            <div class="mb-3"><label>Prenume:</label><input type="text" name="prenume" class="form-control" value="<?php echo $prenume; ?>"><span class="text-danger"><?php echo $prenumeErr; ?></span></div>
            <div class="mb-3"><label>Telefon:</label><input type="text" name="telefon" class="form-control" value="<?php echo $telefon; ?>"><span class="text-danger"><?php echo $telefonErr; ?></span></div>
            <div class="mb-3"><label>Email:</label><input type="text" name="email" class="form-control" value="<?php echo $email; ?>"><span class="text-danger"><?php echo $emailErr; ?></span></div>
            <div class="mb-3"><label>Imagine Profil:</label><input type="file" name="image" class="form-control"></div>
            <button type="submit" name="submit" class="btn btn-success w-100">Înregistrează-te</button>
        </form>
    </div>
</div>
</body>
</html>