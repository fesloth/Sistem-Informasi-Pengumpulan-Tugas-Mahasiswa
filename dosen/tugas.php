<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['id_dosen'])) {
    header("Location: loginDosen.php");
    exit;
}

$id_dosen = $_SESSION['id_dosen'];
$nama_dosen = $_SESSION['nama_dosen'] ?? 'Dosen';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $id_tugas = (int) $_POST['id_tugas'];

    $cek = $pdo->prepare("SELECT id_tugas FROM tugas WHERE id_tugas = ? AND id_dosen = ?");
    $cek->execute([$id_tugas, $id_dosen]);

    if ($cek->fetch()) {
        $hapus = $pdo->prepare("DELETE FROM tugas WHERE id_tugas = ? AND id_dosen = ?");
        $hapus->execute([$id_tugas, $id_dosen]);
        $pesan = "Tugas berhasil dihapus.";
    }
}

$query = $pdo->prepare("
    SELECT t.*, COUNT(p.id_pengumpulan) AS jumlah_pengumpulan
    FROM tugas t
    LEFT JOIN pengumpulan_tugas p ON t.id_tugas = p.id_tugas
    WHERE t.id_dosen = ?
    GROUP BY t.id_tugas
    ORDER BY t.id_tugas DESC
");
$query->execute([$id_dosen]);
$tugas = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tugas</title>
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
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> Portal Tugas</div>
        <nav class="sidebar-menu">
            <a href="dashboardDosen.php"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="tugas.php" class="active"><i class="fa-solid fa-book"></i> Kelola Tugas</a>
            <a href="tambahTugas.php"><i class="fa-solid fa-circle-plus"></i> Tambah Tugas</a>
            <a href="pengumpulan.php"><i class="fa-solid fa-folder-open"></i> Pengumpulan</a>
            <a href="nilai.php"><i class="fa-solid fa-star"></i> Kelola Nilai</a>
            <a class="logout" href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-book"></i> Kelola Tugas</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_dosen) ?></div>
        </div>

        <div class="content-card">
            <a href="tambahTugas.php" class="btn">
                <i class="fa-solid fa-plus"></i> Tambah Tugas
            </a>
        </div>

        <?php if ($pesan): ?>
            <div class="alert"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <div class="content-card">
            <h3>Daftar Tugas</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Tugas</th>
                            <th>Deskripsi</th>
                            <th>Deadline</th>
                            <th>Pengumpulan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($tugas): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($tugas as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['judul_tugas']) ?></td>
                                    <td><?= htmlspecialchars($row['deskripsi'] ?? '-') ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($row['deadline'])) ?></td>
                                    <td><?= (int) $row['jumlah_pengumpulan'] ?> mahasiswa</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="editTugas.php?id=<?= (int) $row['id_tugas'] ?>" class="btn">
                                                <i class="fa-solid fa-pen"></i> Edit
                                            </a>
                                            <form method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                <input type="hidden" name="id_tugas" value="<?= (int) $row['id_tugas'] ?>">
                                                <button type="submit" name="hapus" class="btn btn-danger">
                                                    <i class="fa-solid fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">Belum ada tugas yang dibuat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>