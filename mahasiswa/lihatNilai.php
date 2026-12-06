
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
        p.id_pengumpulan,
        p.tanggal_dikumpul,
        t.judul_tugas,
        d.nama_dosen,
        n.nilai,
        n.feedback
    FROM pengumpulan_tugas p
    JOIN tugas t ON p.id_tugas = t.id_tugas
    JOIN dosen d ON t.id_dosen = d.id_dosen
    LEFT JOIN nilai n ON p.id_pengumpulan = n.id_pengumpulan
    WHERE p.NIM = ?
    ORDER BY p.tanggal_dikumpul DESC
");
$query->execute([$nim]);
$dataNilai = $query->fetchAll(PDO::FETCH_ASSOC);

$totalDinilai = 0;
$totalNilai = 0;

foreach ($dataNilai as $row) {
    if ($row['nilai'] !== null) {
        $totalDinilai++;
        $totalNilai += (float) $row['nilai'];
    }
}

$rataRata = $totalDinilai > 0 ? $totalNilai / $totalDinilai : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Nilai</title>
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
        .stats-container { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; margin-bottom: 25px; }
        .stat-card { background: white; padding: 22px; border-radius: 13px; box-shadow: 0 3px 12px #0f172a0f; display: flex; align-items: center; gap: 15px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; background: #CCFBF1; color: #0F766E; display: flex; justify-content: center; align-items: center; font-size: 22px; }
        .stat-card h3 { margin: 0; color: #164E63; font-size: 25px; }
        .stat-card p { margin: 5px 0 0; color: #64748B; font-size: 13px; }
        .content-card { background: white; padding: 25px; border-radius: 14px; box-shadow: 0 3px 12px #0f172a0f; }
        .content-card h3 { color: #164E63; margin-top: 0; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 700px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #E2E8F0; }
        th { background: #F1F5F9; color: #164E63; }
        td { color: #334155; }
        .status { display: inline-block; padding: 6px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-selesai { background: #CCFBF1; color: #115E59; }
        .status-belum { background: #FEF3C7; color: #92400E; }
        @media(max-width:800px) {
            .dashboard-layout { flex-direction: column; }
            .sidebar { width: auto; min-height: auto; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; }
            .main-content { padding: 18px; }
            .topbar { align-items: flex-start; flex-direction: column; }
        }
        @media(max-width:500px) {
            .stats-container { grid-template-columns: 1fr; }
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
            <a href="kumpulkanTugas.php"><i class="fa-solid fa-file-arrow-up"></i> Kumpulkan Tugas</a>
            <a href="lihatNilai.php" class="active"><i class="fa-solid fa-star"></i> Lihat Nilai</a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h2><i class="fa-solid fa-star"></i> Lihat Nilai</h2>
            <div class="user-info"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($nama_mahasiswa) ?></div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-check-circle"></i></div>
                <div>
                    <h3><?= $totalDinilai ?></h3>
                    <p>Tugas Sudah Dinilai</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
                <div>
                    <h3><?= $totalDinilai > 0 ? number_format($rataRata, 2) : '-' ?></h3>
                    <p>Rata-rata Nilai</p>
                </div>
            </div>
        </div>

        <div class="content-card">
            <h3>Riwayat Nilai Tugas</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Tugas</th>
                            <th>Dosen</th>
                            <th>Tanggal Dikumpulkan</th>
                            <th>Nilai</th>
                            <th>Feedback</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($dataNilai): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($dataNilai as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['judul_tugas']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_dosen']) ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal_dikumpul'])) ?></td>
                                    <td>
                                        <?= $row['nilai'] !== null
                                            ? htmlspecialchars($row['nilai'])
                                            : '-' ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['feedback'] ?? '-') ?></td>
                                    <td>
                                        <?php if ($row['nilai'] !== null): ?>
                                            <span class="status status-selesai">Sudah Dinilai</span>
                                        <?php else: ?>
                                            <span class="status status-belum">Belum Dinilai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7">Belum ada tugas yang dikumpulkan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>
