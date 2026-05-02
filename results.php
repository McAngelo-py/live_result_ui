<?php
require_once 'db.php';
$barangays = getBarangayData();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Results – Hirang Pilipino</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="fade-in-up">

<!-- LOADING SCREEN -->
<div id="loading-screen">
    <div class="loader-logo">Hirang <span>Pilipino</span></div>
    <div class="loader-bar-container">
        <div class="loader-bar"></div>
    </div>
    <div class="loader-text">Fetching Election Data</div>
</div>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-logo">Hirang <span>Pilipino</span></div>
    <div class="navbar-links">
        <a href="index.php" class="nav-link">Home</a>
        <a href="results.php" class="nav-link active">Results</a>
        <a href="login.php" class="nav-link login">Watcher Login <span class="nav-badge">Live</span></a>
    </div>
</nav>

<!-- LIVE RESULTS -->
<section id="live" class="live-section" style="margin-top: 60px;">
    
    <div class="results-header-info">
        <div class="section-header" style="justify-content: center; border-bottom: none; margin-bottom: 10px;">
            <div class="live-dot"></div>
            <span class="live-label">Official Real-time Tally</span>
        </div>
        <h2 class="results-title">Election Summary</h2>
        <p class="results-subtitle">A graphic representation of current vote shares per candidate.</p>
    </div>

    <!-- FILTER & SEARCH UI -->
    <div class="filter-search-container fade-in-up">
        <div class="filter-tabs">
            <button class="filter-btn active" data-filter="all">All Elections</button>
            <button class="filter-btn" data-filter="barangay">Barangay</button>
            <button class="filter-btn" data-filter="sk">SK (Youth)</button>
        </div>
        <div class="search-box">
            <input type="text" id="brgy-search" placeholder="Search Barangay name...">
            <span class="search-icon">🔍</span>
        </div>
    </div>

    <div class="brgy-grid">
        <?php foreach ($barangays as $brgy): ?>
            <?php
                $total_votes = array_sum(array_column($brgy['candidates'], 'votes'));
                // Sort candidates by votes descending
                usort($brgy['candidates'], function($a, $b) {
                    return $b['votes'] <=> $a['votes'];
                });
                
                // Calculate precinct percentage
                $p_parts = explode('/', $brgy['precincts']);
                $p_pct = round(($p_parts[0] / $p_parts[1]) * 100);
            ?>
            <div class="brgy-card stagger-item" data-type="<?= $brgy['type'] ?>" data-name="<?= strtolower($brgy['name']) ?>">

                <!-- Simple Header -->
                <div class="brgy-card-header">
                    <h3 class="brgy-name"><?= htmlspecialchars($brgy['name']) ?></h3>
                    <span class="brgy-meta"><?= number_format($total_votes) ?> Total Votes Counted</span>
                </div>

                <!-- Vote Share Visuals -->
                <div class="vote-share-list">
                    <?php foreach ($brgy['candidates'] as $rank => $c): ?>
                        <?php $pct = $total_votes > 0 ? round(($c['votes'] / $total_votes) * 100) : 0; ?>
                        <div class="vote-share-item">
                            
                            <!-- Candidate Info & Text Data -->
                            <div class="cand-header">
                                <div class="cand-identity">
                                    <span class="cand-name-big"><?= htmlspecialchars($c['name']) ?></span>
                                    <?php if ($rank === 0): ?>
                                        <span class="winner-badge">Leading</span>
                                    <?php endif; ?>
                                </div>
                                <div class="vote-stats-big">
                                    <span class="vote-count-big"><?= number_format($c['votes']) ?></span>
                                    <span class="vote-pct-big"><?= $pct ?>% of total</span>
                                </div>
                            </div>

                            <!-- Graphic Representation (Horizontal Bar) -->
                            <div class="graphic-bar-container">
                                <div class="graphic-bar-fill" 
                                     style="width: 0%; background: <?= $c['color'] ?>;"
                                     data-width="<?= $pct ?>">
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Card Footer / Precinct Progress -->
                <div class="card-progress-info">
                    <div class="progress-label">
                        <span>Precincts Reported</span>
                        <span><?= $brgy['precincts'] ?> (<?= $p_pct ?>%)</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: <?= $p_pct ?>%;"></div>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> Hirang Pilipino. Para sa Bayan. All rights reserved.</p>
</footer>

<script src="main.js"></script>
</body>
</html>
