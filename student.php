<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Delete Request
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM pengajuan_surat WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([$_GET['delete'], $user_id]);
    echo "<script>alert('Request deleted successfully!'); window.location='student.php';</script>";
    exit;
}

// Update Request
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE pengajuan_surat SET tempat_tanggal_lahir=?, fakultas=?, program_studi=?, semester=?, keperluan=? WHERE id=? AND user_id=? AND status='Pending'");
    $stmt->execute([
        trim($_POST['tempat_tanggal_lahir']),
        trim($_POST['fakultas']),
        trim($_POST['program_studi']),
        trim($_POST['semester']),
        trim($_POST['keperluan']),
        $_POST['id_surat'],
        $user_id
    ]);
    echo "<script>alert('Request updated successfully!'); window.location='student.php';</script>";
    exit;
}

// Submit New Request
if (isset($_POST['submit_request'])) {
    $stmt = $pdo->prepare("INSERT INTO pengajuan_surat (user_id, tempat_tanggal_lahir, fakultas, program_studi, semester, keperluan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $user_id,
        trim($_POST['tempat_tanggal_lahir']),
        trim($_POST['fakultas']),
        trim($_POST['program_studi']),
        trim($_POST['semester']),
        trim($_POST['keperluan'])
    ]);
    echo "<script>alert('Certificate request submitted!'); window.location='student.php';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM pengajuan_surat WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - Norton University</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15,23,42,0.5); }
        .modal-content { background: #fff; margin: 5% auto; padding: 28px; border-radius: 12px; width: 90%; max-width: 500px; }
    </style>
</head>
<body>

    <nav>
        <div class="logo">🎓 Norton University</div>
        <div class="nav-links">
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong></span>
            <a href="logout.php" class="btn-sm" style="background:#ef4444;">Sign Out</a>
        </div>
    </nav>

    <div class="container">
        <h2>Request Certificate of Enrollment</h2>
        <form method="POST">
            <div class="form-group">
                <label>Place & Date of Birth</label>
                <input type="text" name="tempat_tanggal_lahir" placeholder="e.g., Phnom Penh, 15 May 2004" required>
            </div>
            <div class="form-group">
                <label>College</label>
                <select name="fakultas" required>
                    <option value="">-- Select College --</option>
                    <option value="College of Sciences">College of Sciences</option>
                    <option value="College of Social Sciences">College of Social Sciences</option>
                    <option value="College of Arts, Humanities and Languages">College of Arts, Humanities and Languages</option>
                </select>
            </div>
            <div class="form-group">
                <label>Major / Department</label>
                <input type="text" name="program_studi" placeholder="e.g., Computer Science / Software Development" required>
            </div>
            <div class="form-group">
                <label>Academic Year / Semester</label>
                <select name="semester" required>
                    <option value="">-- Select Year / Semester --</option>
                    <option value="Year 1 - Semester 1">Year 1 - Semester 1</option>
                    <option value="Year 1 - Semester 2">Year 1 - Semester 2</option>
                    <option value="Year 2 - Semester 1">Year 2 - Semester 1</option>
                    <option value="Year 2 - Semester 2">Year 2 - Semester 2</option>
                    <option value="Year 3 - Semester 1">Year 3 - Semester 1</option>
                    <option value="Year 3 - Semester 2">Year 3 - Semester 2</option>
                    <option value="Year 4 - Semester 1">Year 4 - Semester 1</option>
                    <option value="Year 4 - Semester 2">Year 4 - Semester 2</option>
                </select>
            </div>
            <div class="form-group">
                <label>Purpose</label>
                <input type="text" name="keperluan" placeholder="e.g., Scholarship Application / Internship" required>
            </div>
            <button type="submit" name="submit_request" class="btn-primary">Submit Request</button>
        </form>

        <hr style="margin: 35px 0; border: none; border-top: 1px solid #e2e8f0;">

        <h2>Request History</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Date</th>
                <th>Major</th>
                <th>Level</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php $no = 1; foreach ($requests as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['tanggal_pengajuan']); ?></td>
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
                        <button type="button" class="btn-sm" style="background:#f59e0b;" onclick="openEdit(
                            '<?= $row['id']; ?>',
                            '<?= htmlspecialchars($row['tempat_tanggal_lahir'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['fakultas'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['program_studi'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['semester'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['keperluan'], ENT_QUOTES); ?>'
                        )">Edit</button>
                        <a href="student.php?delete=<?= $row['id']; ?>" class="btn-sm" style="background:#ef4444;" onclick="return confirm('Delete this request?')">Delete</a>
                    <?php elseif ($row['status'] === 'Disetujui'): ?>
                        <a href="cetak_surat.php?id=<?= $row['id']; ?>" target="_blank" class="btn-sm" style="background:#2563eb;">Print PDF</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>Edit Certificate Request</h2>
            <form method="POST">
                <input type="hidden" name="id_surat" id="edit_id">
                <div class="form-group">
                    <label>Place & Date of Birth</label>
                    <input type="text" name="tempat_tanggal_lahir" id="edit_ttl" required>
                </div>
                <div class="form-group">
                    <label>College</label>
                    <select name="fakultas" id="edit_fakultas" required>
                        <option value="College of Sciences">College of Sciences</option>
                        <option value="College of Social Sciences">College of Social Sciences</option>
                        <option value="College of Arts, Humanities and Languages">College of Arts, Humanities and Languages</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Major / Department</label>
                    <input type="text" name="program_studi" id="edit_prodi" required>
                </div>
                <div class="form-group">
                    <label>Academic Year / Semester</label>
                    <select name="semester" id="edit_semester" required>
                        <option value="Year 1 - Semester 1">Year 1 - Semester 1</option>
                        <option value="Year 1 - Semester 2">Year 1 - Semester 2</option>
                        <option value="Year 2 - Semester 1">Year 2 - Semester 1</option>
                        <option value="Year 2 - Semester 2">Year 2 - Semester 2</option>
                        <option value="Year 3 - Semester 1">Year 3 - Semester 1</option>
                        <option value="Year 3 - Semester 2">Year 3 - Semester 2</option>
                        <option value="Year 4 - Semester 1">Year 4 - Semester 1</option>
                        <option value="Year 4 - Semester 2">Year 4 - Semester 2</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Purpose</label>
                    <input type="text" name="keperluan" id="edit_keperluan" required>
                </div>
                <button type="submit" name="update" class="btn-primary">Save Changes</button>
                <button type="button" onclick="closeEdit()" class="btn-sm" style="background:#64748b; padding:10px 18px; margin-left:8px;">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function openEdit(id, ttl, fakultas, prodi, semester, keperluan) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_ttl').value = ttl;
            document.getElementById('edit_fakultas').value = fakultas;
            document.getElementById('edit_prodi').value = prodi;
            document.getElementById('edit_semester').value = semester;
            document.getElementById('edit_keperluan').value = keperluan;
            document.getElementById('editModal').style.display = 'block';
        }
        function closeEdit() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>

</body>
</html>