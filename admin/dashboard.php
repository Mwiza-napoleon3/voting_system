<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get statistics
$total_elections = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM elections"))['count'];
$total_voters = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM voters"))['count'];
$total_votes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM votes"))['count'];

// Get recent elections
$elections_query = "SELECT * FROM elections ORDER BY created_at DESC LIMIT 5";
$elections_result = mysqli_query($conn, $elections_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="elections.php">Manage Elections</a>
            <a href="voters.php">Manage Voters</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="dashboard">
            <div class="dashboard-header">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h2>
            </div>
            
            <!-- Statistics cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h3 style="color: white;">Total Elections</h3>
                    <p style="font-size: 2em; font-weight: bold; color: white;"><?php echo $total_elections; ?></p>
                </div>
                
                <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <h3 style="color: white;">Total Voters</h3>
                    <p style="font-size: 2em; font-weight: bold; color: white;"><?php echo $total_voters; ?></p>
                </div>
                
                <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <h3 style="color: white;">Total Votes Cast</h3>
                    <p style="font-size: 2em; font-weight: bold; color: white;"><?php echo $total_votes; ?></p>
                </div>
            </div>
            
            <!-- Recent elections -->
            <div class="card">
                <h3>Recent Elections</h3>
                <a href="create_election.php" class="btn btn-primary">Create New Election</a>
                
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($election = mysqli_fetch_assoc($elections_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($election['title']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($election['start_date'])); ?></td>
                            <td><?php echo date('M d, Y', strtotime($election['end_date'])); ?></td>
                            <td><?php echo ucfirst($election['status']); ?></td>
                            <td>
                                <a href="view_results.php?id=<?php echo $election['id']; ?>" class="btn btn-secondary" style="padding: 5px 15px; font-size: 14px;">View Results</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
