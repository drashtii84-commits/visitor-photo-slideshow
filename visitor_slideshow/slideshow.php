<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Welcome Display</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="background-glow"></div>

<header class="top-bar">
    <div class="brand">
        <span class="brand-icon">✦</span>
        <div>
            <h2>WELCOME</h2>
            <p>We're glad you're here</p>
        </div>
    </div>

    <div class="datetime">
        <div id="clock">00:00:00</div>
        <div id="date"></div>
    </div>
</header>

<main class="slideshow-container">

    <div class="welcome-heading">
        <p class="small-heading">A WARM WELCOME TO YOU</p>
        <h1>Our Valued Visitors</h1>
        <p class="subtitle">Every visit makes our place special.</p>
    </div>

    <div class="photo-section">

        <button class="nav-btn" id="prevBtn">❮</button>

        <div class="photo-card" id="photoCard">
            <div class="photo-wrapper">
                <img id="visitorPhoto" src="" alt="Visitor Photo">
            </div>

            <div class="visitor-info">
                <h2 id="visitorName">Welcome!</h2>
                <p>Thank you for visiting us</p>
            </div>
        </div>

        <button class="nav-btn" id="nextBtn">❯</button>

    </div>

    <div class="slideshow-footer">

        <div class="photo-counter" id="photoCounter">0 / 0</div>

        <div class="progress-container">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <div class="controls">
            <button id="pauseBtn">Ⅱ Pause</button>
            <button id="fullscreenBtn">⛶ Full Screen</button>
        </div>

    </div>

    <div class="empty-message" id="emptyMessage">
        <div class="empty-icon">✦</div>
        <h2>Welcome to Our Place</h2>
        <p>We look forward to making your visit memorable.</p>
    </div>

</main>

<footer>
    <p>THANK YOU FOR BEING WITH US</p>
</footer>

<script src="js/slideshow.js"></script>

</body>
</html>