<?php
session_start();
require_once '../config.php';

// Check if voter is logged in
if (!isset($_SESSION['voter_id'])) {
    header('Location: login.php');
    exit();
}

// Get voter's voting history with detailed information
$votes_query = "SELECT 
                    e.title as election_title, 
                    e.description as election_description,
                    e.start_date,
                    e.end_date,
                    e.status,
                    c.name as candidate_name, 
                    c.party,
                    c.description as candidate_description,
                    v.voted_at,
                    (SELECT COUNT(*) FROM votes WHERE election_id = e.id) as total_votes,
                    (SELECT COUNT(*) FROM votes WHERE election_id = e.id AND candidate_id = c.id) as candidate_votes
                FROM votes v
                JOIN elections e ON v.election_id = e.id
                JOIN candidates c ON v.candidate_id = c.id
                WHERE v.voter_id = {$_SESSION['voter_id']}
                ORDER BY v.voted_at DESC";
$votes_result = mysqli_query($conn, $votes_query);

// Get total votes count
$total_votes = mysqli_num_rows($votes_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Votes - Voting History</title>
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
                    <a href="dashboard.php" class="nav-item">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a href="my_votes.php" class="nav-item active">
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
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-content">
                    <h1><i class="fas fa-history"></i> My Voting History</h1>
                    <p>View all your past votes and election participation</p>
                </div>
                <div class="page-header-stats">
                    <div class="header-stat">
                        <span class="stat-number"><?php echo $total_votes; ?></span>
                        <span class="stat-label">Total Votes</span>
                    </div>
                </div>
            </div>

            <!-- Votes Section -->
            <?php if ($total_votes == 0): ?>
                <div class="empty-state">
                    <i class="fas fa-vote-yea"></i>
                    <h3>No Voting History Yet</h3>
                    <p>You haven't cast any votes yet. Visit the dashboard to participate in active elections.</p>
                    <a href="dashboard.php" class="btn-vote" style="display: inline-flex; margin-top: 20px;">
                        <i class="fas fa-poll"></i> View Active Elections
                    </a>
                </div>
            <?php else: ?>
                <div class="votes-timeline">
                    <?php 
                    mysqli_data_seek($votes_result, 0); // Reset pointer
                    while ($vote = mysqli_fetch_assoc($votes_result)): 
                        $percentage = $vote['total_votes'] > 0 ? ($vote['candidate_votes'] / $vote['total_votes']) * 100 : 0;
                    ?>
                    <div class="vote-card">
                        <div class="vote-card-header">
                            <div class="vote-header-left">
                                <h3><?php echo htmlspecialchars($vote['election_title']); ?></h3>
                                <span class="vote-date">
                                    <i class="fas fa-clock"></i>
                                    Voted on <?php echo date('F d, Y \a\t h:i A', strtotime($vote['voted_at'])); ?>
                                </span>
                            </div>
                            <div class="vote-status">
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle"></i> Completed
                                </span>
                            </div>
                        </div>

                        <div class="vote-card-body">
                            <div class="vote-info-grid">
                                <!-- Your Vote Section -->
                                <div class="your-vote-section">
                                    <div class="section-label">
                                        <i class="fas fa-user-check"></i> Your Vote
                                    </div>
                                    <div class="candidate-info">
                                        <div class="candidate-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="candidate-details">
                                            <h4><?php echo htmlspecialchars($vote['candidate_name']); ?></h4>
                                            <p class="candidate-party">
                                                <i class="fas fa-flag"></i>
                                                <?php echo htmlspecialchars($vote['party']); ?>
                                            </p>
                                            <?php if ($vote['candidate_description']): ?>
                                                <p class="candidate-desc">
                                                    <?php echo htmlspecialchars(substr($vote['candidate_description'], 0, 100)); ?>
                                                    <?php echo strlen($vote['candidate_description']) > 100 ? '...' : ''; ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Election Stats Section -->
                                <div class="election-stats-section">
                                    <div class="section-label">
                                        <i class="fas fa-chart-pie"></i> Election Statistics
                                    </div>
                                    <div class="stats-list">
                                        <div class="stat-item-small">
                                            <i class="fas fa-users"></i>
                                            <div>
                                                <strong><?php echo $vote['total_votes']; ?></strong>
                                                <span>Total Votes Cast</span>
                                            </div>
                                        </div>
                                        <div class="stat-item-small">
                                            <i class="fas fa-percentage"></i>
                                            <div>
                                                <strong><?php echo number_format($percentage, 1); ?>%</strong>
                                                <span>Your Candidate's Share</span>
                                            </div>
                                        </div>
                                        <div class="stat-item-small">
                                            <i class="fas fa-trophy"></i>
                                            <div>
                                                <strong><?php echo $vote['candidate_votes']; ?></strong>
                                                <span>Votes for Your Candidate</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Election Period -->
                            <div class="election-period">
                                <div class="period-item">
                                    <i class="fas fa-play-circle"></i>
                                    <span>Started: <?php echo date('M d, Y', strtotime($vote['start_date'])); ?></span>
                                </div>
                                <div class="period-divider"></div>
                                <div class="period-item">
                                    <i class="fas fa-stop-circle"></i>
                                    <span>Ended: <?php echo date('M d, Y', strtotime($vote['end_date'])); ?></span>
                                </div>
                                <div class="period-status">
                                    <?php if ($vote['status'] == 'closed'): ?>
                                        <span class="status-badge closed">
                                            <i class="fas fa-lock"></i> Closed
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge active">
                                            <i class="fas fa-circle"></i> Active
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
