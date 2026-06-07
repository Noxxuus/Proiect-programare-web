<?php
session_start();
include "classes/Database.php";
include "classes/User.php";

$db = new Database();
$con = $db->getConnection();
$userObj = new User($con);

$msg = "";

if (isset($_POST["Submit"])) {
    $captcha = $_POST['captcha'];
    $correctsum = $_POST['correctsum'];

    if ($captcha != $correctsum) {
        $msg = "Suma introdusă este incorectă!";
    } else {
        $username_input = $_POST['myusername'];
        $user = $userObj->login($username_input, $_POST['mypassword']);
        
        if ($user) {
            // 1. Setăm sesiunea normală
            $_SESSION["myusername"] = $user['username'];
            $_SESSION["user_avatar"] = $user['imagine'];

            // 2. LOGICA PENTRU RĂMÂI LOGAT (Persistent Login)
            if (isset($_POST['remember'])) {
                // Setează un cookie persistent valabil 30 de zile
                setcookie("remember_me_user", $user['username'], time() + (60 * 60 * 24 * 30), "/");
            } else {
                // Dacă nu s-a bifat, ne asigurăm că ștergem un eventual cookie vechi
                if (isset($_COOKIE['remember_me_user'])) {
                    setcookie("remember_me_user", "", time() - 3600, "/");
                }
            }

            header("location: index.php");
            exit;
        } else {
            $msg = "Username sau Parolă greșită!";
        }
    }
}

if (isset($_GET['eroare']) && $_GET['eroare'] == 'acces_interzis') {
    $msg = "Doar administratorul (artist_test) are acces în Dashboard!";
}

$number1 = rand(1,9);
$number2 = rand(1,9);
$sum = $number1 + $number2;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8"><title>Autentificare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 400px;">
    <div class="card p-4 shadow-sm">
        <h3 class="text-center mb-3">Autentificare</h3>
        
        <?php if(!empty($msg)) { echo "<div class='alert alert-danger'>$msg</div>"; } ?>

        <form method="post" action="login.php">
            <div class="mb-3">
                <label>Username</label>
                <input name="myusername" type="text" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input name="mypassword" type="password" class="form-control" required>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                <label class="form-check-label" for="rememberMe">Rămâi conectat</label>
            </div>
            
            <div class="mb-3 p-2 bg-warning-subtle text-center rounded">
                <label class="form-label">Siguranță: Cât face <strong><?php echo "$number1 + $number2"; ?></strong>?</label>
                <input type="hidden" name="correctsum" value="<?php echo $sum; ?>"/>
                <input type="text" name="captcha" class="form-control text-center" required placeholder="Suma">
            </div>

            <input type="submit" name="Submit" value="Login" class="btn btn-primary w-100">
        </form>
        <div class="text-center mt-3"><a href="register.php">Nu ai cont? Înregistrare</a></div>
    </div>
</div>
</body>
</html>