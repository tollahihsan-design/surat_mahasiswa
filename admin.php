<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $status = ($_GET['action'] === 'approve') ? 'Disetujui' : 'Ditolak';
    $stmt = $pdo->prepare("UPDATE pengajuan_surat SET status = ? WHERE id = ?");
    $stmt->execute([$status, $_GET['id']]);
    header("Location: admin.php");
    exit;
}

$stmt = $pdo->query("SELECT p.*, u.nim_nip, u.nama_lengkap FROM pengajuan_surat p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC");
$data_surat = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Norton University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <div class="logo">🎓 Norton University | Admin Panel</div>
        <div class="nav-links">
            <span><?= htmlspecialchars($_SESSION['nama']); ?></span>
            <a href="logout.php" class="btn-sm" style="background:#ef4444;">Sign Out</a>
        </div>
    </nav>

    <div class="container">
        <h2>Student Certificate Requests</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Major</th>
                <th>Level</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php $no = 1; foreach ($data_surat as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nim_nip']); ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?= htmlspecialchars($row['program_studi']); ?></td>
                <td><?= htmlspecialchars($row['semester']); ?></td>
                <td><?= htmlspecialchars($row['keperluan']); ?></td>
                <td>
                    <span class="badge <?= strtolower($row['status']); ?>">
                        <?= ($row['status'] === 'Disetujui') ? 'Approved' : (($row['status'] === 'Ditolak') ? 'Rejected' : 'Pending'); ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['status'] === 'Pending'): ?>
                        <a href="admin.php?action=approve&id=<?= $row['id']; ?>" class="btn-sm" style="background:#10b981;">Approve</a>
                        <a href="admin.php?action=reject&id=<?= $row['id']; ?>" class="btn-sm" style="background:#ef4444;">Reject</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>
</html>-