<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$election_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get election details
$election = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM elections WHERE id = $election_id"));

if (!$election) {
    header('Location: elections.php');
    exit();
}

// Get results with vote counts
$results_query = "SELECT c.*, COUNT(v.id) as vote_count 
                  FROM candidates c 
                  LEFT JOIN votes v ON c.id = v.candidate_id 
                  WHERE c.election_id = $election_id 
                  GROUP BY c.id 
                  ORDER BY vote_count DESC";
$results = mysqli_query($conn, $results_query);

// Get total votes
$total_votes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM votes WHERE election_id = $election_id"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Election Results</h1>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="elections.php">Manage Elections</a>
            <a href="voters.php">Manage Voters</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="dashboard">
            <div class="card">
                <h2><?php echo htmlspecialchars($election['title']); ?></h2>
                <p><?php echo htmlspecialchars($election['description']); ?></p>
                <p><strong>Total Votes Cast:</strong> <?php echo $total_votes; ?></p>
            </div>
            
            <div class="card">
                <h3>Results</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Party</th>
                            <th>Votes</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($result = mysqli_fetch_assoc($results)): 
                            $percentage = $total_votes > 0 ? ($result['vote_count'] / $total_votes) * 100 : 0;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($result['name']); ?></td>
                            <td><?php echo htmlspecialchars($result['party']); ?></td>
                            <td><?php echo $result['vote_count']; ?></td>
                            <td><?php echo number_format($percentage, 2); ?>%</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <p style="text-align: center; margin-top: 20px;">
                <a href="export_results_pdf.php?id=<?php echo $election_id; ?>" class="btn btn-success" target="_blank">
                    <i class="fas fa-file-pdf"></i> Export as PDF
                </a>
                <a href="elections.php" class="btn btn-secondary">Back to Elections</a>
            </p>
        </div>
    </div>
