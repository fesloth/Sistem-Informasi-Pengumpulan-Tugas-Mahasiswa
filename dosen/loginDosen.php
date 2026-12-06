
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Jika dosen sudah login, langsung ke dashboard
if (isset($_SESSION['id_dosen'])) {
    header("Location: dashboardDosen.php");
    exit;
}

$error = "";

// Proses login ketika form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === "" || $password === "") {
        $error = "Email dan password wajib diisi.";
    } else {
        $query = $pdo->prepare(
            "SELECT id_dosen, nama_dosen, email, password
             FROM dosen
             WHERE email = :email
             LIMIT 1"
        );

        $query->execute(['email' => $email]);
        $dosen = $query->fetch(PDO::FETCH_ASSOC);

        if ($dosen && password_verify($password, $dosen['password'])) {
            session_regenerate_id(true);

            $_SESSION['id_dosen'] = $dosen['id_dosen'];
            $_SESSION['nama_dosen'] = $dosen['nama_dosen'];
            $_SESSION['email_dosen'] = $dosen['email'];

            header("Location: dashboardDosen.php");
            exit;
        } else {
            $error = "Email atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dosen</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>

<div class="container">
    <div class="welcome-box">
        <h1>Login Dosen</h1>
        <p>Silakan masuk menggunakan akun dosen Anda.</p>

        <?php if ($error !== ""): ?>
            <p style="color: #dc2626;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="text-align: left; margin-bottom: 18px;">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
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

            <button type="submit" class="btn btn-dosen"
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
