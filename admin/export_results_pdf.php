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
    die('Election not found');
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

// Set headers for PDF download
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results - <?php echo htmlspecialchars($election['title']); ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
        
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #667eea;
            margin: 0 0 10px 0;
        }
        
        .header h2 {
            color: #333;
            margin: 10px 0;
            font-size: 1.5em;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            color: #333;
        }
        
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .results-table th,
        .results-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .results-table th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        
        .results-table tr:hover {
            background: #f8f9fa;
        }
        
        .rank {
            font-weight: bold;
            color: #667eea;
            font-size: 1.2em;
        }
        
        .winner {
            background: #d4edda !important;
        }
        
        .winner .rank {
            color: #28a745;
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
        }
        
        .progress-bar {
            width: 100%;
            height: 25px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.9em;
        }
        
        .winner .progress-fill {
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
        }
        
        .summary {
            background: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid #ffc107;
            margin-bottom: 30px;
        }
        
        .summary h3 {
            margin: 0 0 15px 0;
            color: #856404;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        
        .summary-item {
            text-align: center;
        }
        
        .summary-number {
            font-size: 2em;
            font-weight: bold;
            color: #333;
            display: block;
        }
        
        .summary-label {
            color: #666;
            font-size: 0.9em;
        }
        
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            color: #666;
            font-size: 0.9em;
        }
        
        .btn-container {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .btn {
            padding: 12px 30px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="btn-container no-print">
        <button onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
        <a href="view_results.php?id=<?php echo $election_id; ?>" class="btn btn-secondary">Back to Results</a>
    </div>

    <div class="header">
        <h1>E-Voting System</h1>
        <h2>Election Results Report</h2>
        <p><strong><?php echo htmlspecialchars($election['title']); ?></strong></p>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Election Description:</span>
            <span class="info-value"><?php echo htmlspecialchars($election['description']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Start Date:</span>
            <span class="info-value"><?php echo date('F d, Y - h:i A', strtotime($election['start_date'])); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">End Date:</span>
            <span class="info-value"><?php echo date('F d, Y - h:i A', strtotime($election['end_date'])); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Status:</span>
            <span class="info-value"><?php echo ucfirst($election['status']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Report Generated:</span>
            <span class="info-value"><?php echo date('F d, Y - h:i A'); ?></span>
        </div>
    </div>

    <div class="summary">
        <h3>Election Summary</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <span class="summary-number"><?php echo mysqli_num_rows($results); ?></span>
                <span class="summary-label">Total Candidates</span>
            </div>
            <div class="summary-item">
                <span class="summary-number"><?php echo $total_votes; ?></span>
                <span class="summary-label">Total Votes Cast</span>
            </div>
            <div class="summary-item">
                <span class="summary-number">
                    <?php 
                    mysqli_data_seek($results, 0);
                    $winner = mysqli_fetch_assoc($results);
                    echo $total_votes > 0 ? number_format(($winner['vote_count'] / $total_votes) * 100, 1) . '%' : '0%';
                    ?>
                </span>
                <span class="summary-label">Winner's Share</span>
            </div>
        </div>
    </div>

    <table class="results-table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Candidate Name</th>
                <th>Party</th>
                <th>Votes</th>
                <th>Percentage</th>
                <th>Vote Distribution</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            mysqli_data_seek($results, 0);
            $rank = 1;
            while ($result = mysqli_fetch_assoc($results)): 
                $percentage = $total_votes > 0 ? ($result['vote_count'] / $total_votes) * 100 : 0;
                $is_winner = $rank === 1;
            ?>
            <tr class="<?php echo $is_winner ? 'winner' : ''; ?>">
                <td class="rank"><?php echo $is_winner ? 'WINNER ' : ''; ?>#<?php echo $rank; ?></td>
                <td><strong><?php echo htmlspecialchars($result['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($result['party']); ?></td>
                <td><strong><?php echo $result['vote_count']; ?></strong></td>
                <td><strong><?php echo number_format($percentage, 2); ?>%</strong></td>
                <td>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $percentage; ?>%">
                            <?php echo $percentage > 10 ? number_format($percentage, 1) . '%' : ''; ?>
                        </div>
                    </div>
                </td>
            </tr>
            <?php 
            $rank++;
            endwhile; 
            ?>
        </tbody>
    </table>

    <div class="footer">
        <p><strong>E-Voting System</strong> - Secure • Transparent • Democratic</p>
        <p>This is an official election results report generated on <?php echo date('F d, Y \a\t h:i A'); ?></p>
    </div>
</body>
</html>
