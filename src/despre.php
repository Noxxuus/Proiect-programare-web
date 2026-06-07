<?php
session_start();
if (!isset($_SESSION["myusername"]) && isset($_COOKIE["remember_me_user"])) {
    $_SESSION["myusername"] = $_COOKIE["remember_me_user"];
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Despre Noi - Portal de Artă</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #artCanvas {
            border: 2px solid #333;
            background-color: #fff;
            cursor: crosshair;
            width: 100%;
            max-width: 500px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
    <img src="assets/img/logo.png" alt="Logo Portal Artă" style="height: 45px; width: auto; display: block;">
</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link active" href="despre.php">Despre</a>
        </div>
        <div>
            <?php if (isset($_SESSION["myusername"])): ?>
                <?php if ($_SESSION["myusername"] === 'artist_test'): ?>
                    <a href="dashboard.php" class="btn btn-outline-success me-2">Panou CRUD</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-danger">Ieșire (<?php echo htmlspecialchars($_SESSION["myusername"]); ?>)</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light me-2">Autentificare</a>
                <a href="register.php" class="btn btn-warning">Înregistrare</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<header class="bg-dark text-white text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Despre Proiectul Nostru</h1>
        <p class="lead">Locația atelierului nostru și interacțiune creativă</p>
    </div>
</header>

<main class="container my-5 pb-5">
    <div class="row g-4">
        <div class="col-md-5">
            <h3 class="fw-bold mb-3">Atelierul Central de Artă</h3>
            <p>Portalul nostru de Artă Interactivă aduce artiștii independenți mai aproape de publicul larg prin expoziții virtuale.</p>
            <ul class="list-unstyled">
                <li>📍 <strong>Adresă:</strong> Bulevardul Carol I 11, 700506 Iași</li>
                <li>📞 <strong>Telefon:</strong> 0232 201 000</li>
            </ul>
        </div>
        
        <div class="col-md-7">
            <div class="card shadow-sm p-2">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2712.276370364594!2d27.570659826964008!3d47.172025271153196!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40cafb61af5ef507%3A0x95f1e37c73c23e74!2sAlexandru%20Ioan%20Cuza%20University!5e0!3m2!1sen!2sro!4v1779749675069!5m2!1sen!2sro" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
<h3 class="fw-bold mb-3">Timelapse</h3>

<iframe 
width="560" 
height="315" 
src="https://www.youtube.com/embed/0sL8Td6HiNQ?si=qqBqDJE-kMdffXgQ" 
title="YouTube video player" 
frameborder="0" 
allow="accelerometer; 
autoplay; 
clipboard-write; 
encrypted-media; 
gyroscope; 
picture-in-picture; 
web-share" 
referrerpolicy="strict-origin-when-cross-origin" 
allowfullscreen>

</iframe>
<h3 class="fw-bold mb-3">Today's meme</h3>

<video controls width="400">

    <source src="media/Screaming man.mp4" type="video/mp4">


</video>
<h3 class="fw-bold mb-3">Today's song</h3>

<audio controls>

    <source src="media/Deftones - My Own Summer.mp3" type="audio/mp3">


</audio>
</main>
    <div class="row mt-5">
        <div class="col-12 text-center">
            <h4 class="fw-bold">Desenează ceva:</h4>
            <canvas id="artCanvas" width="500" height="250"></canvas>
            <br>
            <button class="btn btn-danger mt-2" onclick="clearCanvas()">Șterge tot</button>
        </div>
    </div>
</main>



<script>
    const canvas = document.getElementById('artCanvas');
    const ctx = canvas.getContext('2d');
    let drawing = false;

    ctx.strokeStyle = '#000';
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';

    function getMousePos(e) {
        const rect = canvas.getBoundingClientRect();
        return { x: e.clientX - rect.left, y: e.clientY - rect.top };
    }

    canvas.addEventListener('mousedown', (e) => {
        drawing = true;
        const pos = getMousePos(e);
        ctx.moveTo(pos.x, pos.y);
        ctx.beginPath();
    });

    canvas.addEventListener('mousemove', (e) => {
        if (!drawing) return;
        const pos = getMousePos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    });

    canvas.addEventListener('mouseup', () => { drawing = false; });
    canvas.addEventListener('mouseleave', () => { drawing = false; });

    function clearCanvas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
</script>
</body>
</html>