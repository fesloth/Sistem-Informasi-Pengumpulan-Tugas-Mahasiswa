<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['NIM'])) {
    header("Location: loginMahasiswa.php");
    exit;
}

$nim = $_SESSION['NIM'];
$nama_mahasiswa = $_SESSION['nama_mahasiswa'] ?? 'Mahasiswa';

$queryTotal = $pdo->prepare("SELECT COUNT(*) FROM tugas");
$queryTotal->execute();
$totalTugas = $queryTotal->fetchColumn();

$queryDikumpulkan = $pdo->prepare("
    SELECT COUNT(DISTINCT id_tugas)
    FROM pengumpulan_tugas
    WHERE NIM = ?
");
$queryDikumpulkan->execute([$nim]);
$totalDikumpulkan = $queryDikumpulkan->fetchColumn();

$totalBelum = max(0, $totalTugas - $totalDikumpulkan);

$queryNilai = $pdo->prepare("
    SELECT COUNT(*)
    FROM pengumpulan_tugas
    WHERE NIM = ?
    AND nilai IS NOT NULL
");
$queryNilai->execute([$nim]);
$totalDinilai = $queryNilai->fetchColumn();

$queryTugas = $pdo->prepare("
    SELECT
        t.id_tugas,
        t.judul_tugas,
        t.deskripsi,
        t.deadline,
        d.nama_dosen,
        p.id_pengumpulan,
        p.tanggal_dikumpul,
        p.nilai
    FROM tugas t
    JOIN dosen d ON t.id_dosen = d.id_dosen
    LEFT JOIN pengumpulan_tugas p
        ON t.id_tugas = p.id_tugas
        AND p.NIM = ?
    ORDER BY t.deadline ASC
    LIMIT 8
");
$queryTugas->execute([$nim]);
$daftarTugas = $queryTugas->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="dashboard-mahasiswa">
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-graduation-cap"></i>
            Portal Tugas
        </div>
        <nav class="sidebar-menu">
            <a href="dashboardMahasiswa.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="daftarTugas.php"><i class="fa-solid fa-book-open"></i> Daftar Tugas</a>
            <a href="lihatNilai.php"><i class="fa-solid fa-star"></i> Lihat Nilai</a>
            <a href="../logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-house"></i> Dashboard</h2>
            <div class="user-info">
                <i class="fa-solid fa-circle-user"></i>
                <?= htmlspecialchars($nama_mahasiswa) ?>
            </div>
        </div>
        <div class="welcome-card">
            <h2>Selamat Datang, <?= htmlspecialchars($nama_mahasiswa) ?>!</h2>
            <p>NIM: <?= htmlspecialchars($nim) ?></p>
            <p>Selamat datang di Portal Pengumpulan Tugas Mahasiswa.</p>
        </div>
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
                <div>
                    <h3><?= $totalTugas ?></h3>
                    <p>Total Tugas</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                <div>
                    <h3><?= $totalDikumpulkan ?></h3>
                    <p>Tugas Dikumpulkan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                <div>
                    <h3><?= $totalBelum ?></h3>
                    <p>Belum Dikumpulkan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
                <div>
                    <h3><?= $totalDinilai ?></h3>
                    <p>Tugas Sudah Dinilai</p>
                </div>
            </div>
        </div>
        <div class="content-card">
            <h3><i class="fa-solid fa-list"></i> Daftar Tugas Terbaru</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Tugas</th>
                            <th>Dosen</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($daftarTugas): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($daftarTugas as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['judul_tugas']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_dosen']) ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($row['deadline'])) ?></td>
                                    <td>
                                        <?php if ($row['id_pengumpulan']): ?>
                                            <span class="status status-selesai">Sudah Dikumpulkan</span>
                                        <?php else: ?>
                                            <span class="status status-belum">Belum Dikumpulkan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><a href="daftarTugas.php" class="btn">Lihat Tugas</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">Belum ada tugas tersedia.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
