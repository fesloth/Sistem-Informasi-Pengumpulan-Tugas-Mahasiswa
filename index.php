
<?php
session_start();

// Jika dosen sudah login, arahkan ke dashboard dosen
if (isset($_SESSION['id_dosen'])) {
    header("Location: dosen/dashboardDosen.php");
    exit;
}

// Jika mahasiswa sudah login, arahkan ke dashboard mahasiswa
if (isset($_SESSION['NIM'])) {
    header("Location: mahasiswa/dashboardMahasiswa.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aplikasi Pengumpulan Tugas</title>

    <link rel="stylesheet" href="style/style.css">
</head>
<body>

    <div class="container">
        <div class="welcome-box">

            <h1>Aplikasi Pengumpulan Tugas</h1>

            <p>
                Selamat datang di aplikasi pengumpulan tugas mahasiswa.
                Silakan pilih jenis akun untuk melanjutkan.
            </p>

            <div class="login-options">

                <a href="dosen/loginDosen.php" class="btn btn-dosen">
                    Login Dosen
                </a>

                <a href="mahasiswa/loginMahasiswa.php" class="btn btn-mahasiswa">
                    Login Mahasiswa
                </a>

            </div>

        </div>
    </div>

</body>
</html>
