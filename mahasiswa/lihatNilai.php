<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['NIM'])) {
    header("Location: loginMahasiswa.php");
    exit;
}

$nim = $_SESSION['NIM'];
$nama_mahasiswa = $_SESSION['nama_mahasiswa'] ?? 'Mahasiswa';

$query = $pdo->prepare("
    SELECT
        p.id_pengumpulan,
        p.tanggal_dikumpul,
        t.judul_tugas,
        d.nama_dosen,
        p.nilai,
        p.feedback
    FROM pengumpulan_tugas p
    JOIN tugas t ON p.id_tugas = t.id_tugas
    JOIN dosen d ON t.id_dosen = d.id_dosen
    WHERE p.NIM = ?
    ORDER BY p.tanggal_dikumpul DESC
");
$query->execute([$nim]);
$dataNilai = $query->fetchAll(PDO::FETCH_ASSOC);

$totalDinilai = 0;
$totalNilai = 0;
foreach ($dataNilai as $row) {
    if ($row['nilai'] !== null) {
        $totalDinilai++;
        $totalNilai += (float) $row['nilai'];
    }
}
$rataRata = $totalDinilai > 0 ? $totalNilai / $totalDinilai : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Nilai</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="dashboard-mahasiswa">
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> Portal Tugas</div>
        <nav class="sidebar-menu">
            <a href="dashboardMahasiswa.php"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="daftarTugas.php"><i class="fa-solid fa-book-open"></i> Daftar Tugas</a>
            <a href="lihatNilai.php" class="active"><i class="fa-solid fa-star"></i> Lihat Nilai</a>
            <a href="../logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-star"></i> Lihat Nilai</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_mahasiswa) ?></div>
        </div>
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-check-circle"></i></div>
                <div>
                    <h3><?= $totalDinilai ?></h3>
                    <p>Tugas Sudah Dinilai</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
                <div>
                    <h3><?= $totalDinilai > 0 ? number_format($rataRata, 2) : '-' ?></h3>
                    <p>Rata-rata Nilai</p>
                </div>
            </div>
        </div>
        <div class="content-card">
            <h3>Riwayat Nilai Tugas</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Tugas</th>
                            <th>Dosen</th>
                            <th>Tanggal Dikumpulkan</th>
                            <th>Nilai</th>
                            <th>Feedback</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($dataNilai): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($dataNilai as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['judul_tugas']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_dosen']) ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal_dikumpul'])) ?></td>
                                    <td><?= $row['nilai'] !== null ? htmlspecialchars($row['nilai']) : '-' ?></td>
                                    <td><?= htmlspecialchars($row['feedback'] ?? '-') ?></td>
                                    <td>
                                        <?php if ($row['nilai'] !== null): ?>
                                            <span class="status status-selesai">Sudah Dinilai</span>
                                        <?php else: ?>
                                            <span class="status status-belum">Belum Dinilai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7">Belum ada tugas yang dikumpulkan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
