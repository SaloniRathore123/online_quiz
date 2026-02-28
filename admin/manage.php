<?php
include '../config.php';

if (isset($_POST['add_question'])) {
    $q = $_POST['question'];
    $a = $_POST['a']; $b = $_POST['b']; $c = $_POST['c']; $d = $_POST['d'];
    $correct = $_POST['correct'];

    $sql = "INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_option) 
            VALUES ('$q', '$a', '$b', '$c', '$d', '$correct')";
    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin Panel</title>
</head>
<body class="container mt-5">
    <h2>Admin Dashboard - Manage Questions</h2>
    <hr>
    <form method="POST" class="card p-4 mb-5 shadow-sm">
        <h5>Add New Question</h5>
        <input type="text" name="question" placeholder="Question Text" class="form-control mb-2" required>
        <div class="row">
            <div class="col"><input type="text" name="a" placeholder="Option A" class="form-control mb-2" required></div>
            <div class="col"><input type="text" name="b" placeholder="Option B" class="form-control mb-2" required></div>
        </div>
        <div class="row">
            <div class="col"><input type="text" name="c" placeholder="Option C" class="form-control mb-2" required></div>
            <div class="col"><input type="text" name="d" placeholder="Option D" class="form-control mb-2" required></div>
        </div>
        <select name="correct" class="form-select mb-3">
            <option value="A">Correct Answer: A</option>
            <option value="B">Correct Answer: B</option>
            <option value="C">Correct Answer: C</option>
            <option value="D">Correct Answer: D</option>
        </select>
        <button name="add_question" class="btn btn-success">Save Question</button>
    </form>

    <h4>Current Questions</h4>
    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>ID</th><th>Question</th><th>Answer</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM questions");
            while($row = $res->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['question_text']}</td>
                        <td>{$row['correct_option']}</td>
                        <td><a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a></td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>