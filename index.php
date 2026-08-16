<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Management System - Login & Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div>
                <h1>🥗 Food Management System</h1>
                <p style="margin: 0; opacity: 0.9;">Reduce Food Waste, Share with Community</p>
            </div>
        </div>
    </header>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-tabs">
                <button class="auth-tab active" id="loginTab" onclick="switchAuthTab('login')">Login</button>
                <button class="auth-tab" id="registerTab" onclick="switchAuthTab('register')">Register</button>
            </div>

            <?php
            require_once 'php/auth.php';
            ?>

            <!-- Login Form -->
            <form id="loginForm" class="auth-form active" method="POST" onsubmit="return validateLoginForm()">
                <h2>Welcome Back!</h2>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="loginUsername">Username</label>
                    <input type="text" id="loginUsername" name="username" placeholder="Enter your username" required>
                </div>

                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
                </div>

                <input type="hidden" name="action" value="login">
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <!-- Register Form -->
            <form id="registerForm" class="auth-form" method="POST" onsubmit="return validateRegisterForm()">
                <h2>Create Account</h2>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="regUsername">Username</label>
                    <input type="text" id="regUsername" name="username" placeholder="Choose a username" required>
                </div>

                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="regFullName">Full Name</label>
                    <input type="text" id="regFullName" name="full_name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="regPhone">Phone Number</label>
                    <input type="tel" id="regPhone" name="phone" placeholder="Enter your phone number">
                </div>

                <div class="form-group">
                    <label for="regCity">City</label>
                    <input type="text" id="regCity" name="city" placeholder="Enter your city">
                </div>

                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" name="password" placeholder="At least 6 characters" required>
                </div>

                <div class="form-group">
                    <label for="regConfirmPassword">Confirm Password</label>
                    <input type="password" id="regConfirmPassword" name="confirm_password" placeholder="Confirm your password" required>
                </div>

                <input type="hidden" name="action" value="register">
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>
        </div>

        <div style="text-align: center; margin-top: 2rem; color: var(--light-text);">
            <p>Join our community to reduce food waste and share surplus food with neighbors</p>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Food Management System - University of Liberal Arts Bangladesh | CSE 3120 Web Programming</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
