
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['NIM'])) {
    header("Location: loginMahasiswa.php");
    exit;
}

$nim = $_SESSION['NIM'];
$nama_mahasiswa = $_SESSION['nama_mahasiswa'] ?? 'Mahasiswa';
$id_tugas = isset($_GET['id_tugas'])
    ? (int) $_GET['id_tugas']
    : (int) ($_POST['id_tugas'] ?? 0);

$error = '';
$pesan = '';

$query = $pdo->prepare("
    SELECT t.*, d.nama_dosen
    FROM tugas t
    JOIN dosen d ON t.id_dosen = d.id_dosen
    WHERE t.id_tugas = ?
");
$query->execute([$id_tugas]);
$tugas = $query->fetch(PDO::FETCH_ASSOC);

if (!$tugas) {
    header("Location: daftarTugas.php");
    exit;
}

$queryPengumpulan = $pdo->prepare("
    SELECT * FROM pengumpulan_tugas
    WHERE id_tugas = ? AND NIM = ?
");
$queryPengumpulan->execute([$id_tugas, $nim]);
$dataPengumpulan = $queryPengumpulan->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jawaban = trim($_POST['jawaban'] ?? '');

    if ($jawaban === '') {
        $error = "Jawaban tugas tidak boleh kosong.";
    } elseif (strtotime($tugas['deadline']) < time()) {
        $error = "Deadline tugas sudah lewat. Pengumpulan tidak dapat dilakukan.";
    } elseif ($dataPengumpulan) {
        $error = "Tugas ini sudah pernah dikumpulkan.";
    } else {
        $simpan = $pdo->prepare("
            INSERT INTO pengumpulan_tugas
                (id_tugas, NIM, jawaban, tanggal_dikumpul)
            VALUES (?, ?, ?, NOW())
        ");
        $simpan->execute([$id_tugas, $nim, $jawaban]);

        header("Location: daftarTugas.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumpulkan Tugas</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #F1F5F9; }
        .dashboard-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; min-height: 100vh; background: #164E63; color: white; padding: 25px 18px; flex-shrink: 0; }
        .brand { font-size: 21px; font-weight: bold; margin-bottom: 35px; display: flex; gap: 10px; }
        .sidebar-menu { display: flex; flex-direction: column; gap: 8px; }
        .sidebar-menu a { color: #E2E8F0; text-decoration: none; padding: 13px 15px; border-radius: 9px; display: flex; gap: 12px; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #0F766E; color: white; }
        .main-content { flex: 1; min-width: 0; padding: 30px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; gap: 15px; }
        .topbar h2 { color: #164E63; margin: 0; }
        .user-info { color: #64748B; font-weight: 600; }
        .content-card { background: white; padding: 25px; border-radius: 14px; box-shadow: 0 3px 12px #0f172a0f; max-width: 850px; }
        .content-card h3 { color: #164E63; margin-top: 0; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; color: #334155; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #CBD5E1; border-radius: 8px; font: inherit; box-sizing: border-box; }
        .form-group textarea { min-height: 180px; resize: vertical; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #0F766E; }
        .btn { display: inline-block; padding: 10px 15px; border-radius: 8px; background: #0F766E; color: white; text-decoration: none; font-size: 14px; border: none; cursor: pointer; }
        .btn:hover { background: #115E59; }
        .btn-secondary { background: #64748B; }
        .alert { padding: 13px 16px; border-radius: 8px; margin-bottom: 18px; background: #CCFBF1; color: #115E59; }
        .alert-error { background: #FEE2E2; color: #991B1B; }
        .task-info { background: #F1F5F9; padding: 16px; border-radius: 9px; margin-bottom: 20px; color: #334155; }
        @media(max-width:800px) {
            .dashboard-layout { flex-direction: column; }
            .sidebar { width: auto; min-height: auto; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; }
            .main-content { padding: 18px; }
            .topbar { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> Portal Tugas</div>
        <nav class="sidebar-menu">
            <a href="dashboardMahasiswa.php"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="daftarTugas.php"><i class="fa-solid fa-book-open"></i> Daftar Tugas</a>
            <a href="kumpulkanTugas.php" class="active"><i class="fa-solid fa-file-arrow-up"></i> Kumpulkan Tugas</a>
            <a href="lihatNilai.php"><i class="fa-solid fa-star"></i> Lihat Nilai</a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-file-arrow-up"></i> Kumpulkan Tugas</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_mahasiswa) ?></div>
        </div>

        <div class="content-card">
            <h3>Form Pengumpulan Tugas</h3>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="task-info">
                <p><strong>Judul:</strong> <?= htmlspecialchars($tugas['judul_tugas']) ?></p>
                <p><strong>Dosen:</strong> <?= htmlspecialchars($tugas['nama_dosen']) ?></p>
                <p><strong>Deadline:</strong> <?= date('d-m-Y H:i', strtotime($tugas['deadline'])) ?></p>
                <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($tugas['deskripsi'] ?? '-')) ?></p>
            </div>

            <?php if ($dataPengumpulan): ?>
                <div class="alert">
                    Tugas ini sudah dikumpulkan pada
                    <?= date('d-m-Y H:i', strtotime($dataPengumpulan['tanggal_dikumpul'])) ?>.
                </div>
                <div class="form-group">
                    <label>Jawaban yang sudah dikumpulkan</label>
                    <textarea readonly><?= htmlspecialchars($dataPengumpulan['jawaban'] ?? '') ?></textarea>
                </div>
            <?php elseif (strtotime($tugas['deadline']) < time()): ?>
                <div class="alert alert-error">Deadline sudah lewat. Pengumpulan tidak dapat dilakukan.</div>
            <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="id_tugas" value="<?= (int) $id_tugas ?>">

                    <div class="form-group">
                        <label>Jawaban Tugas</label>
                        <textarea name="jawaban" required placeholder="Tuliskan jawaban tugas di sini..."><?= htmlspecialchars($_POST['jawaban'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Tugas
                    </button>
                    <a href="daftarTugas.php" class="btn btn-secondary">Kembali</a>
                </form>
            <?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>
