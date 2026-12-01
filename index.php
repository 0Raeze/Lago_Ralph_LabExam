<?php
session_start();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        'student@example.com' => [
            'name' => 'Demo Student',
            'email' => 'student@example.com',
            'password' => password_hash('Password123', PASSWORD_DEFAULT)
        ]
    ];
}

$errors = [];
$email = '';
$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required.';
    }

    if (empty($errors)) {
        $lookup_email = strtolower($email);
        if (isset($_SESSION['users'][$lookup_email]) && password_verify($password, $_SESSION['users'][$lookup_email]['password'])) {
            $_SESSION['logged_in_user'] = $_SESSION['users'][$lookup_email];
            header('Location: dashboard.php');
            exit;
        } else {
            $login_error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StudentPortal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-nav">
        <a href="index.php" class="brand">
            <div class="brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <div class="brand-text"><strong>Student</strong><span>Portal</span></div>
        </a>
        <div class="nav-pill">YOUR NEXT CHAPTER STARTS HERE</div>
    </header>

    <main class="main-wrapper">
        <div class="tagline">
            <span class="tagline-dot"></span> LEARN. CONNECT. GROW.
        </div>

        <div class="auth-container">
            <div class="card-badge">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>

            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p>Sign in to continue to your account</p>
            </div>

            <?php if (!empty($login_error)): ?>
                <div class="alert alert-error">
                    <?php echo $login_error; ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST" novalidate>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </span>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="you@example.com"
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                            class="<?php echo isset($errors['email']) ? 'input-error' : ''; ?>"
                        >
                    </div>
                    <?php if (isset($errors['email'])): ?>
                        <span class="error-text"><?php echo $errors['email']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password"
                            class="<?php echo isset($errors['password']) ? 'input-error' : ''; ?>"
                        >
                        <button type="button" class="toggle-password" onclick="togglePass('password')" aria-label="Toggle password">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <span class="error-text"><?php echo $errors['password']; ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-primary">Log In &rarr;</button>
            </form>

            <div class="auth-footer">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        </div>

        <div class="sub-card-note">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            Your learning journey, all in one place.
        </div>
    </main>

    <footer class="bottom-footer">
        <div>&copy; 2026 Student Portal. All rights reserved.</div>
        <div class="footer-right"><span class="tagline-dot"></span> Built for a brighter future</div>
    </footer>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>