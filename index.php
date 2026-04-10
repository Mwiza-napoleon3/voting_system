<?php
session_start();
require_once 'config.php';

// Handle login submission
$error = '';
$login_type = 'voter'; // default

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_type = $_POST['login_type'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    if ($login_type == 'admin') {
        // Admin login
        $query = "SELECT * FROM admins WHERE username = '$username'";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: admin/dashboard.php');
                exit();
            } else {
                $error = 'Invalid credentials';
            }
        } else {
            $error = 'Invalid credentials';
        }
    } else {
        // Voter login using email
        $query = "SELECT * FROM voters WHERE email = '$username'";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) == 1) {
            $voter = mysqli_fetch_assoc($result);
            if (password_verify($password, $voter['password'])) {
                $_SESSION['voter_id'] = $voter['id'];
                $_SESSION['voter_name'] = $voter['name'];
                $_SESSION['voter_email'] = $voter['email'];
                header('Location: voter/dashboard.php');
                exit();
            } else {
                $error = 'Invalid credentials';
            }
        } else {
            $error = 'Invalid credentials';
        }
    }
}

// Get active elections count
$active_elections = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM elections WHERE status = 'active'"))['count'];
$total_voters = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM voters"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Secure & Transparent Elections</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="homepage">
    <!-- Navigation Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-vote-yea"></i>
                    <h2>E-Voting System</h2>
                </div>
                <nav class="header-nav">
                    <a href="signup.php" class="nav-link">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </a>
                    <a href="#login-section" class="nav-link">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section with Login -->
    <section class="hero-section" id="login-section">
        <div class="container">
            <div class="hero-grid">
                <!-- Left side - Info -->
                <div class="hero-info">
                    <h1 class="hero-title">Secure Online Voting Made Simple</h1>
                    <p class="hero-subtitle">Cast your vote from anywhere, anytime. Participate in democratic elections with complete transparency and security.</p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <i class="fas fa-poll stat-icon"></i>
                            <span class="stat-number"><?php echo $active_elections; ?></span>
                            <span class="stat-label">Active Elections</span>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-users stat-icon"></i>
                            <span class="stat-number"><?php echo $total_voters; ?></span>
                            <span class="stat-label">Registered Voters</span>
                        </div>
                    </div>
                </div>
                
                <!-- Right side - Login Form -->
                <div class="login-box">
                    <div class="login-header">
                        <h2>Login to Your Account</h2>
                        <p>Select your account type and login</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Login Type Toggle -->
                    <div class="login-toggle">
                        <button type="button" class="toggle-btn active" data-type="voter" onclick="switchLoginType('voter')">
                            <i class="fas fa-user"></i> Voter
                        </button>
                        <button type="button" class="toggle-btn" data-type="admin" onclick="switchLoginType('admin')">
                            <i class="fas fa-user-shield"></i> Admin
                        </button>
                    </div>
                    
                    <!-- Login Form -->
                    <form method="POST" action="" class="login-form">
                        <input type="hidden" name="login_type" id="login_type" value="voter">
                        
                        <div class="form-group">
                            <label for="username">
                                <i class="fas fa-envelope"></i>
                                <span id="username-label">Email Address</span>
                            </label>
                            <input type="text" id="username" name="username" placeholder="Enter your email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>
                    
                    <div class="signup-footer">
                        <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose Our Voting System?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Secure & Private</h3>
                    <p>Your vote is encrypted and anonymous. We use industry-standard security to protect your information.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Fast & Easy</h3>
                    <p>Vote in seconds from any device. No long queues, no complicated processes.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Transparent Results</h3>
                    <p>Real-time vote counting with instant results. Every vote counts and is verified.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>One Vote Policy</h3>
                    <p>Each voter can cast only one vote per election, ensuring fair and democratic outcomes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Register & Login</h3>
                    <p>Use your unique voter ID to access the system securely</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <h3>View Elections</h3>
                    <p>Browse active elections and learn about candidates</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">
                        <i class="fas fa-vote-yea"></i>
                    </div>
                    <h3>Cast Your Vote</h3>
                    <p>Select your candidate and confirm your choice</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Track Results</h3>
                    <p>View your voting history and election results</p>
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
    
    <script src="js/login.js"></script>
</body>
</html>
