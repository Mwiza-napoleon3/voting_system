<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM voters WHERE email = '$email'");
    
    if (mysqli_num_rows($check) > 0) {
        $error = 'Email already exists';
    } else {
        // Generate unique voter_id automatically
        $voter_id = 'V' . strtoupper(substr(md5($email . time()), 0, 8));
        
        $query = "INSERT INTO voters (voter_id, name, email, password) 
                  VALUES ('$voter_id', '$name', '$email', '$password')";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Voter added successfully!';
        } else {
            $error = 'Error adding voter: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Voter</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Add New Voter</h1>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="elections.php">Manage Elections</a>
            <a href="voters.php">Manage Voters</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Add Voter</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                <a href="voters.php">Back to Voters</a>
            </p>
        </div>
    </div>
</body>
</html>
