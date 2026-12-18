<?php
include 'config.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $nim_nip      = trim($_POST['nim_nip']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $password     = trim($_POST['password']);

    $check = $pdo->prepare("SELECT id FROM users WHERE nim_nip = ?");
    $check->execute([$nim_nip]);

    if ($check->rowCount() > 0) {
        $error = "Student ID is already registered!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (nim_nip, nama_lengkap, password, role) VALUES (?, ?, ?, 'mahasiswa')");
        if ($stmt->execute([$nim_nip, $nama_lengkap, $password])) {
            $success = "Registration successful! You can now <a href='login.php' style='color:#2563eb; font-weight:600;'>Sign In here</a>.";
        } else {
            $error = "An error occurred during registration.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - Norton University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <div class="logo">🎓 Norton University</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="login.php" class="btn-outline">Sign In</a>
        </div>
    </nav>

    <div class="login-box">
        <h2>Create Student Account</h2>
        <?php if ($error !== "") echo "<p style='color:#ef4444; margin-bottom:12px; font-size:14px;'>$error</p>"; ?>
        <?php if ($success !== "") echo "<p style='color:#10b981; margin-bottom:12px; font-size:14px;'>$success</p>"; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" name="nim_nip" placeholder="Enter your Student ID" required>
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="nama_lengkap" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>
            <button type="submit" name="register" class="btn-primary" style="width: 100%; padding:12px;">Sign Up</button>
        </form>
    </div>

</body>
</html>