<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

$pesan = "";
$jenisPesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '' || $email === '' || $no_hp === '' || $password === '') {
        $pesan = "Semua kolom wajib diisi.";
        $jenisPesan = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
        $jenisPesan = "error";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
        $jenisPesan = "error";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok.";
        $jenisPesan = "error";
    } else {
        // Periksa apakah email sudah digunakan
        $cek = $pdo->prepare(
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );
        $cek->execute([$email]);

        if ($cek->fetch()) {
            $pesan = "Email sudah terdaftar.";
            $jenisPesan = "error";
        } else {
            // Simpan akun pemilih
            $hashPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (nama, email, no_hp, password, role)
                    VALUES (?, ?, ?, ?, 'pemilih')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $nama,
                $email,
                $no_hp,
                $hashPassword
            ]);

            $pesan = "Pendaftaran berhasil! Silakan login.";
            $jenisPesan = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Voting Kakang Senduk Ponorogo</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --royal-dark: #0b1120;
            --royal-indigo: #1e1b4b;
            --royal-purple: #311042;
            --gold-primary: #d4af37;
            --gold-light: #f3e5ab;
            --gold-gradient: linear-gradient(135deg, #d4af37 0%, #f3e5ab 50%, #c59b27 100%);
            --royal-gradient: linear-gradient(135deg, #0b1120 0%, #1e1b4b 55%, #311042 100%);
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--royal-gradient);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            padding: 16px 12px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -15%;
            right: -10%;
            width: 460px;
            height: 460px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.16) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -20%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.16) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        h1, h2, h3, .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .text-gold-gradient {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .register-card-compact {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(212, 175, 55, 0.35);
            padding: 26px 26px;
            border-radius: 22px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            position: relative;
            z-index: 1;
        }

        .brand-emblem-sm {
            width: 48px;
            height: 48px;
            margin: 0 auto 10px;
            border-radius: 15px;
            background: var(--royal-gradient);
            border: 1px solid rgba(212, 175, 55, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.2);
        }

        .register-title-sm {
            color: var(--royal-dark);
            font-weight: 700;
            font-size: 1.55rem;
            margin-bottom: 2px;
        }

        .form-label-compact {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--royal-indigo);
            margin-bottom: 4px;
        }

        .form-control-compact {
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.88rem;
            border-color: #cbd5e1;
        }

        .form-control-compact:focus {
            border-color: var(--gold-primary);
            box-shadow: 0 0 0 0.18rem rgba(212, 175, 55, 0.2);
        }

        .btn-gold-compact {
            background: var(--gold-gradient);
            color: #0b1120;
            font-weight: 700;
            font-size: 0.9rem;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 6px 16px rgba(212, 175, 55, 0.28);
            transition: all 0.2s ease;
        }

        .btn-gold-compact:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(212, 175, 55, 0.42);
            color: #0b1120;
        }

        .link-gold-royal {
            color: var(--royal-indigo);
            font-weight: 700;
            text-decoration: none;
            border-bottom: 1.5px solid rgba(212, 175, 55, 0.65);
            padding-bottom: 1px;
            transition: all 0.2s ease;
        }

        .link-gold-royal:hover {
            color: var(--royal-purple);
            border-bottom-color: var(--royal-purple);
        }

        .alert-royal-success {
            background: #fffdf7;
            border: 1px solid rgba(212, 175, 55, 0.55);
            color: var(--royal-dark);
            border-radius: 12px;
        }

        .alert-royal-danger {
            background: #fef2f2;
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #991b1b;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="register-card-compact">

    <div class="text-center mb-3">
        <div class="brand-emblem-sm">
            <i class="bi bi-person-plus-fill text-gold-gradient"></i>
        </div>
        <span class="badge rounded-pill px-2 py-1 mb-1"
              style="background: rgba(30, 27, 75, 0.08); color: var(--royal-indigo); font-size: 0.65rem; letter-spacing: 0.7px; font-weight: 700;">
            KAKANG SENDUK PONOROGO
        </span>
        <h3 class="register-title-sm">Buat Akun Pemilih</h3>
        <p class="text-muted mb-0" style="font-size: 0.8rem;">
            Daftar untuk berpartisipasi dalam pemilihan duta wisata
        </p>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert <?= $jenisPesan === 'success' ? 'alert-royal-success' : 'alert-royal-danger' ?> d-flex align-items-center gap-2 py-2 px-3 mb-3" style="font-size: 0.8rem;">
            <i class="bi <?= $jenisPesan === 'success' ? 'bi-check-circle-fill text-warning' : 'bi-exclamation-triangle-fill text-danger' ?> fs-6 flex-shrink-0"></i>
            <div><?= htmlspecialchars($pesan) ?></div>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="mb-2">
            <label class="form-label form-label-compact">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control form-control-compact"
                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                   placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="mb-2">
            <label class="form-label form-label-compact">Email</label>
            <input type="email" name="email" class="form-control form-control-compact"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="nama@email.com" required>
        </div>

        <div class="mb-2">
            <label class="form-label form-label-compact">Nomor HP</label>
            <input type="tel" name="no_hp" class="form-control form-control-compact"
                   value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                   placeholder="Contoh: 081234567890" required>
        </div>

        <div class="mb-2">
            <label class="form-label form-label-compact">Password</label>
            <input type="password" name="password" class="form-control form-control-compact"
                   placeholder="Minimal 8 karakter" required>
        </div>

        <div class="mb-3">
            <label class="form-label form-label-compact">Konfirmasi Password</label>
            <input type="password" name="konfirmasi_password"
                   class="form-control form-control-compact"
                   placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn btn-gold-compact w-100">
            <i class="bi bi-check2-circle me-1"></i>
            Daftar Sekarang
        </button>

    </form>

    <div class="text-center mt-3 pt-2 border-top" style="font-size: 0.82rem;">
        <span class="text-muted">Sudah punya akun?</span>
        <a href="login.php" class="link-gold-royal ms-1">Login</a>
    </div>

    <div class="text-center mt-2">
        <a href="../pages/index.php" class="text-muted text-decoration-none" style="font-size: 0.78rem;">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Beranda
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>