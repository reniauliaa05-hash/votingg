
<?php
require_once "config/koneksi.php";

$pesan = "";
$berhasil = false;

// Cek apakah admin sudah tersedia
$cekAdmin = $pdo->query("
    SELECT COUNT(*) FROM users WHERE role = 'admin'
")->fetchColumn();

if ($cekAdmin > 0) {
    $pesan = "Akun Admin sudah tersedia. Pembuatan admin baru dinonaktifkan.";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $no_hp = trim($_POST["no_hp"] ?? "");

    if ($nama === "" || $email === "" || $password === "" || $no_hp === "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } else {
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (nama, email, no_hp, password, role)
                VALUES (?, ?, ?, ?, 'admin')
            ");

            $stmt->execute([
                $nama,
                $email,
                $no_hp,
                $passwordHash
            ]);

            $berhasil = true;
            $pesan = "Akun Admin berhasil dibuat.";

        } catch (PDOException $e) {
            $pesan = "Gagal membuat akun. Email mungkin sudah digunakan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0">
                <div class="card-body p-4">

                    <h3 class="text-center mb-2">Buat Akun Admin</h3>
                    <p class="text-center text-muted mb-4">
                        Aplikasi Voting Kakang Senduk Ponorogo
                    </p>

                    <?php if ($pesan !== ""): ?>
                        <div class="alert <?= $berhasil ? 'alert-success' : 'alert-info' ?>">
                            <?= htmlspecialchars($pesan) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($cekAdmin == 0 && !$berhasil): ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Nama Admin</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>
                                <input type="text" name="no_hp" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control"
                                       minlength="8" required>
                                <small class="text-muted">Minimal 8 karakter.</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Buat Akun Admin
                            </button>

                        </form>

                    <?php elseif ($berhasil): ?>

                        <a href="auth/login.php" class="btn btn-success w-100">
                            Login sebagai Admin
                        </a>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
