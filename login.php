<?php
include 'config.php';

$error = "";

if (isset($_POST['login'])) {
    $nim_nip  = trim($_POST['nim_nip']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE nim_nip = ? AND password = ?");
    $stmt->execute([$nim_nip, $password]);
    $data = $stmt->fetch();

    if ($data) {
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['nama']    = $data['nama_lengkap'];
        $_SESSION['role']    = $data['role'];

        if ($data['role'] === 'mahasiswa') {
            header("Location: student.php");
        } else {
            header("Location: admin.php");
        }
        exit;
    } else {
        $error = "Invalid Student ID / Staff ID or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign In - Norton University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <div class="logo">🎓 Norton University</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="register.php" class="btn-primary">Sign Up</a>
        </div>
    </nav>

    <div class="login-box">
        <h2>Sign In to Portal</h2>
        <?php if ($error !== ""): ?>
            <p style="color:#ef4444; margin-bottom:12px; font-size:14px;"><?= htmlspecialchars($error); ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Student ID / Staff ID</label>
                <input type="text" name="nim_nip" placeholder="e.g., 2024001" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="login" class="btn-primary" style="width: 100%; padding:12px;">Sign In</button>
        </form>
        <p style="margin-top: 15px; font-size: 13px; color: #64748b; text-align:center;">
            Don't have an account? <a href="register.php" style="color:#2563eb; font-weight:600;">Sign Up here</a>
        </p>
    </div>

</body>
</html>