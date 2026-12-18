<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT p.*, u.nim_nip, u.nama_lengkap 
    FROM pengajuan_surat p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = ? AND p.status = 'Disetujui'
");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    die("Certificate not found or not yet approved.");
}

if ($_SESSION['role'] === 'mahasiswa' && $data['user_id'] != $_SESSION['user_id']) {
    die("Access denied.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate of Enrollment - <?= htmlspecialchars($data['nama_lengkap']); ?></title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            background: #e2e8f0;
            margin: 0;
            padding: 20px;
            color: #000;
        }
        .paper {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 25mm 25mm;
            box-sizing: border-box;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 30px;
        }
        .header img {
            width: 85px;
            height: auto;
        }
        .header-text {
            text-align: center;
        }
        .header-text h1 {
            font-size: 26px;
            margin: 0;
            letter-spacing: 1px;
            color: #1e3a8a;
        }
        .header-text p {
            margin: 4px 0 0;
            font-size: 13px;
        }
        .title {
            text-align: center;
            margin-bottom: 25px;
        }
        .title h2 {
            font-size: 20px;
            text-decoration: underline;
            margin: 0;
            letter-spacing: 1px;
        }
        .title p {
            margin: 5px 0 0;
            font-size: 14px;
        }
        .content {
            font-size: 15px;
            line-height: 1.8;
            text-align: justify;
        }
        table.info {
            width: 100%;
            margin: 15px 0 20px 25px;
            border-collapse: collapse;
        }
        table.info td {
            padding: 6px 4px;
            font-size: 15px;
            vertical-align: top;
        }
        table.info td:first-child {
            width: 200px;
            font-weight: bold;
        }
        table.info td:nth-child(2) {
            width: 15px;
        }
        .signature {
            margin-top: 60px;
            width: 260px;
            float: right;
            text-align: center;
            font-size: 15px;
        }
        .signature .space {
            height: 70px;
        }
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-print {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 10px 22px;
            font-size: 14px;
            border-radius: 6px;
            cursor: pointer;
            font-family: 'Segoe UI', sans-serif;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .paper { box-shadow: none; width: auto; min-height: auto; padding: 15mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Print / Save as PDF</button>
    </div>

    <div class="paper">
        <div class="header">
            <img src="logo_norton.png" alt="Norton University Logo">
            <div class="header-text">
                <h1>NORTON UNIVERSITY</h1>
                <p>Office of the Academic Affairs & Student Registration</p>
                <p>Phnom Penh, Kingdom of Cambodia</p>
            </div>
        </div>

        <div class="title">
            <h2>CERTIFICATE OF ENROLLMENT</h2>
            <p>Ref. No: <?= str_pad($data['id'], 4, '0', STR_PAD_LEFT); ?>/NU-REG/<?= date('Y'); ?></p>
        </div>

        <div class="content">
            <p>This is to certify that the student whose particulars are given below is currently registered as a full-time student at <strong>Norton University</strong>:</p>

            <table class="info">
                <tr>
                    <td>Full Name</td>
                    <td>:</td>
                    <td><strong><?= htmlspecialchars($data['nama_lengkap']); ?></strong></td>
                </tr>
                <tr>
                    <td>Student ID</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($data['nim_nip']); ?></td>
                </tr>
                <tr>
                    <td>Place & Date of Birth</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($data['tempat_tanggal_lahir']); ?></td>
                </tr>
                <tr>
                    <td>College</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($data['fakultas']); ?></td>
                </tr>
                <tr>
                    <td>Major / Department</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($data['program_studi']); ?></td>
                </tr>
                <tr>
                    <td>Academic Year / Level</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($data['semester']); ?></td>
                </tr>
                <tr>
                    <td>Purpose of Request</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($data['keperluan']); ?></td>
                </tr>
            </table>

            <p>This certificate is issued upon the request of the student for the purpose stated above and shall remain valid for official use.</p>

            <div class="signature">
                <p>Phnom Penh, <?= date('F d, Y'); ?></p>
                <p><strong>Director of Academic Affairs</strong></p>
                <div class="space"></div>
                <p><strong><u>______</u></strong></p>
                <p>Norton University</p>
            </div>
        </div>
    </div>

</body>
</html>