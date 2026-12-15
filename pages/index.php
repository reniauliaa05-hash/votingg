<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

// Ambil periode voting aktif
$periode = ambilPeriodeAktif($pdo);

// Hitung jumlah kontestan
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM kontestan");
$totalKontestan = (int) $stmt->fetch()['total'];

// Ambil tiga kontestan terbaru
$stmt = $pdo->query("
    SELECT *
    FROM kontestan
    ORDER BY id DESC
    LIMIT 3
");

$kontestan = $stmt->fetchAll();

// Status periode voting
$statusPeriode = $periode
    ? 'Sedang Berlangsung'
    : 'Belum Tersedia';

// Data pengguna
$namaPengguna = $_SESSION['nama'] ?? '';
$isLogin = sudahLogin();
$isAdmin = $isLogin && adalahAdmin();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Voting Kakang Senduk Ponorogo</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS Utama (Opsional jika masih dibutuhkan komponen lain) -->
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
            padding: 12px 28px;
            border-radius: 50px;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
        }

        .btn-gold-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(212, 175, 55, 0.45);
            color: #0b1120;
        }

        .btn-outline-gold {
            background: transparent;
            color: #f3e5ab;
            border: 1.5px solid rgba(212, 175, 55, 0.6);
            font-weight: 600;
            padding: 11px 28px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background: rgba(212, 175, 55, 0.15);
            border-color: #f3e5ab;
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-royal-gradient {
            background: var(--royal-gradient);
            color: #fff;
            font-weight: 600;
            border: 1px solid rgba(212, 175, 55, 0.3);
            padding: 11px 26px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-royal-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 27, 75, 0.35);
            color: #f3e5ab;
        }

        /* ================= HERO SECTION ================= */
        .hero-luxury {
            background: var(--royal-gradient);
            position: relative;
            padding: 100px 0 120px;
            color: #fff;
            overflow: hidden;
        }

        /* Aksen Cahaya Latar Belakang */
        .hero-luxury::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.18) 0%, rgba(11, 17, 32, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-luxury::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 450px;
            height: 450px;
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

        .hero-title {
            font-size: 3.3rem;
            font-weight: 700;
            line-height: 1.2;
            margin-top: 20px;
        }

        .text-gold-gradient {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-emblem-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(212, 175, 55, 0.25);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 45px 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .hero-icon {
            font-size: 130px;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 10px 20px rgba(212, 175, 55, 0.25));
            animation: floatIcon 4s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* ================= SECTION HEADERS ================= */
        .section-title {
            font-size: 2.3rem;
            font-weight: 700;
            color: var(--royal-dark);
            margin-bottom: 10px;
        }

        .section-divider {
            width: 70px;
            height: 4px;
            background: var(--gold-gradient);
            border-radius: 10px;
            margin: 0 auto 15px;
        }

        .section-subtitle {
            color: var(--text-muted);
            font-size: 1.05rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ================= INFO CARDS ================= */
        .info-card-luxury {
            background: #fff;
            border-radius: 20px;
            padding: 35px 25px;
            height: 100%;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: var(--card-shadow);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .info-card-luxury::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gold-gradient);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .info-card-luxury:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-shadow-hover);
        }

        .info-card-luxury:hover::before {
            opacity: 1;
        }

        .info-icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.08) 0%, rgba(212, 175, 55, 0.15) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 32px;
            color: var(--royal-indigo);
        }

        /* ================= PERIODE VOTING CARD ================= */
        .periode-card-luxury {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 24px;
            padding: 45px 30px;
            border: 1px solid rgba(212, 175, 55, 0.35);
            box-shadow: var(--card-shadow);
            position: relative;
        }

        .periode-badge-active {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #fff;
            padding: 10px 22px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 6px 15px rgba(16, 185, 129, 0.25);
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

        .badge-category-luxury {
            position: absolute;
            top: 16px;
            right: 16px;
            background: rgba(11, 17, 32, 0.85);
            backdrop-filter: blur(8px);
            color: #f3e5ab;
            border: 1px solid rgba(212, 175, 55, 0.5);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* ================= CTA BANNER ================= */
        .cta-luxury-box {
            background: var(--royal-gradient);
            border-radius: 28px;
            padding: 60px 30px;
            color: #fff;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.2);
        }

        .cta-luxury-box::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        /* ================= FOOTER ================= */
        footer.footer-luxury {
            background: #080d1a;
            color: rgba(255, 255, 255, 0.75);
            padding: 60px 0 30px;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.3rem;
            }
            .hero-luxury {
                padding: 70px 0 80px;
            }
            .hero-icon {
                font-size: 95px;
            }
        }
    </style>
</head>

<body>

<!-- ==================================================
     NAVBAR
================================================== -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-royal sticky-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-award-fill"></i>
            Kakang Senduk Ponorogo
        </a>

        <button class="navbar-toggler border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="kontestan.php">Kontestan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="klasemen.php">Hasil Voting</a>
                </li>

                <?php if ($isLogin && !$isAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="voting.php">Voting</a>
                    </li>
                <?php endif; ?>

                <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/dashboard.php">Dashboard Admin</a>
                    </li>
                <?php endif; ?>

                <?php if ($isLogin): ?>
                    <li class="nav-item ms-lg-2">
                        <span class="nav-link text-warning">
                            <i class="bi bi-person-circle me-1"></i>
                            Hai, <?= htmlspecialchars($namaPengguna) ?>
                        </span>
                    </li>

                    <li class="nav-item mt-2 mt-lg-0">
                        <a class="btn btn-gold-luxury btn-sm px-3 py-2 ms-lg-2" href="../auth/logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../auth/login.php">Login</a>
                    </li>

                    <li class="nav-item mt-2 mt-lg-0">
                        <a class="btn btn-gold-luxury btn-sm px-4 py-2 ms-lg-2" href="../auth/register.php">
                            Daftar
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>


<!-- ==================================================
     HERO SECTION
================================================== -->
<section class="hero-luxury">
    <div class="container position-relative z-1">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <span class="badge-royal">
                    <i class="bi bi-stars me-1"></i> Pemilihan Duta Wisata Daerah
                </span>

                <h1 class="hero-title">
                    Voting <span class="text-gold-gradient">Kakang Senduk</span><br>
                    Kabupaten Ponorogo
                </h1>

                <p class="mt-4 text-white-50 fs-5" style="line-height: 1.7;">
                    Kenali para calon duta wisata daerah dan berikan dukungan Anda secara transparan.
                    Bersama-sama kita dukung generasi muda untuk melestarikan budaya dan pesona pariwisata Ponorogo.
                </p>

                <div class="mt-4 pt-2 d-flex flex-wrap gap-3">
                    <a href="kontestan.php" class="btn btn-gold-luxury">
                        <i class="bi bi-people-fill me-2"></i> Lihat Kontestan
                    </a>

                    <?php if ($isLogin && !$isAdmin): ?>
                        <a href="voting.php" class="btn btn-outline-gold">
                            <i class="bi bi-check-circle me-2"></i> Mulai Voting
                        </a>
                    <?php elseif (!$isLogin): ?>
                        <a href="../auth/login.php" class="btn btn-outline-gold">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login untuk Voting
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <div class="hero-emblem-box">
                    <i class="bi bi-award hero-icon"></i>
                    <h4 class="font-serif text-white fw-bold mt-3 mb-1">
                        Kakang & Senduk
                    </h4>
                    <p class="text-gold-gradient fw-semibold mb-0">
                        Duta Wisata Kabupaten Ponorogo
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ==================================================
     INFORMASI PEMILIHAN
================================================== -->
<section class="container py-5 mt-3">
    <div class="text-center mb-5">
        <h2 class="section-title">Informasi Pemilihan</h2>
        <div class="section-divider"></div>
        <p class="section-subtitle">
            Ringkasan data dan status terkini penyelenggaraan Kakang Senduk Ponorogo.
        </p>
    </div>

    <div class="row g-4">
        <!-- Jumlah Kontestan -->
        <div class="col-md-4">
            <div class="info-card-luxury text-center">
                <div class="info-icon-wrapper">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h2 class="mt-4 fw-bold mb-1" style="color: var(--royal-indigo);">
                    <?= $totalKontestan ?>
                </h2>
                <p class="text-muted fw-medium mb-0">Total Kontestan Terdaftar</p>
            </div>
        </div>

        <!-- Status Voting -->
        <div class="col-md-4">
            <div class="info-card-luxury text-center">
                <div class="info-icon-wrapper">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h4 class="mt-4 fw-bold mb-1" style="color: var(--royal-indigo);">
                    <?= htmlspecialchars($statusPeriode) ?>
                </h4>
                <p class="text-muted fw-medium mb-0">Status Pemilihan</p>
            </div>
        </div>

        <!-- Kategori -->
        <div class="col-md-4">
            <div class="info-card-luxury text-center">
                <div class="info-icon-wrapper">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <h4 class="mt-4 fw-bold mb-1" style="color: var(--royal-indigo);">
                    Kakang & Senduk
                </h4>
                <p class="text-muted fw-medium mb-0">Kategori Duta Wisata</p>
            </div>
        </div>
    </div>
</section>


<!-- ==================================================
     PERIODE VOTING
================================================== -->
<section class="container pb-5">
    <div class="periode-card-luxury text-center">
        <div class="info-icon-wrapper mb-3" style="width: 65px; height: 65px;">
            <i class="bi bi-calendar-event"></i>
        </div>

        <h3 class="section-title fs-2">Jadwal Periode Voting</h3>
        <div class="section-divider"></div>

        <?php if ($periode): ?>
            <h5 class="fw-bold mt-4" style="color: var(--royal-indigo);">
                <?= htmlspecialchars($periode['nama_periode']) ?>
            </h5>

            <div class="d-inline-flex flex-wrap justify-content-center gap-4 my-3 px-4 py-3 rounded-4 bg-white border">
                <div>
                    <small class="text-muted d-block text-uppercase fw-semibold">Waktu Mulai</small>
                    <span class="fw-bold text-dark">
                        <i class="bi bi-clock text-warning me-1"></i>
                        <?= date('d M Y, H:i', strtotime($periode['tanggal_mulai'])) ?> WIB
                    </span>
                </div>
                <div class="vr d-none d-sm-block"></div>
                <div>
                    <small class="text-muted d-block text-uppercase fw-semibold">Waktu Berakhir</small>
                    <span class="fw-bold text-dark">
                        <i class="bi bi-clock-history text-danger me-1"></i>
                        <?= date('d M Y, H:i', strtotime($periode['tanggal_selesai'])) ?> WIB
                    </span>
                </div>
            </div>

            <div class="mt-2">
                <span class="periode-badge-active d-inline-block">
                    <i class="bi bi-broadcast me-1"></i> Voting Sedang Berlangsung
                </span>
            </div>

        <?php else: ?>
            <div class="alert alert-warning d-inline-block mt-3 mb-0 rounded-pill px-4">
                <i class="bi bi-exclamation-circle me-1"></i>
                Saat ini belum ada periode voting yang aktif.
            </div>
        <?php endif; ?>
    </div>
</section>


<!-- ==================================================
     KONTESAN TERBARU
================================================== -->
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Kenali Para Kontestan</h2>
        <div class="section-divider"></div>
        <p class="section-subtitle">
            Profil singkat calon finalis Kakang dan Senduk Kabupaten Ponorogo.
        </p>
    </div>

    <div class="row g-4">
        <?php if (count($kontestan) > 0): ?>
            <?php foreach ($kontestan as $item): ?>
                <?php
                $namaFoto = !empty($item['foto']) ? basename($item['foto']) : '';
                $pathFoto = __DIR__ . '/../uploads/' . $namaFoto;
                $fotoTersedia = $namaFoto !== '' && is_file($pathFoto);
                $urlFoto = $fotoTersedia ? '../uploads/' . rawurlencode($namaFoto) : '';
                ?>

                <div class="col-lg-4 col-md-6">
                    <div class="candidate-card-luxury">
                        <div class="candidate-img-wrapper">
                            <span class="badge-category-luxury">
                                <?= htmlspecialchars($item['kategori']) ?>
                            </span>

                            <?php if ($fotoTersedia): ?>
                                <img src="<?= htmlspecialchars($urlFoto) ?>"
                                     alt="Foto <?= htmlspecialchars($item['nama']) ?>"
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
                                    <?= htmlspecialchars($item['nama']) ?>
                                </h5>

                                <p class="text-muted small mb-4">
                                    <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                                    <?= htmlspecialchars($item['asal_instansi'] ?: '-') ?>
                                </p>
                            </div>

                            <div>
                                <a href="detail-kontestan.php?id=<?= (int) $item['id'] ?>"
                                   class="btn btn-royal-gradient btn-sm w-100 py-2">
                                    <i class="bi bi-eye me-1"></i> Lihat Profil Detail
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
                    Belum ada data kontestan yang tersedia saat ini.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-5">
        <a href="kontestan.php" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">
            <i class="bi bi-grid-fill me-2"></i> Lihat Semua Kontestan
        </a>
    </div>
</section>


<!-- ==================================================
     AJAKAN VOTING
================================================== -->
<section class="container pb-5 mb-4">
    <div class="cta-luxury-box text-center">
        <div class="position-relative z-1">
            <i class="bi bi-patch-check-fill text-gold-gradient" style="font-size: 55px;"></i>

            <h2 class="font-serif fw-bold mt-3 text-white">
                Suara Anda Menentukan Masa Depan Pariwisata!
            </h2>

            <p class="text-white-50 mx-auto mt-2 mb-4" style="max-width: 600px;">
                Berikan dukungan terbaik Anda untuk memilih figur Duta Wisata Kakang Senduk
                Ponorogo yang berintegritas dan berbudaya.
            </p>

            <?php if ($isLogin && !$isAdmin): ?>
                <a href="voting.php" class="btn btn-gold-luxury px-5">
                    <i class="bi bi-check2-circle me-2"></i> Berikan Suara Sekarang
                </a>
            <?php elseif (!$isLogin): ?>
                <a href="../auth/register.php" class="btn btn-gold-luxury px-5">
                    <i class="bi bi-person-plus-fill me-2"></i> Daftar & Mulai Voting
                </a>
            <?php else: ?>
                <a href="../admin/dashboard.php" class="btn btn-gold-luxury px-5">
                    <i class="bi bi-speedometer2 me-2"></i> Masuk Dashboard Admin
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>


<!-- ==================================================
     FOOTER
================================================== -->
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


<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>

</body>
</html>