<?php
session_start();
require_once 'config.php';

$success = '';
$error = '';

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        // Check if email already exists
        $check_query = "SELECT * FROM voters WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Email already registered';
        } else {
            // Generate unique voter_id automatically
            $voter_id = 'V' . strtoupper(substr(md5($email . time()), 0, 8));
            
            // Hash password and insert new voter
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_query = "INSERT INTO voters (voter_id, name, email, password) 
                           VALUES ('$voter_id', '$name', '$email', '$hashed_password')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success = 'Registration successful! You can now login.';
                // Clear form
                $name = $email = '';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Online Voting System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="signup-page">
    <!-- Navigation Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-vote-yea"></i>
                    <h2>E-Voting System</h2>
                </div>
                <nav class="header-nav">
                    <a href="index.php" class="nav-link">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="index.php#login-section" class="nav-link">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Signup Section -->
    <section class="signup-section">
        <div class="container">
            <div class="signup-container">
                <!-- Left side - Info -->
                <div class="signup-info">
                    <h1>Join Our Voting Community</h1>
                    <p>Register now to participate in secure and transparent elections</p>
                    
                    <div class="benefits-list">
                        <div class="benefit-item">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h3>Easy Login</h3>
                                <p>Use your email to login - no complex IDs to remember</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <h3>Secure Account</h3>
                                <p>Your data is encrypted and protected</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <i class="fas fa-vote-yea"></i>
                            <div>
                                <h3>Vote Anytime</h3>
                                <p>Cast your vote from anywhere</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <i class="fas fa-history"></i>
                            <div>
                                <h3>Track History</h3>
                                <p>View your voting history anytime</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right side - Signup Form -->
                <div class="signup-box">
                    <div class="signup-header">
                        <h2>Create Your Account</h2>
                        <p>Fill in your details to get started</p>
                    </div>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                            <a href="index.php#login-section" style="display: block; margin-top: 10px; color: #155724; font-weight: bold;">
                                Go to Login <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="signup-form" id="signupForm">
                        <div class="form-group">
                            <label for="name">
                                <i class="fas fa-user"></i> Full Name
                            </label>
                            <input type="text" id="name" name="name" 
                                   placeholder="Enter your full name" 
                                   value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" id="email" name="email" 
                                   placeholder="Enter your email" 
                                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" 
                                   required>
                            <small>You'll use this email to login</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <div class="password-input">
                                <input type="password" id="password" name="password" 
                                       placeholder="Create a strong password" 
                                       required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                    <i class="fas fa-eye" id="password-icon"></i>
                                </button>
                            </div>
                            <small>Minimum 6 characters</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">
                                <i class="fas fa-lock"></i> Confirm Password
                            </label>
                            <div class="password-input">
                                <input type="password" id="confirm_password" name="confirm_password" 
                                       placeholder="Re-enter your password" 
                                       required>
                                <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye" id="confirm_password-icon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-signup">
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>
                    </form>
                    
                    <div class="signup-footer">
                        <p>Already have an account? <a href="index.php#login-section">Login here</a></p>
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
    
    <script src="js/signup.js"></script>
</body>
</html>
