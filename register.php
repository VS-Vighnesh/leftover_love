<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Leftover_Love</title>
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
                <h2 class="auth-title">Join the Movement</h2>
                <p class="auth-subtitle">Register to start sharing love through food</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div style="background: #ffe6e6; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <?php 
                        if($_GET['error'] == 'email_exists') echo 'This email is already registered';
                        if($_GET['error'] == 'registration_failed') echo 'Registration failed. Please try again.';
                    ?>
                </div>
            <?php endif; ?>

            <form action="backend/register_process.php" method="POST" id="registerForm">
                <div class="form-group">
                    <label for="name">Organization Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your organization name" required>
                </div>

                <div class="form-group">
                    <label for="role">I am a...</label>
                    <select id="role" name="role" required>
                        <option value="">Select your role</option>
                        <option value="restaurant">Restaurant / Food Supplier</option>
                        <option value="receiver">Orphanage / Old Age Home</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                </div>

                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" placeholder="Enter your city" required>
                </div>

                <div class="form-group">
                    <label for="area">Area / Locality</label>
                    <input type="text" id="area" name="area" placeholder="Enter your area" required>
                </div>

                <div class="form-group">
                    <label for="address">Full Address</label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" required></textarea>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password (min 6 characters)" required minlength="6">
                </div>

                <button type="submit" class="btn-submit">♥ Register</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </div>
    </div>

    <script src="js/theme.js"></script>
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long');
            }
        });
    </script>
</body>
</html>