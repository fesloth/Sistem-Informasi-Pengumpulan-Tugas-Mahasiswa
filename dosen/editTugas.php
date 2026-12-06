
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['id_dosen'])) {
    header("Location: loginDosen.php");
    exit;
}

$id_dosen = $_SESSION['id_dosen'];
$nama_dosen = $_SESSION['nama_dosen'] ?? 'Dosen';
$id_tugas = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = '';

$query = $pdo->prepare("
    SELECT * FROM tugas
    WHERE id_tugas = ? AND id_dosen = ?
");
$query->execute([$id_tugas, $id_dosen]);
$tugas = $query->fetch(PDO::FETCH_ASSOC);

if (!$tugas) {
    header("Location: tugas.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul_tugas'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $deadline_input = $_POST['deadline'] ?? '';

    $tanggal = DateTime::createFromFormat('Y-m-d\TH:i', $deadline_input);

    if ($judul === '' || !$tanggal) {
        $error = "Judul dan deadline harus diisi dengan benar.";
    } else {
        $deadline = $tanggal->format('Y-m-d H:i:s');

        $update = $pdo->prepare("
            UPDATE tugas
            SET judul_tugas = ?, deskripsi = ?, deadline = ?
            WHERE id_tugas = ? AND id_dosen = ?
        ");

        $update->execute([
            $judul,
            $deskripsi,
            $deadline,
            $id_tugas,
            $id_dosen
        ]);

        header("Location: tugas.php");
        exit;
    }

    $tugas['judul_tugas'] = $judul;
    $tugas['deskripsi'] = $deskripsi;
    $tugas['deadline'] = $deadline_input;
}

$deadlineValue = !empty($tugas['deadline'])
    ? date('Y-m-d\TH:i', strtotime($tugas['deadline']))
    : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-graduation-cap"></i> Portal Tugas
        </div>

        <nav class="sidebar-menu">
            <a href="dashboardDosen.php">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
            <a href="tugas.php" class="active">
                <i class="fa-solid fa-book"></i> Kelola Tugas
            </a>
            <a href="tambahTugas.php">
                <i class="fa-solid fa-circle-plus"></i> Tambah Tugas
            </a>
            <a href="pengumpulan.php">
                <i class="fa-solid fa-folder-open"></i> Pengumpulan
            </a>
            <a href="nilai.php">
                <i class="fa-solid fa-star"></i> Kelola Nilai
            </a>
            <a href="../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-pen-to-square"></i> Edit Tugas</h2>
            <div class="user-info">
                <i class="fa-solid fa-circle-user"></i>
                <?= htmlspecialchars($nama_dosen) ?>
            </div>
        </div>

        <div class="content-card">
            <h3>Form Edit Tugas</h3>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Judul Tugas</label>
                    <input
                        type="text"
                        name="judul_tugas"
                        maxlength="150"
                        value="<?= htmlspecialchars($tugas['judul_tugas']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Deskripsi Tugas</label>
                    <textarea name="deskripsi"><?= htmlspecialchars($tugas['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Deadline</label>
                    <input
                        type="datetime-local"
                        name="deadline"
                        value="<?= htmlspecialchars($deadlineValue) ?>"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>

                <a href="tugas.php" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </main>
</div>

</body>
</html>
