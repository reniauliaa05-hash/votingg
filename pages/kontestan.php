<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

// Mengambil kategori dari URL
$kategori = $_GET['kategori'] ?? 'Semua';

// Query daftar kontestan
if (in_array($kategori, ['Kakang', 'Senduk'])) {
    $stmt = $pdo->prepare("
        SELECT * FROM kontestan
        WHERE kategori = ?
        ORDER BY nomor_peserta ASC
    ");
    $stmt->execute([$kategori]);
} else {
    $stmt = $pdo->query("
        SELECT * FROM kontestan
        ORDER BY kategori ASC, nomor_peserta ASC
    ");
}

$kontestan = $stmt->fetchAll();

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Kontestan - Kakang Senduk Ponorogo</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
            --card-shadow-hover: 0 25px 45px -10px rgba(30, 27, 75, 0.16);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .text-gold-gradient {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ================= NAVBAR GLASSMORPHISM ================= */
        .navbar-royal {
            background: rgba(11, 17, 32, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.35rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 0.5px;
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
            transition: color 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: #f3e5ab !important;
        }

        /* ================= BUTTONS ================= */
        .btn-gold-luxury {
            background: var(--gold-gradient);
            color: #0b1120;
            font-weight: 700;
            border: none;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
        }

        .btn-gold-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(212, 175, 55, 0.45);
            color: #0b1120;
        }

        .btn-royal-gradient {
            background: var(--royal-gradient);
            color: #fff;
            font-weight: 600;
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-royal-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 27, 75, 0.35);
            color: #f3e5ab;
        }

        /* ================= HEADER (DISAMAKAN DENGAN HERO INDEX.PHP) ================= */
        header.hero-header-luxury {
            background: var(--royal-gradient);
            position: relative;
            padding: 72px 0 82px;
            color: #fff;
            overflow: hidden;
        }

        header.hero-header-luxury::before {
            content: '';
            position: absolute;
            top: -25%;
            right: -10%;
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.18) 0%, rgba(11, 17, 32, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        header.hero-header-luxury::after {
            content: '';
            position: absolute;
            bottom: -35%;
            left: -10%;
            width: 440px;
            height: 440px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(11, 17, 32, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .badge-royal {
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #f3e5ab;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: inline-block;
        }

        .header-title {
            font-size: 2.75rem;
            font-weight: 700;
            line-height: 1.2;
            margin-top: 16px;
        }

        .header-emblem-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(212, 175, 55, 0.25);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 24px 28px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--royal-dark);
            margin-bottom: 10px;
        }

        .section-divider {
            width: 70px;
            height: 4px;
            background: var(--gold-gradient);
            border-radius: 10px;
            margin: 0 auto 14px;
        }

        /* ================= FILTER BUTTONS ================= */
        .filter-btn {
            border-radius: 50px;
            padding: 10px 24px;
            margin: 4px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .filter-btn-active {
            background: var(--gold-gradient);
            color: #0b1120;
            border: none;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
        }

        .filter-btn-active:hover {
            color: #0b1120;
            transform: translateY(-2px);
        }

        .filter-btn-outline {
            background: #fff;
            color: var(--royal-indigo);
            border: 1px solid rgba(30, 27, 75, 0.2);
        }

        .filter-btn-outline:hover {
            background: rgba(212, 175, 55, 0.12);
            border-color: var(--gold-primary);
            color: var(--royal-dark);
            transform: translateY(-2px);
        }

        /* ================= CANDIDATE CARDS ================= */
        .candidate-card-luxury {
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: var(--card-shadow);
            transition: all 0.4s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .candidate-card-luxury:hover {
            transform: translateY(-10px);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(212, 175, 55, 0.5);
        }

        .candidate-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 300px;
            background: #e2e8f0;
        }

        .candidate-card-luxury img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .candidate-card-luxury:hover img {
            transform: scale(1.06);
        }

        .candidate-placeholder {
            height: 100%;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            color: #64748b;
            font-size: 75px;
        }

        .number-badge-luxury {
            position: absolute;
            top: 16px;
            left: 16px;
            background: var(--gold-gradient);
            color: #0b1120;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .category-badge-luxury {
            position: absolute;
            top: 16px;
            right: 16px;
            background: rgba(11, 17, 32, 0.85);
            backdrop-filter: blur(8px);
            color: #f3e5ab;
            border: 1px solid rgba(212, 175, 55, 0.5);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* ================= FOOTER ================= */
        footer.footer-luxury {
            background: #080d1a;
            color: rgba(255, 255, 255, 0.75);
            padding: 55px 0 30px;
            margin-top: 60px;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }

        @media (max-width: 768px) {
            .header-title {
                font-size: 2.1rem;
            }
            header.hero-header-luxury {
                padding: 55px 0 65px;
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

<!-- HEADER (SELARAS DENGAN HERO INDEX.PHP) -->
<header class="hero-header-luxury">
    <div class="container position-relative z-1">
        <div class="row align-items-center gy-4">

            <div class="col-lg-8">
                <span class="badge-royal">
                    <i class="bi bi-stars me-1"></i> Direktori Finalis Duta Wisata
                </span>

                <h1 class="header-title">
                    Daftar <span class="text-gold-gradient">Kontestan</span><br>
                    Kakang Senduk Ponorogo
                </h1>

                <p class="mt-3 text-white-50 fs-5 mb-0" style="line-height: 1.65;">
                    Kenali profil para calon duta wisata daerah Kabupaten Ponorogo dan pilih favorit Anda.
                </p>
            </div>

            <div class="col-lg-4">
                <div class="header-emblem-box text-center text-lg-start d-flex align-items-center justify-content-center justify-content-lg-start gap-3">
                    <i class="bi bi-people-fill fs-1 text-gold-gradient"></i>
                    <div>
                        <div class="text-white-50 small text-uppercase fw-semibold">Ditampilkan</div>
                        <div class="font-serif fw-bold fs-4 text-white">
                            <?= count($kontestan) ?> Kontestan
                        </div>
                        <div class="small text-gold-gradient fw-semibold">
                            Filter: <?= e($kategori) ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

<!-- DAFTAR KONTESAN -->
<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Para Calon Duta Wisata</h2>
        <div class="section-divider"></div>
        <p class="text-muted">
            Pilih kategori untuk menyaring daftar kontestan
        </p>

        <div class="mt-3">

            <a href="kontestan.php"
               class="btn filter-btn <?= $kategori === 'Semua' ? 'filter-btn-active' : 'filter-btn-outline' ?>">
                <i class="bi bi-grid-fill me-1"></i> Semua
            </a>

            <a href="kontestan.php?kategori=Kakang"
               class="btn filter-btn <?= $kategori === 'Kakang' ? 'filter-btn-active' : 'filter-btn-outline' ?>">
                <i class="bi bi-person-badge me-1"></i> Kakang
            </a>

            <a href="kontestan.php?kategori=Senduk"
               class="btn filter-btn <?= $kategori === 'Senduk' ? 'filter-btn-active' : 'filter-btn-outline' ?>">
                <i class="bi bi-person-badge-fill me-1"></i> Senduk
            </a>

        </div>
    </div>

    <div class="row g-4">

        <?php if (count($kontestan) > 0): ?>

            <?php foreach ($kontestan as $item): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="candidate-card-luxury">

                        <?php
                        $fotoPath = __DIR__ . '/../uploads/' . ($item['foto'] ?? '');
                        ?>

                        <div class="candidate-img-wrapper">
                            <span class="number-badge-luxury">
                                No. <?= e($item['nomor_peserta']) ?>
                            </span>

                            <span class="category-badge-luxury">
                                <?= e($item['kategori']) ?>
                            </span>

                            <?php if (!empty($item['foto']) && is_file($fotoPath)): ?>

                                <img
                                    src="../uploads/<?= e($item['foto']) ?>"
                                    alt="Foto <?= e($item['nama']) ?>"
                                    loading="lazy">

                            <?php else: ?>

                                <div class="candidate-placeholder">
                                    <i class="bi bi-person-circle"></i>
                                </div>

                            <?php endif; ?>
                        </div>

                        <div class="card-body p-4 text-center d-flex flex-column justify-content-between">

                            <div>
                                <h5 class="font-serif fw-bold fs-4 mb-2" style="color: var(--royal-dark);">
                                    <?= e($item['nama']) ?>
                                </h5>

                                <p class="text-muted small mb-4">
                                    <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                                    <?= e($item['asal_instansi'] ?: 'Belum tersedia') ?>
                                </p>
                            </div>

                            <div>
                                <a href="detail-kontestan.php?id=<?= (int)$item['id'] ?>"
                                   class="btn btn-royal-gradient btn-sm w-100 py-2">
                                    <i class="bi bi-eye me-1"></i>
                                    Lihat Profil Detail
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-light border text-center py-4 rounded-4 shadow-sm">
                    <i class="bi bi-info-circle fs-4 text-primary d-block mb-2"></i>
                    Belum ada kontestan untuk kategori ini.
                </div>
            </div>

        <?php endif; ?>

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