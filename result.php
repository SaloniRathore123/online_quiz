<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['question_ids'])) {
    $score = 0;
    $user_id = $_SESSION['user_id'];
    $question_ids = $_POST['question_ids'];
    $total = count($question_ids);
    $review_data = [];

    foreach ($question_ids as $q_id) {
        $user_ans = $_POST['answer_' . $q_id] ?? 'None';
        
        $res = $conn->query("SELECT * FROM questions WHERE id = $q_id");
        $row = $res->fetch_assoc();
        $correct_ans = $row['correct_option'];

        $is_correct = ($user_ans === $correct_ans);
        if ($is_correct) $score++;

        $review_data[] = [
            'question' => $row['question_text'],
            'user_ans' => $user_ans,
            'correct_ans' => $correct_ans,
            'is_correct' => $is_correct,
            'options' => [
                'A' => $row['option_a'],
                'B' => $row['option_b'],
                'C' => $row['option_c'],
                'D' => $row['option_d']
            ]
        ];
    }

    $conn->query("INSERT INTO results (user_id, score, total_questions) VALUES ('$user_id', '$score', '$total')");
} else {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="" href="css/style.css">
    <title>Quiz Result</title>
</head>
<body class="bg-light pb-5">
<div class="container mt-5" style="max-width: 800px;">
    <div class="card shadow mb-4">
        <div class="card-body text-center">
            <h2 class="display-4">Your Score: <?php echo $score; ?> / <?php echo $total; ?></h2>
            <p class="lead">Percentage: <?php echo ($score/$total)*100; ?>%</p>
            <a href="dashboard.php" class="btn btn-dashboard">Back to Dashboard</a>
        </div>
    </div>

    <h3 class="mb-4">Review Your Answers</h3>

    <?php foreach ($review_data as $index => $item): ?>
        <div class="card mb-3 border-start border-4 <?php echo $item['is_correct'] ? 'border-success' : 'border-danger'; ?>">
            <div class="card-body">
                <h5><?php echo ($index + 1) . ". " . htmlspecialchars($item['question']); ?></h5>
                
                <div class="mt-2">
                    <p class="mb-1">
                        <strong>Your Answer:</strong> 
                        <span class="<?php echo $item['is_correct'] ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $item['user_ans'] . ") " . $item['options'][$item['user_ans']] ?? 'No answer'; ?>
                        </span>
                    </p>
                    
                    <?php if (!$item['is_correct']): ?>
                        <p class="mb-0 text-success">
                            <strong>Correct Answer:</strong> 
                            <?php echo $item['correct_ans'] . ") " . $item['options'][$item['correct_ans']]; ?>
                        </p>
                    <?php else: ?>
                        <p class="mb-0 text-success small">✓ Perfect!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>