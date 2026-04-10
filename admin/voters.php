<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle voter deletion
if (isset($_GET['delete'])) {
    $voter_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM voters WHERE id = $voter_id");
    header('Location: voters.php');
    exit();
}

// Get all voters
$voters_query = "SELECT v.*, 
    (SELECT COUNT(*) FROM votes WHERE voter_id = v.id) as votes_cast
    FROM voters v ORDER BY v.created_at DESC";
$voters_result = mysqli_query($conn, $voters_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Voters</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Manage Voters</h1>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="elections.php">Manage Elections</a>
            <a href="voters.php">Manage Voters</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="dashboard">
            <div class="dashboard-header">
                <h2>All Registered Voters</h2>
                <a href="add_voter.php" class="btn btn-primary">Add New Voter</a>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Votes Cast</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($voter = mysqli_fetch_assoc($voters_result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($voter['name']); ?></td>
                        <td><?php echo htmlspecialchars($voter['email']); ?></td>
                        <td><?php echo $voter['votes_cast']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($voter['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $voter['id']; ?>" class="btn btn-danger" 
                               style="padding: 5px 10px; font-size: 12px;" 
                               onclick="return confirm('Delete this voter?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
