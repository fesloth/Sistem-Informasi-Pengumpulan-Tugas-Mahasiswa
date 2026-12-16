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
        $cekPengumpulan = $pdo->prepare("SELECT COUNT(*) FROM pengumpulan_tugas WHERE id_tugas = ?");
        $cekPengumpulan->execute([$id_tugas]);
        $jumlah = (int) $cekPengumpulan->fetchColumn();
        if ($jumlah > 0) {
            $pesan = "Tugas tidak dapat dihapus karena sudah memiliki pengumpulan mahasiswa.";
        } else {
            try {
                $hapus = $pdo->prepare("DELETE FROM tugas WHERE id_tugas = ? AND id_dosen = ?");
                $hapus->execute([$id_tugas, $id_dosen]);
                $pesan = "Tugas berhasil dihapus.";
            } catch (PDOException $e) {
                $pesan = "Tugas tidak dapat dihapus karena masih memiliki data pengumpulan.";
            }
        }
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i><h2>Portal Tugas</h2></div>
        <nav class="sidebar-menu">
            <a href="dashboardDosen.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
            <a href="tugas.php" class="active"><i class="fa-solid fa-book"></i><span>Kelola Tugas</span></a>
            <a href="tambahTugas.php"><i class="fa-solid fa-circle-plus"></i><span>Tambah Tugas</span></a>
            <a href="pengumpulan.php"><i class="fa-solid fa-folder-open"></i><span>Pengumpulan</span></a>
            <a href="nilai.php"><i class="fa-solid fa-star"></i><span>Kelola Nilai</span></a>
            <a href="../logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
        </nav>
    </aside>
    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-book"></i> Kelola Tugas</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_dosen) ?></div>
        </div>
        <a href="tambahTugas.php" class="btn"><i class="fa-solid fa-plus"></i> Tambah Tugas</a>
        <?php if ($pesan): ?>
            <div class="alert"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>
        <div class="table-card">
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
                                            <a href="editTugas.php?id=<?= (int) $row['id_tugas'] ?>" class="btn"><i class="fa-solid fa-pen"></i> Edit</a>
                                            <form method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                <input type="hidden" name="id_tugas" value="<?= (int) $row['id_tugas'] ?>">
                                                <button type="submit" name="hapus" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="empty">Belum ada tugas yang dibuat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
