<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$history = $conn->query("SELECT * FROM results WHERE user_id = '$user_id' ORDER BY date_taken DESC");

$stats = $conn->query("SELECT COUNT(*) as total, AVG(score) as avg_score FROM results WHERE user_id = '$user_id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>Dashboard - Online Quiz System</title>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">QuizPortal</span>
            <a href="logout.php" class="btn logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <img src="https://ui-avatars.com/api/?name=<?php echo $username; ?>&background=random" class="rounded-circle mb-3" alt="User">
                        <h4>Welcome, <?php echo ucfirst($username); ?>!</h4>
                        <hr>
                        <div class="row">
                            <div class="col">
                                <h5><?php echo $stats['total']; ?></h5>
                                <small class="text-muted">Quizzes</small>
                            </div>
                            <div class="col">
                                <h5><?php echo number_format($stats['avg_score'], 1); ?></h5>
                                <small class="text-muted">Avg Score</small>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="quiz.php" class="btn btn-start-quiz w-100 shadow">Start New Quiz</a>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Your Quiz History</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($history->num_rows > 0): ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Score</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $history->fetch_assoc()): 
                                    $percent = ($row['score'] / $row['total_questions']) * 100;
                                ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($row['date_taken'])); ?></td>
                                    <td><strong><?php echo $row['score']; ?></strong> / <?php echo $row['total_questions']; ?></td>
                                    <td>
                                        <?php if($percent >= 50): ?>
                                            <span class="badge bg-success">Passed</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Failed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                            <p class="text-center text-muted">You haven't taken any quizzes yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>