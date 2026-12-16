<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Memastikan hanya dosen yang sudah login dapat mengakses
if (!isset($_SESSION['id_dosen'])) {
    header("Location: loginDosen.php");
    exit;
}

$id_dosen = $_SESSION['id_dosen'];
$nama_dosen = $_SESSION['nama_dosen'];

// Menghitung jumlah tugas yang dibuat dosen
$queryTugas = $pdo->prepare("SELECT COUNT(*) FROM tugas WHERE id_dosen = :id_dosen");
$queryTugas->execute(['id_dosen' => $id_dosen]);
$totalTugas = $queryTugas->fetchColumn();

// Menghitung jumlah pengumpulan tugas
$queryPengumpulan = $pdo->prepare("
    SELECT COUNT(*)
    FROM pengumpulan_tugas pt
    JOIN tugas t ON pt.id_tugas = t.id_tugas
    WHERE t.id_dosen = :id_dosen
");
$queryPengumpulan->execute(['id_dosen' => $id_dosen]);
$totalPengumpulan = $queryPengumpulan->fetchColumn();

// Menghitung jumlah pengumpulan yang sudah dinilai
$queryNilai = $pdo->prepare("
    SELECT COUNT(*)
    FROM pengumpulan_tugas pt
    JOIN tugas t ON pt.id_tugas = t.id_tugas
    WHERE t.id_dosen = :id_dosen
    AND pt.nilai IS NOT NULL
");
$queryNilai->execute(['id_dosen' => $id_dosen]);
$totalDinilai = $queryNilai->fetchColumn();

// Mengambil 5 tugas terbaru milik dosen
$queryTerbaru = $pdo->prepare("
    SELECT t.id_tugas, t.judul_tugas, t.deadline,
           COUNT(pt.id_pengumpulan) AS jumlah_pengumpulan
    FROM tugas t
    LEFT JOIN pengumpulan_tugas pt ON t.id_tugas = pt.id_tugas
    WHERE t.id_dosen = :id_dosen
    GROUP BY t.id_tugas, t.judul_tugas, t.deadline
    ORDER BY t.id_tugas DESC
    LIMIT 5
");
$queryTerbaru->execute(['id_dosen' => $id_dosen]);
$daftarTugas = $queryTerbaru->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="brand">
                <i class="fa-solid fa-graduation-cap"></i>
                <h2>Pengumpulan Tugas</h2>
            </div>
            <nav class="sidebar-menu">
                <a href="dashboardDosen.php" class="active"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
                <a href="tugas.php"><i class="fa-solid fa-book"></i><span>Kelola Tugas</span></a>
                <a href="tambahTugas.php"><i class="fa-solid fa-circle-plus"></i><span>Tambah Tugas</span></a>
                <a href="pengumpulan.php"><i class="fa-solid fa-folder-open"></i><span>Pengumpulan Mahasiswa</span></a>
                <a href="nilai.php"><i class="fa-solid fa-star"></i><span>Kelola Nilai</span></a>
                <a href="../logout.php" class="logout" onclick="return confirm('Yakin ingin logout?')"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
            </nav>
        </aside>
        <!-- KONTEN UTAMA -->
        <main class="main-content">
            <!-- NAVBAR -->
            <div class="topbar">
                <h2><i class="fa-solid fa-house"></i> Dashboard</h2>
                <div class="user-info"><i class="fa-solid fa-circle-user"></i> Dosen: <?= htmlspecialchars($nama_dosen) ?></div>
            </div>
            <!-- SAMBUTAN -->
            <section class="welcome">
                <h1>Selamat Datang, <?= htmlspecialchars($nama_dosen) ?>!</h1>
                <p>Berikut ringkasan aktivitas pengelolaan tugas Anda.</p>
            </section>
            <!-- KARTU STATISTIK -->
            <section class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
                    <p>Total Tugas</p>
                    <h2><?= $totalTugas ?></h2>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                    <p>Total Pengumpulan</p>
                    <h2><?= $totalPengumpulan ?></h2>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
                    <p>Sudah Dinilai</p>
                    <h2><?= $totalDinilai ?></h2>
                </div>
            </section>
            <!-- TABEL TUGAS TERBARU -->
            <section class="table-card">
                <h2>Tugas Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Tugas</th>
                            <th>Deadline</th>
                            <th>Pengumpulan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($daftarTugas) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($daftarTugas as $tugas): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($tugas['judul_tugas']) ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($tugas['deadline'])) ?></td>
                                    <td><?= $tugas['jumlah_pengumpulan'] ?> mahasiswa</td>
                                    <td><a href="pengumpulan.php?id_tugas=<?= $tugas['id_tugas'] ?>" class="btn-detail">Lihat</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="empty">Belum ada tugas yang dibuat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>
