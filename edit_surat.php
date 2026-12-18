<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ១. មុខងារលុបសំណើ (Delete)
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM pengajuan_surat WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([$id_hapus, $user_id]);
    echo "<script>alert('Pengajuan surat berhasil dihapus!'); window.location='student.php';</script>";
    exit;
}

// ២. មុខងារកែប្រែសំណើ (Update / Edit)
if (isset($_POST['update'])) {
    $id_edit   = (int)$_POST['id_surat'];
    $ttl       = trim($_POST['tempat_tanggal_lahir']);
    $fakultas  = trim($_POST['fakultas']);
    $prodi     = trim($_POST['program_studi']);
    $semester  = trim($_POST['semester']);
    $keperluan = trim($_POST['keperluan']);

    $stmt = $pdo->prepare("UPDATE pengajuan_surat SET 
                         tempat_tanggal_lahir = ?, 
                         fakultas = ?, 
                         program_studi = ?, 
                         semester = ?, 
                         keperluan = ? 
                         WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([$ttl, $fakultas, $prodi, $semester, $keperluan, $id_edit, $user_id]);
    echo "<script>alert('Pengajuan surat berhasil diperbarui!'); window.location='student.php';</script>";
    exit;
}

// ៣. មុខងារបញ្ជូនសំណើសុំថ្មី (Insert)
if (isset($_POST['ajukan'])) {
    $ttl       = trim($_POST['tempat_tanggal_lahir']);
    $fakultas  = trim($_POST['fakultas']);
    $prodi     = trim($_POST['program_studi']);
    $semester  = trim($_POST['semester']);
    $keperluan = trim($_POST['keperluan']);

    $stmt = $pdo->prepare("INSERT INTO pengajuan_surat (user_id, tempat_tanggal_lahir, fakultas, program_studi, semester, keperluan) 
                         VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $ttl, $fakultas, $prodi, $semester, $keperluan]);
    echo "<script>alert('Pengajuan surat berhasil dikirim!'); window.location='student.php';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM pengajuan_surat WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$riwayat = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* រចនាបថផ្ទាំង Popup Edit */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 25px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">Halo, <?= htmlspecialchars($_SESSION['nama']); ?></div>
        <div><a href="logout.php" style="background:#ef4444;">Logout</a></div>
    </nav>

    <div class="container">
        <h2>Form Pengajuan Surat Keterangan Aktif Kuliah</h2>
        <form method="POST">
            <div class="form-group">
                <label>Tempat, Tanggal Lahir</label>
                <input type="text" name="tempat_tanggal_lahir" placeholder="Contoh: Purwokerto, 15 Mei 2004" required>
            </div>
            <div class="form-group">
                <label>Fakultas</label>
                <select name="fakultas" required>
                    <option value="">-- Pilih Fakultas --</option>
                    <option value="Tarbiyah dan Ilmu Keguruan">Fakultas Tarbiyah dan Ilmu Keguruan (FTIK)</option>
                    <option value="Syariah">Fakultas Syariah</option>
                    <option value="Ekonomi dan Bisnis Islam">Fakultas Ekonomi dan Bisnis Islam (FEBI)</option>
                    <option value="Ushuluddin, Adab dan Humaniora">Fakultas Ushuluddin, Adab dan Humaniora (FUAH)</option>
                    <option value="Dakwah">Fakultas Dakwah</option>
                    <option value="Sains dan Teknologi">Fakultas Sains dan Teknologi (SAINTEK)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" name="program_studi" placeholder="Contoh: Informatika / Sistem Informasi" required>
            </div>
            <div class="form-group">
                <label>Semester Saat Ini</label>
                <select name="semester" required>
                    <option value="">-- Pilih Semester --</option>
                    <option value="Semester 1">Semester 1</option>
                    <option value="Semester 2">Semester 2</option>
                    <option value="Semester 3">Semester 3</option>
                    <option value="Semester 4">Semester 4</option>
                    <option value="Semester 5">Semester 5</option>
                    <option value="Semester 6">Semester 6</option>
                    <option value="Semester 7">Semester 7</option>
                    <option value="Semester 8">Semester 8</option>
                </select>
            </div>
            <div class="form-group">
                <label>Keperluan Surat</label>
                <input type="text" name="keperluan" placeholder="Contoh: Pengajuan Beasiswa / Tunjangan Orang Tua" required>
            </div>
            <button type="submit" name="ajukan" class="btn">Kirim Pengajuan</button>
        </form>

        <hr style="margin: 30px 0;">

        <h2>Riwayat Pengajuan Surat Anda</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Program Studi</th>
                <th>Semester</th>
                <th>Keperluan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; foreach ($riwayat as $row) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['tanggal_pengajuan']); ?></td>
                <td><?= htmlspecialchars($row['program_studi']); ?></td>
                <td><?= htmlspecialchars($row['semester']); ?></td>
                <td><?= htmlspecialchars($row['keperluan']); ?></td>
                <td>
                    <span class="badge <?= strtolower($row['status']); ?>">
                        <?= htmlspecialchars($row['status']); ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['status'] === 'Pending') : ?>
                        <button type="button" onclick="bukaEdit(
                            '<?= $row['id']; ?>',
                            '<?= htmlspecialchars($row['tempat_tanggal_lahir'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['fakultas'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['program_studi'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['semester'], ENT_QUOTES); ?>',
                            '<?= htmlspecialchars($row['keperluan'], ENT_QUOTES); ?>'
                        )" style="background:#f59e0b; color:white; padding:5px 10px; border:none; border-radius:4px; font-size:13px; cursor:pointer;">
                            ✏️ Edit
                        </button>
                        <a href="student.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus pengajuan ini?')" style="background:#ef4444; color:white; padding:5px 10px; text-decoration:none; border-radius:4px; font-size:13px; margin-left:4px;">
                            🗑️ Delete
                        </a>
                    <?php elseif ($row['status'] === 'Disetujui') : ?>
                        <a href="cetak_surat.php?id=<?= $row['id']; ?>" target="_blank" style="background:#2563eb; color:white; padding:5px 10px; text-decoration:none; border-radius:4px; font-size:13px;">
                            🖨️ Cetak Surat
                        </a>
                    <?php else : ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- ផ្ទាំង Popup សម្រាប់ Edit -->
    <div id="modalEdit" class="modal">
        <div class="modal-content">
            <h2>Edit Pengajuan Surat</h2>
            <form method="POST">
                <input type="hidden" name="id_surat" id="edit_id">
                <div class="form-group">
                    <label>Tempat, Tanggal Lahir</label>
                    <input type="text" name="tempat_tanggal_lahir" id="edit_ttl" required>
                </div>
                <div class="form-group">
                    <label>Fakultas</label>
                    <select name="fakultas" id="edit_fakultas" required>
                        <option value="Tarbiyah dan Ilmu Keguruan">Fakultas Tarbiyah dan Ilmu Keguruan (FTIK)</option>
                        <option value="Syariah">Fakultas Syariah</option>
                        <option value="Ekonomi dan Bisnis Islam">Fakultas Ekonomi dan Bisnis Islam (FEBI)</option>
                        <option value="Ushuluddin, Adab dan Humaniora">Fakultas Ushuluddin, Adab dan Humaniora (FUAH)</option>
                        <option value="Dakwah">Fakultas Dakwah</option>
                        <option value="Sains dan Teknologi">Fakultas Sains dan Teknologi (SAINTEK)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Program Studi</label>
                    <input type="text" name="program_studi" id="edit_prodi" required>
                </div>
                <div class="form-group">
                    <label>Semester Saat Ini</label>
                    <select name="semester" id="edit_semester" required>
                        <option value="Semester 1">Semester 1</option>
                        <option value="Semester 2">Semester 2</option>
                        <option value="Semester 3">Semester 3</option>
                        <option value="Semester 4">Semester 4</option>
                        <option value="Semester 5">Semester 5</option>
                        <option value="Semester 6">Semester 6</option>
                        <option value="Semester 7">Semester 7</option>
                        <option value="Semester 8">Semester 8</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Keperluan Surat</label>
                    <input type="text" name="keperluan" id="edit_keperluan" required>
                </div>
                <button type="submit" name="update" class="btn">Simpan Perubahan</button>
                <button type="button" onclick="tutupEdit()" class="btn" style="background:#6b7280; margin-left:10px;">Batal</button>
            </form>
        </div>
    </div>

    <script>
        function bukaEdit(id, ttl, fakultas, prodi, semester, keperluan) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_ttl').value = ttl;
            document.getElementById('edit_fakultas').value = fakultas;
            document.getElementById('edit_prodi').value = prodi;
            document.getElementById('edit_semester').value = semester;
            document.getElementById('edit_keperluan').value = keperluan;
            document.getElementById('modalEdit').style.display = 'block';
        }
        function tutupEdit() {
            document.getElementById('modalEdit').style.display = 'none';
        }
    </script>

</body>
</html>
