
<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

// Mengambil ID kontestan dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: kontestan.php");
    exit;
}

// Mengambil data kontestan
$stmt = $pdo->prepare("SELECT * FROM kontestan WHERE id = ? LIMIT 1");
$stmt->execute([$id]);

$kontestan = $stmt->fetch();

// Jika kontestan tidak ditemukan
if (!$kontestan) {
    header("Location: kontestan.php");
    exit;
}

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Memeriksa foto kontestan
$fotoPath = __DIR__ . '/../uploads/' . ($kontestan['foto'] ?? '');
$fotoTersedia = !empty($kontestan['foto']) && is_file($fotoPath);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail <?= e($kontestan['nama']) ?> - Kakang Senduk Ponorogo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        :root {
            --bg-body: #f8fafc;
            --royal-dark: #0b1120;
            --royal-indigo: #1e1b4b;
            --royal-purple: #311042;
            --gold-primary: #d4af37;
            --gold-light: #f3e5ab;
            --gold-gradient: linear-gradient(135deg, #d4af37 0%, #f3e5ab 50%, #c59b27 100%);
            --royal-gradient: linear-gradient(135deg, #0b1120 0%, #1e1b4b 55%, #311042 100%);
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --card-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.08);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-body);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .text-gold-gradient {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar-royal {
            background: rgba(11, 17, 32, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 15px 0;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.35rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar-brand i {
            -webkit-text-fill-color: #d4af37;
            margin-right: 6px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            font-size: 0.95rem;
            margin: 0 6px;
        }

        .nav-link:hover, .nav-link.active {
            color: #f3e5ab !important;
        }

        .btn-gold-luxury {
            background: var(--gold-gradient);
            color: #0b1120;
            font-weight: 700;
            border: none;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
        }

        .btn-gold-luxury:hover {
            transform: translateY(-2px);
            color: #0b1120;
        }

        .btn-royal-gradient {
            background: var(--royal-gradient);
            color: #fff;
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 50px;
            font-weight: 600;
            padding: 10px 22px;
        }

        .btn-royal-gradient:hover {
            color: #f3e5ab;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 27, 75, 0.28);
        }

        .btn-outline-royal {
            border: 1.5px solid rgba(30, 27, 75, 0.24);
            color: var(--royal-indigo);
            border-radius: 50px;
            font-weight: 600;
            padding: 10px 22px;
        }

        .btn-outline-royal:hover {
            border-color: var(--gold-primary);
            background: rgba(212, 175, 55, 0.10);
            color: var(--royal-dark);
        }

        .detail-header {
            background: var(--royal-gradient);
            position: relative;
            overflow: hidden;
            padding: 68px 0 78px;
            color: #fff;
        }

        .detail-header::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -8%;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.18) 0%, rgba(11, 17, 32, 0) 70%);
        }

        .badge-royal {
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #f3e5ab;
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .detail-header h1 {
            font-size: 2.75rem;
            font-weight: 700;
        }

        .detail-card {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            padding: 32px;
            box-shadow: var(--card-shadow);
        }

        .candidate-image-wrap {
            position: relative;
            height: 450px;
            overflow: hidden;
            border-radius: 20px;
            background: #e2e8f0;
        }

        .candidate-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .candidate-placeholder {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            color: #64748b;
            font-size: 92px;
        }

        .category-badge {
            background: var(--royal-gradient);
            color: #f3e5ab;
            border: 1px solid rgba(212, 175, 55, 0.45);
            border-radius: 50px;
            padding: 8px 16px;
            font-weight: 600;
        }

        .section-title {
            color: var(--royal-indigo);
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 18px;
        }

        footer.footer-luxury {
            background: #080d1a;
            color: rgba(255, 255, 255, 0.75);
            padding: 55px 0 30px;
            margin-top: 60px;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }

        @media (max-width: 768px) {
            .detail-header {
                padding: 55px 0 65px;
            }
            .detail-header h1 {
                font-size: 2.1rem;
            }
            .detail-card {
                padding: 20px;
            }
            .candidate-image-wrap {
                height: 360px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-royal sticky-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-award-fill"></i>
            Kakang Senduk Ponorogo
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="kontestan.php">Kontestan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="klasemen.php">Hasil Voting</a>
                </li>

                <?php if (sudahLogin()): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="voting.php">Voting</a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <span class="nav-link text-warning">
                            <i class="bi bi-person-circle me-1"></i>
                            Hai, <?= e($_SESSION['nama']) ?>
                        </span>
                    </li>

                    <li class="nav-item mt-2 mt-lg-0">
                        <a class="btn btn-gold-luxury btn-sm px-3 py-2 ms-lg-2 rounded-pill"
                           href="../auth/logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../auth/login.php">Login</a>
                    </li>

                    <li class="nav-item mt-2 mt-lg-0">
                        <a class="btn btn-gold-luxury btn-sm px-4 py-2 ms-lg-2 rounded-pill"
                           href="../auth/register.php">Daftar</a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>

<!-- HEADER -->
<header class="detail-header">
    <div class="container position-relative">
        <span class="badge-royal">
            <i class="bi bi-person-badge me-1"></i> Profil Finalis
        </span>
        <h1 class="mt-3 mb-2"><?= e($kontestan['nama']) ?></h1>
        <p class="mb-0 text-white-50 fs-5">
            Informasi lengkap calon Kakang dan Senduk Ponorogo
        </p>
    </div>
</header>

<!-- DETAIL KONTESAN -->
<section class="container py-5">

    <div class="detail-card">

        <div class="row g-4 align-items-start">

            <!-- FOTO -->
            <div class="col-lg-5">

                <?php if ($fotoTersedia): ?>

                    <div class="candidate-image-wrap">
                    <img
                        src="../uploads/<?= e($kontestan['foto']) ?>"
                        class="candidate-image"
                        alt="Foto <?= e($kontestan['nama']) ?>">
                    </div>

                <?php else: ?>

                    <div class="candidate-image-wrap">
                        <div class="candidate-placeholder">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

            <!-- INFORMASI UTAMA -->
            <div class="col-lg-7">

                <span class="badge category-badge mb-3">
                    <?= e($kontestan['kategori']) ?>
                </span>

                <h2 class="fw-bold">
                    <?= e($kontestan['nama']) ?>
                </h2>

                <p class="text-muted">
                    <i class="bi bi-person-badge"></i>
                    Nomor Peserta:
                    <strong><?= e($kontestan['nomor_peserta']) ?></strong>
                </p>

                <div class="info-box">
                    <i class="bi bi-building text-success"></i>
                    <strong>Asal Instansi</strong>
                    <p class="mb-0 mt-1">
                        <?= e($kontestan['asal_instansi'] ?: 'Belum tersedia') ?>
                    </p>
                </div>

                <h5 class="section-title mt-4">
                    <i class="bi bi-person-lines-fill"></i>
                    Deskripsi Kontestan
                </h5>

                <p>
                    <?= nl2br(e($kontestan['deskripsi'] ?: 'Belum ada deskripsi.')) ?>
                </p>

            </div>

        </div>

        <hr class="my-4">

        <!-- VISI -->
        <div class="mb-4">

            <h4 class="section-title">
                <i class="bi bi-eye-fill"></i>
                Visi
            </h4>

            <p>
                <?= nl2br(e($kontestan['visi'] ?: 'Belum ada visi.')) ?>
            </p>

        </div>

        <!-- MISI -->
        <div class="mb-4">

            <h4 class="section-title">
                <i class="bi bi-list-check"></i>
                Misi
            </h4>

            <p>
                <?= nl2br(e($kontestan['misi'] ?: 'Belum ada misi.')) ?>
            </p>

        </div>

        <!-- TOMBOL -->
        <div class="d-flex flex-wrap gap-2 mt-4">

            <a href="kontestan.php" class="btn btn-outline-royal">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Kontestan
            </a>

            <?php if (adalahPemilih()): ?>

                <a href="voting.php" class="btn btn-royal-gradient">
                    <i class="bi bi-check-circle"></i>
                    Halaman Voting
                </a>

            <?php elseif (!sudahLogin()): ?>

                <a href="../auth/login.php" class="btn btn-royal-gradient">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login untuk Voting
                </a>

            <?php endif; ?>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="footer-luxury text-center text-md-start">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h5 class="font-serif fw-bold text-gold-gradient mb-2">
                    <i class="bi bi-award-fill me-1"></i>
                    Voting Kakang Senduk Ponorogo
                </h5>
                <p class="small text-white-50 mb-0">
                    Sistem Informasi Pemilihan Duta Wisata Daerah Kabupaten Ponorogo Berbasis Web.
                </p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0">
                <span class="badge bg-dark border border-secondary text-white-50 px-3 py-2 rounded-pill">
                    <i class="bi bi-shield-check text-warning me-1"></i> Sistem Voting Terverifikasi
                </span>
            </div>
        </div>
        <hr class="border-secondary opacity-25 my-4">
        <div class="text-center small text-white-50">
            &copy; <?= date('Y') ?> Aplikasi Voting Kakang Senduk Ponorogo. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
