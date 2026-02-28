<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: index.php");


$query = "SELECT * FROM questions ORDER BY RAND() LIMIT 10";
$questions = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="" href="css/style.css">
    <title>Online Quiz</title>
    <style>
        body { background-color: #f8f9fa; }
        .quiz-container { max-width: 800px; margin-top: 50px; }
        .sticky-header { position: sticky; top: 0; z-index: 1000; }
    </style>
</head>
<body>

<div class="container quiz-container">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between quiz-navbar text-white sticky-header">
            <h4 class="mb-0">WEB DEVELOPMENT QUIZ</h4>
            <h4 id="timer" class="mb-0">Time Left: 10:00</h4>
        </div>
        <div class="card-body">
            <form id="quizForm" action="result.php" method="POST">
                
                <?php $i = 1; while($row = $questions->fetch_assoc()): ?>
                    <div class="mb-4 border-bottom pb-3">
                        <h5 class="fw-bold"><?php echo $i++ . ". " . htmlspecialchars($row['question_text']); ?></h5>
                        <input type="hidden" name="question_ids[]" value="<?php echo $row['id']; ?>">
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="answer_<?php echo $row['id']; ?>" value="A" required>
                            <label class="form-check-label"><?php echo htmlspecialchars($row['option_a']); ?></label>
                        </div>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="answer_<?php echo $row['id']; ?>" value="B">
                            <label class="form-check-label"><?php echo htmlspecialchars($row['option_b']); ?></label>
                        </div>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="answer_<?php echo $row['id']; ?>" value="C">
                            <label class="form-check-label"><?php echo htmlspecialchars($row['option_c']); ?></label>
                        </div>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="answer_<?php echo $row['id']; ?>" value="D">
                            <label class="form-check-label"><?php echo htmlspecialchars($row['option_d']); ?></label>
                        </div>
                    </div>
                <?php endwhile; ?>

                <button type="submit" class="btn btn-start-quiz w-100 btn-lg mt-3">Finish and Submit</button>
            </form>
        </div>
    </div>
</div>

<script>
    let timeLeft = 600; 
    const timerElement = document.getElementById('timer');

    const countdown = setInterval(() => {
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        
        timerElement.innerHTML = `Time Left: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeLeft <= 60) {
            timerElement.classList.replace('text-white', 'text-warning');
        }

        if (timeLeft <= 0) {
            clearInterval(countdown);
            alert("Time is up! Your quiz will be submitted automatically.");
            document.getElementById('quizForm').submit();
        }
        timeLeft--;
    }, 1000);
</script>

</body>
</html>