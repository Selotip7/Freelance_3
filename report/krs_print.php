<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header('Location: ../auth/login.php');
    exit;
}

$email = $_SESSION['user']['email'];

$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$mahasiswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$mahasiswa) {
    die("Data mahasiswa tidak ditemukan.");
}

$nim = $mahasiswa['nim'];

$stmt = mysqli_prepare($conn, "
    SELECT matkul.* FROM krs 
    JOIN matkul ON krs.kode_matkul = matkul.kode_matkul 
    WHERE krs.nim = ? 
    ORDER BY matkul.semester ASC, matkul.nama ASC
");
mysqli_stmt_bind_param($stmt, "i", $nim);
mysqli_stmt_execute($stmt);
$resultKrs = mysqli_stmt_get_result($stmt);

$totalSks = 0;
$dataMatkul = [];
while ($row = mysqli_fetch_assoc($resultKrs)) {
    $dataMatkul[] = $row;
    $totalSks += $row['sks'];
}

setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');
$tanggalCetak = strftime('%d %B %Y', time());
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak KRS - <?= $mahasiswa['nim'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #1f2937;
            line-height: 1.6;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
            padding: 20px;
        }

        .print-container {
            width: 210mm;
            min-height: 297mm;
            padding: 25mm 20mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }

        .print-container::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            color: rgba(4, 120, 87, 0.03);
            font-weight: 900;
            z-index: 0;
            white-space: nowrap;
        }

        .content-wrapper {
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            padding-bottom: 20px;
            margin-bottom: 30px;
            position: relative;
            border-bottom: 4px solid #047857;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: #10B981;
        }

        .university-logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            background: linear-gradient(135deg, #047857 0%, #10B981 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(4, 120, 87, 0.3);
        }

        .university-logo i {
            font-size: 35px;
            color: white;
        }

        .header h1 { 
            font-size: 24px;
            font-weight: 700;
            color: #047857;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .header h2 { 
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .header p { 
            font-size: 12px;
            color: #6b7280;
            font-weight: 400;
        }

        .document-title {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .document-title h3 {
            display: inline-block;
            background: linear-gradient(135deg, #047857 0%, #10B981 100%);
            color: white;
            padding: 12px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 4px 20px rgba(4, 120, 87, 0.3);
        }

        .document-meta {
            margin-top: 10px;
            font-size: 12px;
            color: #6b7280;
        }

        .info-section {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            border: 2px solid #d1fae5;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
        }

        .info-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 600;
            min-width: 120px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-label i {
            color: #047857;
            font-size: 14px;
            width: 16px;
        }

        .info-value {
            font-size: 13px;
            color: #1f2937;
            font-weight: 500;
        }

        /* Tabel KRS Modern */
        .table-wrapper {
            overflow: hidden;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            margin-bottom: 25px;
        }

        .krs-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .krs-table thead {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: white;
        }

        .krs-table th {
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .krs-table th.center {
            text-align: center;
        }

        .krs-table tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s;
        }

        .krs-table tbody tr:hover {
            background-color: #f9fafb;
        }

        .krs-table tbody tr:last-child {
            border-bottom: none;
        }

        .krs-table td {
            padding: 12px;
            color: #374151;
        }

        .krs-table td.center {
            text-align: center;
        }

        .krs-table .code-badge {
            display: inline-block;
            background: #f3f4f6;
            color: #1f2937;
            padding: 4px 10px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #e5e7eb;
        }

        .krs-table .semester-badge {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .krs-table .sks-badge {
            display: inline-block;
            background: #d1fae5;
            color: #047857;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
        }

        .krs-table tfoot {
            background: #f9fafb;
            border-top: 3px solid #047857;
        }

        .krs-table tfoot td {
            padding: 14px 12px;
            font-weight: 700;
            color: #047857;
            font-size: 14px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .footer-sign {
            margin-top: 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .sign-box {
            text-align: center;
        }

        .sign-box .title {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .sign-box .role {
            font-size: 14px;
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 60px;
        }

        .sign-box .name {
            font-size: 14px;
            color: #1f2937;
            font-weight: 700;
            border-top: 2px solid #1f2937;
            display: inline-block;
            padding-top: 5px;
            min-width: 200px;
        }

        .sign-box .identifier {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
        }

        .action-bar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            display: flex;
            gap: 15px;
            z-index: 1000;
            border: 1px solid #e5e7eb;
        }

        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .btn-print {
            background: linear-gradient(135deg, #047857 0%, #10B981 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(4, 120, 87, 0.3);
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(4, 120, 87, 0.4);
        }

        .btn-back {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-back:hover {
            background: #e5e7eb;
            transform: translateY(-2px);
        }

        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fef3c7;
            color: #92400e;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
            border: 1px solid #fde68a;
        }

        .info-badge i {
            font-size: 14px;
        }

        @media print {
            body { 
                background: white;
                padding: 0;
            }
            
            .print-container { 
                margin: 0;
                box-shadow: none;
                width: 100%;
                padding: 15mm 15mm;
                border-radius: 0;
            }
            
            .action-bar {
                display: none;
            }

            .info-badge {
                display: none;
            }

            .krs-table tbody tr:hover {
                background-color: transparent;
            }

            .krs-table {
                page-break-inside: avoid;
            }

            .footer-sign {
                page-break-inside: avoid;
            }
        }

        @media (max-width: 768px) {
            .print-container {
                width: 100%;
                border-radius: 0;
                padding: 20px;
            }

            .action-bar {
                position: static;
                transform: none;
                border-radius: 12px;
                margin-bottom: 20px;
                flex-direction: column;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .footer-sign {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

    <div class="action-bar">
        <button onclick="window.print()" class="btn btn-print">
            <i class="fas fa-print"></i> Cetak / Simpan PDF
        </button>
        <button onclick="window.history.back()" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
    </div>

    <div class="print-container">
        <div class="content-wrapper">
            <!-- Header -->
            <div class="header">
                <div class="university-logo">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h1>UNIVERSITAS AHMAD DAHLAN V2</h1>
                <h2>Fakultas Teknologi Industri</h2>
                <p>Jl. Ki Ageng Pemanahan, Kragilan, Tamanan, Kec. Banguntapan, Kabupaten Bantul, Daerah Istimewa Yogyakarta</p>
                <p>Telp: (0274) 563515 | Email: helpdesk@uad.ac.id | www.uad.ac.id</p>
            </div>

            <div class="document-title">
                <h3>KARTU RENCANA STUDI</h3>
                <div class="document-meta">
                    <i class="fas fa-calendar-alt"></i> Dicetak pada: <?= $tanggalCetak ?>
                </div>
            </div>

            <div class="info-badge">
                <i class="fas fa-info-circle"></i>
                Dokumen ini adalah bukti resmi pengambilan mata kuliah semester berjalan
            </div>

            <div class="info-section">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-user"></i> Nama Lengkap
                        </span>
                        <span class="info-value">: <?= htmlspecialchars($mahasiswa['nama']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-id-card"></i> NIM
                        </span>
                        <span class="info-value">: <?= htmlspecialchars($mahasiswa['nim']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-book-open"></i> Program Studi
                        </span>
                        <span class="info-value">: Teknik Informatika (S1)</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-layer-group"></i> Semester
                        </span>
                        <span class="info-value">: <?= htmlspecialchars($mahasiswa['semester']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-envelope"></i> Email
                        </span>
                        <span class="info-value">: <?= htmlspecialchars($mahasiswa['email']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-check-circle"></i> Batas SKS
                        </span>
                        <span class="info-value">: 24 SKS</span>
                    </div>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="krs-table">
                    <thead>
                        <tr>
                            <th class="center" width="5%">No</th>
                            <th width="15%">Kode Matkul</th>
                            <th width="50%">Nama Mata Kuliah</th>
                            <th class="center" width="15%">Semester</th>
                            <th class="center" width="15%">SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($dataMatkul) > 0): ?>
                            <?php foreach ($dataMatkul as $index => $mk): ?>
                                <tr>
                                    <td class="center"><?= $index + 1 ?></td>
                                    <td>
                                        <span class="code-badge"><?= htmlspecialchars($mk['kode_matkul']) ?></span>
                                    </td>
                                    <td><strong><?= htmlspecialchars($mk['nama']) ?></strong></td>
                                    <td class="center">
                                        <span class="semester-badge">Sem <?= htmlspecialchars($mk['semester']) ?></span>
                                    </td>
                                    <td class="center">
                                        <span class="sks-badge"><?= $mk['sks'] ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Belum ada mata kuliah yang dipilih.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align: right; padding-right: 20px;">
                                <i class="fas fa-calculator"></i> TOTAL SKS YANG DIAMBIL
                            </td>
                            <td class="center">
                                <span class="sks-badge" style="font-size: 14px; padding: 6px 16px;">
                                    <?= $totalSks ?> SKS
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="footer-sign">
                <div class="sign-box">
                    <div class="title">Mengetahui,</div>
                    <div class="role">Dosen Pembimbing Akademik</div>
                    <div class="name">( .............................. )</div>
                    <div class="identifier">NIDN. ............................</div>
                </div>
                <div class="sign-box">
                    <div class="title">Kota Yogyakarta, <?= $tanggalCetak ?></div>
                    <div class="role">Mahasiswa</div>
                    <div class="name"><?= htmlspecialchars($mahasiswa['nama']) ?></div>
                    <div class="identifier">NIM. <?= htmlspecialchars($mahasiswa['nim']) ?></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            // Uncomment untuk auto-print
            // setTimeout(() => window.print(), 500);
        });
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>