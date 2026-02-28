<?php
include '../config.php'; 

if (isset($_POST['admin_login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$user' AND role='admin'");

    if ($row = $result->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = 'admin';
            header("Location: manage.php");
        } else {
            $error = "Admin Credentials Invalid!";
        }
    } else {
        $error = "Admin access required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin Portal</title>
</head>
<body class="bg-dark d-flex align-items-center vh-100">
    <div class="container card p-4 shadow" style="max-width: 400px; border-top: 5px solid #dc3545;">
        <h3 class="text-center text-danger mb-4">Admin Access</h3>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger p-2 text-center small"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Admin Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Admin Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button name="admin_login" class="btn btn-danger w-100">Secure Login</button>
            <div class="text-center mt-3">
                <a href="../index.php" class="text-muted small">← Back to User Login</a>
            </div>
        </form>
    </div>
</body>
</html>