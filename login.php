<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Leftover_Love</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <a href="index.html" class="back-link">← Back to Home</a>
            
            <!-- Theme Toggle -->
            <div style="text-align: right; margin-bottom: 10px;">
                <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">🌙</button>
            </div>
            
            <div class="auth-header">
                <div class="logo">
                    <span class="logo-icon">🍜</span>
                    <span class="logo-text">Leftover_<span class="highlight">Love</span></span>
                </div>
                <h2 class="auth-title">Welcome Back</h2>
                <p class="auth-subtitle">Login to continue making a difference</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div style="background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <?php 
                        if($_GET['error'] == 'invalid') echo 'Invalid email or password';
                        if($_GET['error'] == 'pending') echo 'Your account is pending approval. Please wait for admin verification.';
                    ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    Registration successful! Please wait for admin approval.
                </div>
            <?php endif; ?>

            <form action="backend/login_process.php" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn-submit">♥ Login</button>
            </form>

            <div class="auth-footer">
                Don't have an account? <a href="register.php">Register</a>
            </div>

            <div class="demo-credentials">
                <h4>Demo Credentials:</h4>
                <p><strong>Admin:</strong> admin@leftoverlove.org / admin123</p>
                <p><strong>Restaurant:</strong> supplier@demo.com / demo123</p>
                <p><strong>Receiver:</strong> user@demo.com / demo123</p>
            </div>
        </div>
    </div>

    <script src="js/theme.js"></script>
</body>
</html>