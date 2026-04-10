<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle election deletion
if (isset($_GET['delete'])) {
    $election_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM elections WHERE id = $election_id");
    header('Location: elections.php');
    exit();
}

// Get all elections
$elections_query = "SELECT e.*, 
    (SELECT COUNT(*) FROM candidates WHERE election_id = e.id) as candidate_count,
    (SELECT COUNT(*) FROM votes WHERE election_id = e.id) as vote_count
    FROM elections e ORDER BY e.created_at DESC";
$elections_result = mysqli_query($conn, $elections_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Elections</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Manage Elections</h1>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="elections.php">Manage Elections</a>
            <a href="voters.php">Manage Voters</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="dashboard">
            <div class="dashboard-header">
                <h2>All Elections</h2>
                <a href="create_election.php" class="btn btn-primary">Create New Election</a>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Candidates</th>
                        <th>Votes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($election = mysqli_fetch_assoc($elections_result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($election['title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($election['description'], 0, 50)) . '...'; ?></td>
                        <td><?php echo date('M d, Y', strtotime($election['start_date'])); ?></td>
                        <td><?php echo date('M d, Y', strtotime($election['end_date'])); ?></td>
                        <td><?php echo ucfirst($election['status']); ?></td>
                        <td><?php echo $election['candidate_count']; ?></td>
                        <td><?php echo $election['vote_count']; ?></td>
                        <td>
                            <a href="manage_candidates.php?election_id=<?php echo $election['id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">Candidates</a>
                            <a href="view_results.php?id=<?php echo $election['id']; ?>" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Results</a>
                            <a href="?delete=<?php echo $election['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
