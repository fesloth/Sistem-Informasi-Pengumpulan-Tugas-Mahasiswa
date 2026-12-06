
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Jika mahasiswa sudah login, langsung ke dashboard
if (isset($_SESSION['NIM'])) {
    header("Location: dashboardMahasiswa.php");
    exit;
}

$error = "";

// Proses login ketika form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim = trim($_POST['NIM'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nim === "" || $password === "") {
        $error = "NIM dan password wajib diisi.";
    } else {
        $query = $pdo->prepare(
            "SELECT NIM, nama_mahasiswa, email, password
             FROM mahasiswa
             WHERE NIM = :nim
             LIMIT 1"
        );

        $query->execute(['nim' => $nim]);
        $mahasiswa = $query->fetch(PDO::FETCH_ASSOC);

        if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {
            session_regenerate_id(true);

            $_SESSION['NIM'] = $mahasiswa['NIM'];
            $_SESSION['nama_mahasiswa'] = $mahasiswa['nama_mahasiswa'];
            $_SESSION['email_mahasiswa'] = $mahasiswa['email'];

            header("Location: dashboardMahasiswa.php");
            exit;
        } else {
            $error = "NIM atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>

<div class="container">
    <div class="welcome-box">
        <h1>Login Mahasiswa</h1>
        <p>Silakan masuk menggunakan NIM dan password Anda.</p>

        <?php if ($error !== ""): ?>
            <p style="color: #dc2626;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="text-align: left; margin-bottom: 18px;">
                <label for="NIM">Nomor Induk Mahasiswa (NIM)</label>
                <input
                    type="text"
                    id="NIM"
                    name="NIM"
                    placeholder="Masukkan NIM"
                    maxlength="15"
                    required
                    style="width: 100%; padding: 13px; margin-top: 8px;"
                >
            </div>

            <div style="text-align: left; margin-bottom: 25px;">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    style="width: 100%; padding: 13px; margin-top: 8px;"
                >
            </div>

            <button type="submit" class="btn btn-mahasiswa"
                style="width: 100%; cursor: pointer;">
                Login
            </button>
        </form>

        <p style="margin-top: 25px; margin-bottom: 0;">
            <a href="../index.php">Kembali ke halaman utama</a>
        </p>
    </div>
</div>

</body>
</html>
