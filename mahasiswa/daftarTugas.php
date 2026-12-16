<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['NIM'])) {
    header("Location: loginMahasiswa.php");
    exit;
}

$nim = $_SESSION['NIM'];
$nama_mahasiswa = $_SESSION['nama_mahasiswa'] ?? 'Mahasiswa';

$query = $pdo->prepare("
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
        ON t.id_tugas = p.id_tugas AND p.NIM = ?
    ORDER BY t.deadline ASC
");
$query->execute([$nim]);
$tugas = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> Portal Tugas</div>
        <nav class="sidebar-menu">
            <a href="dashboardMahasiswa.php"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="daftarTugas.php" class="active"><i class="fa-solid fa-book-open"></i> Daftar Tugas</a>
            <a href="lihatNilai.php"><i class="fa-solid fa-star"></i> Lihat Nilai</a>
            <a href="../logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-book-open"></i> Daftar Tugas</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_mahasiswa) ?></div>
        </div>

        <div class="content-card">
            <h3>Semua Tugas</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Tugas</th>
                            <th>Deskripsi</th>
                            <th>Dosen</th>
                            <th>Deadline</th>
                            <th>Status</th>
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
                                <td><?= nl2br(htmlspecialchars($row['deskripsi'] ?? '-')) ?></td>
                                <td><?= htmlspecialchars($row['nama_dosen']) ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($row['deadline'])) ?></td>
                                <td>
                                    <?php if ($row['id_pengumpulan']): ?>
                                        <span class="status status-selesai">Sudah Dikumpulkan</span>
                                    <?php elseif (strtotime($row['deadline']) < time()): ?>
                                        <span class="status status-terlambat">Deadline Lewat</span>
                                    <?php else: ?>
                                        <span class="status status-belum">Belum Dikumpulkan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!$row['id_pengumpulan'] && strtotime($row['deadline']) >= time()): ?>
                                        <a href="kumpulkanTugas.php?id_tugas=<?= (int) $row['id_tugas'] ?>" class="btn">
                                            <i class="fa-solid fa-upload"></i> Kumpulkan
                                        </a>
                                    <?php else: ?>
                                        <a href="kumpulkanTugas.php?id_tugas=<?= (int) $row['id_tugas'] ?>" class="btn">
                                            <i class="fa-solid fa-eye"></i> Lihat
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7">Belum ada tugas tersedia.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>
