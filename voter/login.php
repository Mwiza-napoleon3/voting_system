<?php
session_start();
require_once '../config.php';

// Redirect if already logged in
if (isset($_SESSION['voter_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    // Query voter from database using email
    $query = "SELECT * FROM voters WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $voter = mysqli_fetch_assoc($result);
        
        // Verify password
        if (password_verify($password, $voter['password'])) {
            // Set session variables
            $_SESSION['voter_id'] = $voter['id'];
            $_SESSION['voter_name'] = $voter['name'];
            $_SESSION['voter_email'] = $voter['email'];
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Login - E-Voting System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <!-- Navigation Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-vote-yea"></i>
                    <h2>E-Voting System</h2>
                </div>
                <nav class="header-nav">
                    <a href="../index.php" class="nav-link">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="../signup.php" class="nav-link">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Login Section -->
    <section class="login-section">
        <div class="container">
            <div class="login-container">
                <!-- Left Side - Info -->
                <div class="login-info">
                    <div class="info-content">
                        <h1>Welcome Back!</h1>
                        <p>Login to access your voter dashboard and participate in active elections.</p>
                        
                        <div class="features-list">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Secure Login</h4>
                                    <p>Your credentials are encrypted and protected</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-vote-yea"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Easy Voting</h4>
                                    <p>Cast your vote in just a few clicks</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Track History</h4>
                                    <p>View all your past votes and participation</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Login Form -->
                <div class="login-form-container">
                    <div class="form-header">
                        <div class="form-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h2>Voter Login</h2>
                        <p>Enter your credentials to continue</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo $error; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="login-form">
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i>
                                Email Address
                            </label>
                            <input type="email" id="email" name="email" 
                                   placeholder="Enter your email" 
                                   required autofocus>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i>
                                Password
                            </label>
                            <div class="password-input-wrapper">
                                <input type="password" id="password" name="password" 
                                       placeholder="Enter your password" 
                                       required>
                                <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility()">
                                    <i class="fas fa-eye" id="toggle-icon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-sign-in-alt"></i>
                            Login to Dashboard
                        </button>
                    </form>
                    
                    <div class="form-footer">
                        <p>Don't have an account? <a href="../signup.php">Create one here</a></p>
                        <p class="back-link"><a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <p>&copy; 2024 Online Voting System. All rights reserved.</p>
            <p><i class="fas fa-lock"></i> Secure • <i class="fas fa-eye"></i> Transparent • <i class="fas fa-balance-scale"></i> Democratic</p>
        </div>
    </footer>
    
    <script>
        // Toggle password visibility
        function togglePasswordVisibility() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('toggle-icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
