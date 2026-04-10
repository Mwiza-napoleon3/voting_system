<?php
session_start();
require_once '../config.php';

// Check if voter is logged in
if (!isset($_SESSION['voter_id'])) {
    header('Location: login.php');
    exit();
}

// Get active elections
$elections_query = "SELECT e.*, 
    (SELECT COUNT(*) FROM votes WHERE election_id = e.id AND voter_id = {$_SESSION['voter_id']}) as has_voted,
    (SELECT COUNT(*) FROM candidates WHERE election_id = e.id) as candidate_count,
    (SELECT COUNT(*) FROM votes WHERE election_id = e.id) as total_votes
    FROM elections e 
    WHERE e.status = 'active' 
    ORDER BY e.start_date DESC";
$elections_result = mysqli_query($conn, $elections_query);

// Get voter's voting history count
$votes_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM votes WHERE voter_id = {$_SESSION['voter_id']}"))['count'];

// Get total active elections
$active_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM elections WHERE status = 'active'"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="voter-dashboard-page">
    <!-- Top Navigation -->
    <nav class="voter-nav">
        <div class="container">
            <div class="nav-content">
                <div class="nav-brand">
                    <i class="fas fa-vote-yea"></i>
                    <span>E-Voting</span>
                </div>
                <div class="nav-menu">
                    <a href="dashboard.php" class="nav-item active">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a href="my_votes.php" class="nav-item">
                        <i class="fas fa-history"></i> My Votes
                    </a>
                    <a href="logout.php" class="nav-item logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="voter-dashboard-container">
        <div class="container">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="welcome-content">
                    <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['voter_name']); ?>!</h1>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($_SESSION['voter_email']); ?></p>
                </div>
                <div class="welcome-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-icon">
                        <i class="fas fa-poll"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $active_count; ?></h3>
                        <p>Active Elections</p>
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $votes_count; ?></h3>
                        <p>Votes Cast</p>
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $active_count - $votes_count; ?></h3>
                        <p>Pending Votes</p>
                    </div>
                </div>
            </div>

            <!-- Elections Section -->
            <div class="elections-section">
                <div class="section-header">
                    <h2><i class="fas fa-vote-yea"></i> Active Elections</h2>
                    <p>Cast your vote in ongoing elections</p>
                </div>

                <?php if (mysqli_num_rows($elections_result) == 0): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No Active Elections</h3>
                        <p>There are no elections available at the moment. Check back later!</p>
                    </div>
                <?php else: ?>
                    <div class="elections-grid">
                        <?php while ($election = mysqli_fetch_assoc($elections_result)): ?>
                        <div class="election-card <?php echo $election['has_voted'] > 0 ? 'voted' : ''; ?>">
                            <div class="election-header">
                                <h3><?php echo htmlspecialchars($election['title']); ?></h3>
                                <?php if ($election['has_voted'] > 0): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-check"></i> Voted
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-pending">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="election-body">
                                <p class="election-description">
                                    <?php echo htmlspecialchars(substr($election['description'], 0, 120)) . '...'; ?>
                                </p>

                                <div class="election-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-users"></i>
                                        <span><?php echo $election['candidate_count']; ?> Candidates</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-chart-bar"></i>
                                        <span><?php echo $election['total_votes']; ?> Votes</span>
                                    </div>
                                </div>

                                <div class="election-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Ends: <?php echo date('M d, Y - h:i A', strtotime($election['end_date'])); ?></span>
                                </div>
                            </div>

                            <div class="election-footer">
                                <?php if ($election['has_voted'] > 0): ?>
                                    <button class="btn-voted" disabled>
                                        <i class="fas fa-check-circle"></i> Already Voted
                                    </button>
                                <?php else: ?>
                                    <a href="vote.php?id=<?php echo $election['id']; ?>" class="btn-vote">
                                        <i class="fas fa-vote-yea"></i> Vote Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
