<?php
/**
 * Admin Login Test & Fix Script
 * This will help diagnose and fix admin login issues
 */

require_once 'config.php';

echo "<h2>Admin Account Diagnostic Tool</h2>";
echo "<hr>";

// Check if admins table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'admins'");
if (mysqli_num_rows($table_check) == 0) {
    echo "<p style='color: red;'>❌ ERROR: 'admins' table does not exist!</p>";
    echo "<p>Please run the database.sql file first.</p>";
    exit();
}

echo "<p style='color: green;'>✓ Admins table exists</p>";

// Check existing admins
$admins_query = mysqli_query($conn, "SELECT id, username, created_at FROM admins");
$admin_count = mysqli_num_rows($admins_query);

echo "<h3>Existing Admin Accounts: $admin_count</h3>";

if ($admin_count > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Created At</th></tr>";
    while ($admin = mysqli_fetch_assoc($admins_query)) {
        echo "<tr>";
        echo "<td>" . $admin['id'] . "</td>";
        echo "<td>" . $admin['username'] . "</td>";
        echo "<td>" . $admin['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No admin accounts found.</p>";
}

echo "<hr>";
echo "<h3>Create/Reset Admin Account</h3>";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Check if admin exists
    $check = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$username'");
    
    if (mysqli_num_rows($check) > 0) {
        // Update existing admin
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE admins SET password = '$hashed' WHERE username = '$username'");
        
        if ($update) {
            echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px 0;'>";
            echo "<h4 style='color: #155724; margin: 0;'>✓ Admin password updated successfully!</h4>";
            echo "<p style='margin: 10px 0 0 0;'><strong>Username:</strong> $username</p>";
            echo "<p style='margin: 5px 0 0 0;'><strong>Password:</strong> $password</p>";
            echo "</div>";
        } else {
            echo "<p style='color: red;'>Error updating password: " . mysqli_error($conn) . "</p>";
        }
    } else {
        // Create new admin
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insert = mysqli_query($conn, "INSERT INTO admins (username, password) VALUES ('$username', '$hashed')");
        
        if ($insert) {
            echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px 0;'>";
            echo "<h4 style='color: #155724; margin: 0;'>✓ Admin account created successfully!</h4>";
            echo "<p style='margin: 10px 0 0 0;'><strong>Username:</strong> $username</p>";
            echo "<p style='margin: 5px 0 0 0;'><strong>Password:</strong> $password</p>";
            echo "</div>";
        } else {
            echo "<p style='color: red;'>Error creating admin: " . mysqli_error($conn) . "</p>";
        }
    }
    
    echo "<p><a href='index.php' style='display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a></p>";
    echo "<hr>";
}

// Test login function
if (isset($_GET['test'])) {
    $test_username = mysqli_real_escape_string($conn, $_GET['test_username']);
    $test_password = $_GET['test_password'];
    
    echo "<h3>Testing Login...</h3>";
    
    $query = "SELECT * FROM admins WHERE username = '$test_username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        echo "<p>✓ Admin found in database</p>";
        
        if (password_verify($test_password, $admin['password'])) {
            echo "<p style='color: green;'><strong>✓ Password verification SUCCESS!</strong></p>";
            echo "<p>Login should work. Try logging in at the main page.</p>";
        } else {
            echo "<p style='color: red;'><strong>❌ Password verification FAILED!</strong></p>";
            echo "<p>The password is incorrect. Use the form below to reset it.</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Admin username not found in database</p>";
        echo "<p>Use the form below to create this admin account.</p>";
    }
    echo "<hr>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Account Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2, h3 {
            color: #333;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: 20px 0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        button {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #5568d3;
        }
        .test-form {
            background: #fff3cd;
            border: 1px solid #ffc107;
        }
        .warning {
            background: #fff3cd;
            padding: 15px;
            border: 1px solid #ffc107;
            border-radius: 5px;
            margin: 20px 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <form method="POST" action="">
        <h4>Create or Reset Admin Account</h4>
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="admin" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="text" id="password" name="password" value="admin123" required>
            <small style="color: #666;">Note: Using text field so you can see the password</small>
        </div>
        
        <button type="submit">Create/Update Admin</button>
    </form>
    
    <form method="GET" action="" class="test-form">
        <h4>Test Admin Login</h4>
        <div class="form-group">
            <label for="test_username">Username:</label>
            <input type="text" id="test_username" name="test_username" value="admin" required>
        </div>
        
        <div class="form-group">
            <label for="test_password">Password:</label>
            <input type="text" id="test_password" name="test_password" value="admin123" required>
        </div>
        
        <input type="hidden" name="test" value="1">
        <button type="submit">Test Login</button>
    </form>
    
    <div class="warning">
        <strong>⚠️ Security Warning:</strong> Delete this file (test_admin.php) after fixing your admin account!
    </div>
    
    <p><a href="index.php" style="display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;">Go to Login Page</a></p>
</body>
</html>
