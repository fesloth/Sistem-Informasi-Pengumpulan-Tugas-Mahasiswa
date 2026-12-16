<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['NIM'])) {
    header("Location: loginMahasiswa.php");
    exit;
}

$nim = $_SESSION['NIM'];
$nama_mahasiswa = $_SESSION['nama_mahasiswa'] ?? 'Mahasiswa';
$id_tugas = isset($_GET['id_tugas']) ? (int) $_GET['id_tugas'] : (int) ($_POST['id_tugas'] ?? 0);
$error = '';
$pesan = '';

$query = $pdo->prepare("SELECT t.*, d.nama_dosen FROM tugas t JOIN dosen d ON t.id_dosen = d.id_dosen WHERE t.id_tugas = ?");
$query->execute([$id_tugas]);
$tugas = $query->fetch(PDO::FETCH_ASSOC);

if (!$tugas) {
    header("Location: daftarTugas.php");
    exit;
}

$queryPengumpulan = $pdo->prepare("SELECT * FROM pengumpulan_tugas WHERE id_tugas = ? AND NIM = ?");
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
        $simpan = $pdo->prepare("INSERT INTO pengumpulan_tugas (id_tugas, NIM, jawaban, tanggal_dikumpul) VALUES (?, ?, ?, NOW())");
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
</head>
<body class="dashboard-mahasiswa">
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> Portal Tugas</div>
        <nav class="sidebar-menu">
            <a href="dashboardMahasiswa.php"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="daftarTugas.php"><i class="fa-solid fa-book-open"></i> Daftar Tugas</a>
            <a href="kumpulkanTugas.php" class="active"><i class="fa-solid fa-file-arrow-up"></i> Kumpulkan Tugas</a>
            <a href="lihatNilai.php"><i class="fa-solid fa-star"></i> Lihat Nilai</a>
            <a href="../logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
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
                <div class="alert">Tugas ini sudah dikumpulkan pada <?= date('d-m-Y H:i', strtotime($dataPengumpulan['tanggal_dikumpul'])) ?>.</div>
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
                    <button type="submit" class="btn"><i class="fa-solid fa-paper-plane"></i> Kirim Tugas</button>
                    <a href="daftarTugas.php" class="btn btn-secondary">Kembali</a>
                </form>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
