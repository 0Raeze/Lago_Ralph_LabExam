<?php
session_start();

if (!isset($_SESSION['logged_in_user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['logged_in_user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - StudentPortal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-nav">
        <a href="dashboard.php" class="brand">
            <div class="brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <div class="brand-text"><strong>Student</strong><span>Portal</span></div>
        </a>
        <div class="nav-pill">AUTHENTICATED SESSION</div>
    </header>

    <main class="main-wrapper">
        <div class="tagline">
            <span class="tagline-dot"></span> LEARN. CONNECT. GROW.
        </div>

        <div class="auth-container">
            <div class="alert alert-success">
                <strong>Login Successful!</strong> Welcome to your Student Portal.
            </div>
            <div class="auth-header">
                <h1>Hello, <?php echo $user['name']; ?>!</h1>
                <p>Signed in as <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <a href="logout.php" class="btn-primary" style="text-decoration: none;">Log Out &rarr;</a>
        </div>
    </main>

    <footer class="bottom-footer">
        <div>&copy; 2026 Student Portal. All rights reserved.</div>
        <div class="footer-right"><span class="tagline-dot"></span> Built for a brighter future</div>
    </footer>
</body>
</html>