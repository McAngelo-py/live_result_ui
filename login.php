<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watcher Login – Hirang Pilipino</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="login-page">

<!-- LOADING SCREEN -->
<div id="loading-screen">
    <div class="loader-logo">Hirang <span>Pilipino</span></div>
    <div class="loader-bar-container">
        <div class="loader-bar"></div>
    </div>
    <div class="loader-text">Securing Connection</div>
</div>

<div class="login-container fade-in-up">
    <div class="login-card">
        <div class="login-header">
            <a href="index.php" class="back-link">← Back to Home</a>
            <div class="login-logo">Hirang <span>Pilipino</span></div>
            <h1 class="login-title">Watcher Access</h1>
            <p class="login-subtitle">Please enter your credentials to access the poll monitoring dashboard.</p>
        </div>

        <form action="#" class="login-form">
            <div class="form-group">
                <label for="watcher-id">Watcher ID</label>
                <div class="input-wrapper">
                    <span class="input-icon">🆔</span>
                    <input type="text" id="watcher-id" placeholder="Enter your ID" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Security Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" placeholder="••••••••" required>
                    <button type="button" id="toggle-password" class="toggle-password" title="Show/Hide Password">👁️</button>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox"> <span>Remember session</span>
                </label>
                <a href="forgot-password.php" class="forgot-pass">Forgot Password?</a>
            </div>

            <button type="submit" class="login-btn">Secure Login</button>
        </form>

        <div class="login-footer">
            <p>Authorized personnel only. Access is monitored and recorded for security purposes.</p>
        </div>
    </div>
    
    <div class="login-visual">
        <div class="visual-content">
            <h3>Protecting the Vote</h3>
            <p>Your role as a watcher ensures transparency and integrity in our democratic process.</p>
        </div>
    </div>
</div>

<script src="main.js"></script>
</body>
</html>
