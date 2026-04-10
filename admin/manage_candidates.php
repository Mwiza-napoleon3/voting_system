<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$election_id = isset($_GET['election_id']) ? intval($_GET['election_id']) : 0;

// Get election details
$election_query = "SELECT * FROM elections WHERE id = $election_id";
$election_result = mysqli_query($conn, $election_query);
$election = mysqli_fetch_assoc($election_result);

if (!$election) {
    header('Location: elections.php');
    exit();
}

// Handle candidate addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_candidate'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $party = mysqli_real_escape_string($conn, $_POST['party']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $query = "INSERT INTO candidates (election_id, name, party, description) 
              VALUES ($election_id, '$name', '$party', '$description')";
    mysqli_query($conn, $query);
    header("Location: manage_candidates.php?election_id=$election_id");
    exit();
}

// Handle candidate update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_candidate'])) {
    $candidate_id = intval($_POST['candidate_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $party = mysqli_real_escape_string($conn, $_POST['party']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $query = "UPDATE candidates SET name='$name', party='$party', description='$description' 
              WHERE id=$candidate_id AND election_id=$election_id";
    mysqli_query($conn, $query);
    header("Location: manage_candidates.php?election_id=$election_id");
    exit();
}

// Handle candidate deletion
if (isset($_GET['delete_candidate'])) {
    $candidate_id = intval($_GET['delete_candidate']);
    mysqli_query($conn, "DELETE FROM candidates WHERE id = $candidate_id");
    header("Location: manage_candidates.php?election_id=$election_id");
    exit();
}

// Get candidate for editing
$edit_candidate = null;
if (isset($_GET['edit_candidate'])) {
    $edit_id = intval($_GET['edit_candidate']);
    $edit_result = mysqli_query($conn, "SELECT * FROM candidates WHERE id = $edit_id AND election_id = $election_id");
    $edit_candidate = mysqli_fetch_assoc($edit_result);
}

// Get all candidates for this election
$candidates_query = "SELECT * FROM candidates WHERE election_id = $election_id";
$candidates_result = mysqli_query($conn, $candidates_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Candidates</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Manage Candidates - <?php echo htmlspecialchars($election['title']); ?></h1>
        
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="elections.php">Manage Elections</a>
            <a href="voters.php">Manage Voters</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="dashboard">
            <!-- Add candidate form -->
            <div class="card">
                <h3><?php echo $edit_candidate ? 'Edit Candidate' : 'Add New Candidate'; ?></h3>
                <form method="POST" action="">
                    <?php if ($edit_candidate): ?>
                        <input type="hidden" name="candidate_id" value="<?php echo $edit_candidate['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name">Candidate Name</label>
                        <input type="text" id="name" name="name" 
                               value="<?php echo $edit_candidate ? htmlspecialchars($edit_candidate['name']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="party">Party/Affiliation</label>
                        <input type="text" id="party" name="party" 
                               value="<?php echo $edit_candidate ? htmlspecialchars($edit_candidate['party']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" required><?php echo $edit_candidate ? htmlspecialchars($edit_candidate['description']) : ''; ?></textarea>
                    </div>
                    
                    <?php if ($edit_candidate): ?>
                        <button type="submit" name="update_candidate" class="btn btn-primary">Update Candidate</button>
                        <a href="manage_candidates.php?election_id=<?php echo $election_id; ?>" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_candidate" class="btn btn-primary">Add Candidate</button>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Candidates list -->
            <div class="card">
                <h3>Current Candidates</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Party</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($candidate = mysqli_fetch_assoc($candidates_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($candidate['name']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['party']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['description']); ?></td>
                            <td>
                                <a href="?election_id=<?php echo $election_id; ?>&edit_candidate=<?php echo $candidate['id']; ?>" 
                                   class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?election_id=<?php echo $election_id; ?>&delete_candidate=<?php echo $candidate['id']; ?>" 
                                   class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" 
                                   onclick="return confirm('Delete this candidate? This will also delete all votes for this candidate.')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <p style="text-align: center; margin-top: 20px;">
                <a href="elections.php" class="btn btn-secondary">Back to Elections</a>
            </p>
        </div>
    </div>
</body>
</html>
