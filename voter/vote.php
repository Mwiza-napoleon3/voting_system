<?php
session_start();
require_once '../config.php';

// Check if voter is logged in
if (!isset($_SESSION['voter_id'])) {
    header('Location: login.php');
    exit();
}

$election_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get election details
$election = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM elections WHERE id = $election_id AND status = 'active'"));

if (!$election) {
    header('Location: dashboard.php');
    exit();
}

// Check if voter has already voted
$check_vote = mysqli_query($conn, "SELECT * FROM votes WHERE election_id = $election_id AND voter_id = {$_SESSION['voter_id']}");
if (mysqli_num_rows($check_vote) > 0) {
    header('Location: dashboard.php?error=already_voted');
    exit();
}

// Handle vote submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $candidate_id = intval($_POST['candidate_id']);
    
    // Insert vote
    $query = "INSERT INTO votes (election_id, voter_id, candidate_id) 
              VALUES ($election_id, {$_SESSION['voter_id']}, $candidate_id)";
    
    if (mysqli_query($conn, $query)) {
        header('Location: dashboard.php?success=voted');
        exit();
    }
}

// Get candidates
$candidates_query = "SELECT * FROM candidates WHERE election_id = $election_id";
$candidates_result = mysqli_query($conn, $candidates_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Your Vote</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Cast Your Vote</h1>
        
        <nav>
            <a href="dashboard.php">Active Elections</a>
            <a href="my_votes.php">My Votes</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="dashboard">
            <div class="card">
                <h2><?php echo htmlspecialchars($election['title']); ?></h2>
                <p><?php echo htmlspecialchars($election['description']); ?></p>
                <p><strong>Voting ends:</strong> <?php echo date('M d, Y H:i', strtotime($election['end_date'])); ?></p>
            </div>
            
            <div class="card">
                <h3>Select Your Candidate</h3>
                <form method="POST" action="" id="voteForm">
                    <div class="candidates-grid">
                        <?php while ($candidate = mysqli_fetch_assoc($candidates_result)): ?>
                        <div class="candidate-card">
                            <h4><?php echo htmlspecialchars($candidate['name']); ?></h4>
                            <p><strong><?php echo htmlspecialchars($candidate['party']); ?></strong></p>
                            <p><?php echo htmlspecialchars($candidate['description']); ?></p>
                            <button type="button" class="btn btn-primary" 
                                    onclick="selectCandidate(<?php echo $candidate['id']; ?>, '<?php echo htmlspecialchars($candidate['name']); ?>')">
                                Select
                            </button>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <input type="hidden" name="candidate_id" id="candidate_id">
                </form>
            </div>
        </div>
    </div>
    
    <script src="../js/vote.js"></script>
</body>
</html>
