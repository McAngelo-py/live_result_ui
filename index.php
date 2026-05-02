<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hirang Pilipino – Modern Election Tracking</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<!-- LOADING SCREEN -->
<div id="loading-screen">
    <div class="loader-logo">Hirang <span>Pilipino</span></div>
    <div class="loader-bar-container">
        <div class="loader-bar"></div>
    </div>
    <div class="loader-text">Initializing Systems</div>
</div>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-logo">Hirang <span>Pilipino</span></div>
    <div class="navbar-links">
        <a href="index.php" class="nav-link active">Home</a>
        <a href="results.php" class="nav-link">Results</a>
        <a href="login.php" class="nav-link login">Watcher Login <span class="nav-badge">Live</span></a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <h1 class="hero-title">Hirang<br><span>Pilipino</span></h1>
    <p class="hero-sub">Empowering every Filipino through transparent, real-time barangay election tracking and secure digital voting.</p>
    <div class="hero-actions">
        <a href="vote.php" class="vote-btn">Cast Your Vote</a>
        <a href="results.php" class="results-btn">Monitor Results</a>
    </div>
</section>

<!-- FEATURE CARDS -->
<div class="feature-cards">
    <div class="fcard">
        <div class="fcard-icon">🗳️</div>
        <h3 class="fcard-title">Secure Voting</h3>
        <p class="fcard-desc">Advanced encryption ensuring your vote for barangay officials is protected and counted correctly.</p>
    </div>
    <div class="fcard">
        <div class="fcard-icon">📊</div>
        <h3 class="fcard-title">Live Analytics</h3>
        <p class="fcard-desc">Detailed data visualizations and real-time updates from every precinct across the nation.</p>
    </div>
    <div class="fcard">
        <div class="fcard-icon">🛡️</div>
        <h3 class="fcard-title">Verified Watchers</h3>
        <p class="fcard-desc">Accredited poll watchers provide an extra layer of transparency and manual verification.</p>
    </div>
</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> Hirang Pilipino. Para sa Bayan. All rights reserved.</p>
</footer>

<script src="main.js"></script>
</body>
</html>
