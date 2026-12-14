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
$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengumpulan = (int) ($_POST['id_pengumpulan'] ?? 0);
    $nilai = $_POST['nilai'] ?? '';
    $feedback = trim($_POST['feedback'] ?? '');

    if (!is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
        $error = "Nilai harus berupa angka antara 0 sampai 100.";
    } else {
        $cek = $pdo->prepare("
            SELECT p.id_pengumpulan
            FROM pengumpulan_tugas p
            JOIN tugas t ON p.id_tugas = t.id_tugas
            WHERE p.id_pengumpulan = ? AND t.id_dosen = ?
        ");
        $cek->execute([$id_pengumpulan, $id_dosen]);

        if ($cek->fetch()) {
            $simpan = $pdo->prepare("
                UPDATE pengumpulan_tugas
                SET nilai = ?, feedback = ?
                WHERE id_pengumpulan = ?
            ");

            $simpan->execute([
                $nilai,
                $feedback,
                $id_pengumpulan
            ]);

            $pesan = "Nilai berhasil disimpan.";
        } else {
            $error = "Data pengumpulan tidak ditemukan.";
        }
    }
}

$query = $pdo->prepare("
    SELECT p.id_pengumpulan, p.NIM, p.tanggal_dikumpul,
           m.nama_mahasiswa, t.judul_tugas,
           p.nilai, p.feedback
    FROM pengumpulan_tugas p
    JOIN mahasiswa m ON p.NIM = m.NIM
    JOIN tugas t ON p.id_tugas = t.id_tugas
    WHERE t.id_dosen = ?
    ORDER BY p.tanggal_dikumpul DESC
");
$query->execute([$id_dosen]);
$data = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Nilai</title>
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
            <a href="tugas.php"><i class="fa-solid fa-book"></i> Kelola Tugas</a>
            <a href="tambahTugas.php"><i class="fa-solid fa-circle-plus"></i> Tambah Tugas</a>
            <a href="pengumpulan.php"><i class="fa-solid fa-folder-open"></i> Pengumpulan</a>
            <a href="nilai.php" class="active"><i class="fa-solid fa-star"></i> Kelola Nilai</a>
            <a class="logout" href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-star"></i> Kelola Nilai</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_dosen) ?></div>
        </div>

        <?php if ($pesan): ?>
            <div class="alert"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="content-card">
            <h3>Daftar Pengumpulan dan Penilaian</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Judul Tugas</th>
                            <th>Tanggal Dikumpulkan</th>
                            <th>Nilai</th>
                            <th>Feedback</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($data): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_mahasiswa']) ?></td>
                                    <td><?= htmlspecialchars($row['NIM']) ?></td>
                                    <td><?= htmlspecialchars($row['judul_tugas']) ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal_dikumpul'])) ?></td>
                                    <td><?= $row['nilai'] !== null ? htmlspecialchars($row['nilai']) : 'Belum dinilai' ?></td>
                                    <td><?= htmlspecialchars($row['feedback'] ?? '-') ?></td>
                                    <td>
                                        <button type="button" class="btn"
                                            onclick="document.getElementById('nilai-<?= (int) $row['id_pengumpulan'] ?>').style.display='block'">
                                            <i class="fa-solid fa-pen"></i> Beri Nilai
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="8">
                                        <form method="POST" id="nilai-<?= (int) $row['id_pengumpulan'] ?>"
                                              style="display:none; padding:12px; background:#F1F5F9; border-radius:8px;">
                                            <input type="hidden" name="id_pengumpulan"
                                                   value="<?= (int) $row['id_pengumpulan'] ?>">

                                            <div class="form-group">
                                                <label>Nilai (0-100)</label>
                                                <input type="number" name="nilai" min="0" max="100" step="0.01"
                                                       required value="<?= htmlspecialchars($row['nilai'] ?? '') ?>">
                                            </div>

                                            <div class="form-group">
                                                <label>Feedback</label>
                                                <textarea name="feedback"><?= htmlspecialchars($row['feedback'] ?? '') ?></textarea>
                                            </div>

                                            <button type="submit" class="btn">
                                                <i class="fa-solid fa-floppy-disk"></i> Simpan Nilai
                                            </button>
                                            <button type="button" class="btn btn-secondary"
                                                onclick="this.closest('form').style.display='none'">
                                                Batal
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8">Belum ada tugas yang dikumpulkan mahasiswa.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>