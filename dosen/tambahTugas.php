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
    $judul = trim($_POST['judul_tugas'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $deadline_input = $_POST['deadline'] ?? '';

    $tanggal = DateTime::createFromFormat('Y-m-d\TH:i', $deadline_input);

    if ($judul === '' || !$tanggal) {
        $error = "Judul dan deadline harus diisi dengan benar.";
    } else {
        $deadline = $tanggal->format('Y-m-d H:i:s');

        $query = $pdo->prepare("
            INSERT INTO tugas (judul_tugas, deskripsi, deadline, id_dosen)
            VALUES (?, ?, ?, ?)
        ");

        $query->execute([$judul, $deskripsi, $deadline, $id_dosen]);

        header("Location: tugas.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas</title>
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
            <a href="tambahTugas.php" class="active"><i class="fa-solid fa-circle-plus"></i> Tambah Tugas</a>
            <a href="pengumpulan.php"><i class="fa-solid fa-folder-open"></i> Pengumpulan</a>
            <a href="nilai.php"><i class="fa-solid fa-star"></i> Kelola Nilai</a>
            <a class="logout" href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-circle-plus"></i> Tambah Tugas</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_dosen) ?></div>
        </div>

        <div class="content-card">
            <h3>Form Tambah Tugas</h3>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Judul Tugas</label>
                    <input type="text" name="judul_tugas" maxlength="150" required
                           value="<?= htmlspecialchars($_POST['judul_tugas'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Deskripsi Tugas</label>
                    <textarea name="deskripsi"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Deadline</label>
                    <input type="datetime-local" name="deadline" required
                           value="<?= htmlspecialchars($_POST['deadline'] ?? '') ?>">
                </div>

                <button type="submit" class="btn">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Tugas
                </button>
                <a href="tugas.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </main>
</div>

</body>
</html>