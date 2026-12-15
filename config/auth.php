
<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login
function sudahLogin()
{
    return isset($_SESSION['user_id']);
}

// Memeriksa apakah pengguna adalah admin
function adalahAdmin()
{
    return sudahLogin() && (($_SESSION['role'] ?? '') === 'admin');
}

// Memeriksa apakah pengguna adalah pemilih
function adalahPemilih()
{
    return sudahLogin() && (($_SESSION['role'] ?? '') === 'pemilih');
}

// Memaksa pengguna untuk login
function wajibLogin()
{
    if (!sudahLogin()) {
        header("Location: ../auth/login.php");
        exit;
    }
}

// Membatasi halaman khusus admin
function wajibAdmin()
{
    wajibLogin();

    if (!adalahAdmin()) {
        header("Location: ../pages/index.php");
        exit;
    }
}

// Mengambil periode voting yang sedang aktif
function ambilPeriodeAktif($pdo)
{
    $sql = "SELECT * FROM periode_voting
            WHERE status = 'Aktif'
            AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai
            ORDER BY id DESC
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetch();
}
