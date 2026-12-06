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
$queryTugas = $pdo->prepare(
    "SELECT COUNT(*) FROM tugas WHERE id_dosen = :id_dosen"
);
$queryTugas->execute(['id_dosen' => $id_dosen]);
$totalTugas = $queryTugas->fetchColumn();

// Menghitung jumlah pengumpulan tugas
$queryPengumpulan = $pdo->prepare(
    "SELECT COUNT(*)
     FROM pengumpulan_tugas pt
     JOIN tugas t ON pt.id_tugas = t.id_tugas
     WHERE t.id_dosen = :id_dosen"
);
$queryPengumpulan->execute(['id_dosen' => $id_dosen]);
$totalPengumpulan = $queryPengumpulan->fetchColumn();

// Menghitung jumlah pengumpulan yang sudah dinilai
$queryNilai = $pdo->prepare(
    "SELECT COUNT(*)
     FROM nilai n
     JOIN pengumpulan_tugas pt
        ON n.id_pengumpulan = pt.id_pengumpulan
     JOIN tugas t ON pt.id_tugas = t.id_tugas
     WHERE t.id_dosen = :id_dosen"
);
$queryNilai->execute(['id_dosen' => $id_dosen]);
$totalDinilai = $queryNilai->fetchColumn();

// Mengambil 5 tugas terbaru milik dosen
$queryTerbaru = $pdo->prepare(
    "SELECT
        t.id_tugas,
        t.judul_tugas,
        t.deadline,
        COUNT(pt.id_pengumpulan) AS jumlah_pengumpulan
     FROM tugas t
     LEFT JOIN pengumpulan_tugas pt
        ON t.id_tugas = pt.id_tugas
     WHERE t.id_dosen = :id_dosen
     GROUP BY t.id_tugas, t.judul_tugas, t.deadline
     ORDER BY t.id_tugas DESC
     LIMIT 5"
);
$queryTerbaru->execute(['id_dosen' => $id_dosen]);
$daftarTugas = $queryTerbaru->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Dosen</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../style/style.css">

    <style>
        /* LAYOUT DASHBOARD */
        .dashboard-layout {
            display: flex;
            min-height: 100vh;
            background: #F1F5F9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #164E63;
            color: white;
            padding: 25px 18px;
            flex-shrink: 0;
        }

        .sidebar h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .sidebar .subtitle {
            color: #CBD5E1;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #E2E8F0;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0F766E;
            color: white;
        }

        .sidebar .logout {
            margin-top: 35px;
            background: rgba(255, 255, 255, 0.10);
        }

        .sidebar .logout:hover {
            background: #B91C1C;
        }

        /* BRAND SIDEBAR */
        .brand {
            margin-bottom: 35px;
        }

        .brand>i {
            font-size: 32px;
            color: #5EEAD4;
            margin-bottom: 12px;
        }

        .brand h2 {
            font-size: 19px;
        }

        /* IKON MENU SIDEBAR */
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .sidebar-menu a i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        /* IKON NAVBAR */
        .topbar h2 {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar h2 i {
            color: #0F766E;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        /* IKON KARTU STATISTIK */
        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #CCFBF1;
            color: #0F766E;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 15px;
        }

        /* KONTEN */
        .main-content {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        /* NAVBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(22, 78, 99, 0.06);
        }

        .topbar h2 {
            color: #164E63;
            font-size: 22px;
        }

        .user-info {
            color: #0F766E;
            font-weight: 600;
        }

        /* SAMBUTAN */
        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #164E63;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748B;
            font-size: 14px;
        }

        /* KARTU STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(22, 78, 99, 0.06);
            border-left: 5px solid #0F766E;
        }

        .stat-card p {
            color: #64748B;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            color: #164E63;
            font-size: 30px;
        }

        /* TABEL */
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(22, 78, 99, 0.06);
            overflow-x: auto;
        }

        .table-card h2 {
            color: #164E63;
            font-size: 19px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th {
            background: #164E63;
            color: white;
            padding: 14px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #E2E8F0;
            color: #475569;
            font-size: 13px;
        }

        tr:hover td {
            background: #F0FDFA;
        }

        .btn-detail {
            display: inline-block;
            background: #0F766E;
            color: white;
            padding: 8px 13px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
        }

        .btn-detail:hover {
            background: #115E59;
        }

        .empty {
            text-align: center;
            color: #64748B;
            padding: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .dashboard-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .sidebar .subtitle {
                margin-bottom: 18px;
            }

            .sidebar a {
                display: inline-block;
                margin-right: 4px;
            }

            .main-content {
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-layout">


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <i class="fa-solid fa-graduation-cap"></i>
                <h2>Pengumpulan Tugas</h2>
                <p class="subtitle">Panel Dosen</p>
            </div>

            <nav class="sidebar-menu">

                <a href="dashboardDosen.php" class="active">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="tugas.php">
                    <i class="fa-solid fa-book"></i>
                    <span>Kelola Tugas</span>
                </a>

                <a href="tambahTugas.php">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Tambah Tugas</span>
                </a>

                <a href="pengumpulan.php">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>Pengumpulan Mahasiswa</span>
                </a>

                <a href="nilai.php">
                    <i class="fa-solid fa-star"></i>
                    <span>Kelola Nilai</span>
                </a>

                <a href="../logout.php" class="logout"
                    onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>

            </nav>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-content">

            <!-- NAVBAR -->
            <div class="topbar">

                <h2>
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </h2>

                <div class="user-info">
                    <i class="fa-solid fa-circle-user"></i>
                    Dosen: <?= htmlspecialchars($nama_dosen) ?>
                </div>

            </div>

            <!-- SAMBUTAN -->
            <section class="welcome">

                <h1>
                    Selamat Datang, <?= htmlspecialchars($nama_dosen) ?>!
                </h1>

                <p>
                    Berikut ringkasan aktivitas pengelolaan tugas Anda.
                </p>

            </section>

            <!-- KARTU STATISTIK -->
            <section class="stats">

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <p>Total Tugas</p>
                    <h2><?= $totalTugas ?></h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-file-circle-check"></i>
                    </div>
                    <p>Total Pengumpulan</p>
                    <h2><?= $totalPengumpulan ?></h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fa-solid fa-star"></i>
                    </div>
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

                                    <td>
                                        <?= htmlspecialchars($tugas['judul_tugas']) ?>
                                    </td>

                                    <td>
                                        <?= date(
                                            'd-m-Y H:i',
                                            strtotime($tugas['deadline'])
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= $tugas['jumlah_pengumpulan'] ?> mahasiswa
                                    </td>

                                    <td>
                                        <a
                                            href="pengumpulan.php?id_tugas=<?= $tugas['id_tugas'] ?>"
                                            class="btn-detail">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada tugas yang dibuat.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </section>

        </main>

    </div>

</body>

</html>