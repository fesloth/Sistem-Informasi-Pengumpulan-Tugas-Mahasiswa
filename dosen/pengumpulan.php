<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['id_dosen'])) {
    header("Location: loginDosen.php");
    exit;
}

$id_dosen = $_SESSION['id_dosen'];
$nama_dosen = $_SESSION['nama_dosen'] ?? 'Dosen';

$id_tugas = isset($_GET['id_tugas']) ? (int) $_GET['id_tugas'] : 0;

$queryTugas = $pdo->prepare("
    SELECT id_tugas, judul_tugas
    FROM tugas
    WHERE id_dosen = ?
    ORDER BY id_tugas DESC
");
$queryTugas->execute([$id_dosen]);
$daftarTugas = $queryTugas->fetchAll(PDO::FETCH_ASSOC);

$sql = "
    SELECT p.*, m.nama_mahasiswa, t.judul_tugas,
           n.nilai, n.feedback
    FROM pengumpulan_tugas p
    JOIN mahasiswa m ON p.NIM = m.NIM
    JOIN tugas t ON p.id_tugas = t.id_tugas
    LEFT JOIN nilai n ON p.id_pengumpulan = n.id_pengumpulan
    WHERE t.id_dosen = ?
";

$params = [$id_dosen];

if ($id_tugas > 0) {
    $sql .= " AND t.id_tugas = ?";
    $params[] = $id_tugas;
}

$sql .= " ORDER BY p.tanggal_dikumpul DESC";

$query = $pdo->prepare($sql);
$query->execute($params);
$pengumpulan = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumpulan Mahasiswa</title>
    <link rel="stylesheet" href="../style/style.css">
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
            <a href="pengumpulan.php" class="active"><i class="fa-solid fa-folder-open"></i> Pengumpulan</a>
            <a href="nilai.php"><i class="fa-solid fa-star"></i> Kelola Nilai</a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-folder-open"></i> Pengumpulan Mahasiswa</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_dosen) ?></div>
        </div>

        <div class="content-card">
            <h3>Filter Tugas</h3>
            <form method="GET">
                <div class="form-group">
                    <label>Pilih Tugas</label>
                    <select name="id_tugas">
                        <option value="0">Semua Tugas</option>
                        <?php foreach ($daftarTugas as $t): ?>
                            <option value="<?= (int) $t['id_tugas'] ?>"
                                <?= $id_tugas === (int) $t['id_tugas'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['judul_tugas']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn">
                    <i class="fa-solid fa-filter"></i> Tampilkan
                </button>
            </form>
        </div>

        <div class="content-card">
            <h3>Daftar Pengumpulan</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Judul Tugas</th>
                            <th>Jawaban</th>
                            <th>Tanggal Dikumpulkan</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($pengumpulan): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($pengumpulan as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_mahasiswa']) ?></td>
                                    <td><?= htmlspecialchars($row['NIM']) ?></td>
                                    <td><?= htmlspecialchars($row['judul_tugas']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($row['jawaban'] ?? '-')) ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal_dikumpul'])) ?></td>
                                    <td><?= $row['nilai'] !== null ? htmlspecialchars($row['nilai']) : 'Belum dinilai' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7">Belum ada pengumpulan tugas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>