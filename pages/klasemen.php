<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

// Mengambil periode voting aktif
$periode = ambilPeriodeAktif($pdo);

// Menyiapkan data klasemen
$klasemen = [
    'Kakang' => [],
    'Senduk' => []
];

$totalSuara = [
    'Kakang' => 0,
    'Senduk' => 0
];

if ($periode) {
    // Mengambil jumlah suara setiap kontestan
    $sql = "
        SELECT
            k.id,
            k.nomor_peserta,
            k.nama,
            k.kategori,
            k.foto,
            COUNT(v.id) AS jumlah_suara
        FROM kontestan k
        LEFT JOIN voting v
            ON v.kontestan_id = k.id
            AND v.periode_id = ?
        GROUP BY
            k.id,
            k.nomor_peserta,
            k.nama,
            k.kategori,
            k.foto
        ORDER BY jumlah_suara DESC, k.nomor_peserta ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$periode['id']]);

    $data = $stmt->fetchAll();

    // Memisahkan kategori Kakang dan Senduk
    foreach ($data as $item) {
        $kategori = $item['kategori'];

        $klasemen[$kategori][] = $item;
        $totalSuara[$kategori] += (int) $item['jumlah_suara'];
    }
}

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Menghitung jumlah seluruh suara
$jumlahSeluruhSuara = $totalSuara['Kakang'] + $totalSuara['Senduk'];
$totalKontestan = count($klasemen['Kakang']) + count($klasemen['Senduk']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Voting - Kakang Senduk Ponorogo</title>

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

        /* ================= HEADER (SELARAS DENGAN HERO INDEX.PHP) ================= */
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

        /* ================= SECTION HEADERS ================= */
        .section-title {
            font-size: 1.95rem;
            font-weight: 700;
            color: var(--royal-dark);
            margin-bottom: 6px;
        }

        .section-divider {
            width: 60px;
            height: 4px;
            background: var(--gold-gradient);
            border-radius: 10px;
            margin-bottom: 24px;
        }

        /* ================= SUMMARY CARDS ================= */
        .summary-card-luxury {
            background: #fff;
            border-radius: 20px;
            padding: 30px 24px;
            height: 100%;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: var(--card-shadow);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .summary-card-luxury::before {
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

        .summary-card-luxury:hover {
            transform: translateY(-6px);
            box-shadow: var(--card-shadow-hover);
        }

        .summary-card-luxury:hover::before {
            opacity: 1;
        }

        .summary-icon-box {
            width: 62px;
            height: 62px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.08) 0%, rgba(212, 175, 55, 0.16) 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: var(--royal-indigo);
        }

        /* ================= RANKING CARDS ================= */
        .ranking-card-luxury {
            background: #fff;
            border-radius: 22px;
            padding: 24px;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: var(--card-shadow);
            height: 100%;
            transition: all 0.35s ease;
        }

        .ranking-card-luxury:hover {
            transform: translateY(-6px);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(212, 175, 55, 0.45);
        }

        .ranking-card-top {
            border: 1.5px solid rgba(212, 175, 55, 0.65);
            background: linear-gradient(180deg, #fffdf7 0%, #ffffff 100%);
        }

        .rank-number {
            width: 36px;
            height: 36px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: rgba(30, 27, 75, 0.08);
            color: var(--royal-indigo);
            font-weight: 700;
            font-size: 0.9rem;
        }

        .rank-first {
            background: var(--gold-gradient);
            color: #0b1120;
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.35);
        }

        .badge-rank-top {
            background: rgba(11, 17, 32, 0.9);
            color: #f3e5ab;
            border: 1px solid rgba(212, 175, 55, 0.5);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-rank-normal {
            background: rgba(30, 27, 75, 0.08);
            color: var(--royal-indigo);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .candidate-photo {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            object-fit: cover;
            border: 2px solid rgba(212, 175, 55, 0.35);
        }

        .candidate-placeholder {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #64748b;
            font-size: 32px;
            flex-shrink: 0;
        }

        .progress-luxury {
            height: 10px;
            border-radius: 50px;
            background-color: #e2e8f0;
            overflow: hidden;
        }

        .progress-bar-royal {
            background: var(--royal-gradient);
            border-radius: 50px;
            transition: width 0.6s ease;
        }

        .progress-bar-gold {
            background: var(--gold-gradient);
            border-radius: 50px;
            transition: width 0.6s ease;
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
                    <a class="nav-link" href="kontestan.php">Kontestan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="klasemen.php">Hasil Voting</a>
                </li>

                <?php if (sudahLogin()): ?>

                    <?php if (adalahPemilih()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="voting.php">Voting</a>
                        </li>
                    <?php endif; ?>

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
                    <i class="bi bi-trophy-fill me-1"></i> Rekapitulasi Perolehan Suara
                </span>

                <h1 class="header-title">
                    Hasil <span class="text-gold-gradient">Voting</span><br>
                    Kakang Senduk Ponorogo
                </h1>

                <p class="mt-3 text-white-50 fs-5 mb-0" style="line-height: 1.65;">
                    Klasemen sementara perolehan dukungan masyarakat untuk calon Kakang dan Senduk Kabupaten Ponorogo.
                </p>
            </div>

            <div class="col-lg-4">
                <div class="header-emblem-box text-center text-lg-start d-flex align-items-center justify-content-center justify-content-lg-start gap-3">
                    <i class="bi bi-bar-chart-fill fs-1 text-gold-gradient"></i>
                    <div>
                        <div class="text-white-50 small text-uppercase fw-semibold">Total Suara Masuk</div>
                        <div class="font-serif fw-bold fs-3 text-white">
                            <?= number_format($jumlahSeluruhSuara) ?>
                        </div>
                        <div class="small text-gold-gradient fw-semibold">
                            <?= $periode ? e($periode['nama_periode']) : 'Periode Belum Aktif' ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

<section class="container py-5">

    <!-- INFORMASI PERIODE -->
    <?php if ($periode): ?>

        <div class="p-4 rounded-4 bg-white border mb-5 shadow-sm d-flex flex-column flex-md-row align-items-center justify-content-between gap-3"
             style="border-color: rgba(212, 175, 55, 0.35) !important;">
            <div class="d-flex align-items-center gap-3 text-center text-md-start">
                <div class="summary-icon-box flex-shrink-0">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Periode Aktif</div>
                    <h5 class="fw-bold mb-1" style="color: var(--royal-indigo);">
                        <?= e($periode['nama_periode']) ?>
                    </h5>
                    <small class="text-muted">
                        Data suara diperbarui berdasarkan periode pemilihan yang sedang berlangsung.
                    </small>
                </div>
            </div>
            <span class="badge rounded-pill px-3 py-2 text-dark fw-semibold"
                  style="background: var(--gold-gradient);">
                <i class="bi bi-broadcast me-1"></i> Sedang Berlangsung
            </span>
        </div>

    <?php else: ?>

        <div class="alert alert-light border text-center py-4 rounded-4 shadow-sm mb-5">
            <i class="bi bi-exclamation-circle fs-4 text-warning d-block mb-2"></i>
            Belum ada periode voting yang sedang berlangsung. Hasil suara belum tersedia.
        </div>

    <?php endif; ?>

    <!-- RINGKASAN -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="summary-card-luxury text-center">
                <div class="summary-icon-box">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h2 class="fw-bold mt-3 mb-1" style="color: var(--royal-indigo);">
                    <?= $totalKontestan ?>
                </h2>
                <p class="text-muted fw-medium mb-0">Jumlah Kontestan</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card-luxury text-center">
                <div class="summary-icon-box">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h2 class="fw-bold mt-3 mb-1" style="color: var(--royal-indigo);">
                    <?= number_format($jumlahSeluruhSuara) ?>
                </h2>
                <p class="text-muted fw-medium mb-0">Jumlah Seluruh Suara</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card-luxury text-center">
                <div class="summary-icon-box">
                    <i class="bi bi-award-fill"></i>
                </div>
                <h2 class="fw-bold mt-3 mb-1" style="color: var(--royal-indigo);">
                    <?= count($klasemen['Kakang']) ?> / <?= count($klasemen['Senduk']) ?>
                </h2>
                <p class="text-muted fw-medium mb-0">Finalis Kakang / Senduk</p>
            </div>
        </div>

    </div>

    <!-- KLASEMEN KAKANG -->
    <div class="mb-5 pt-2">

        <h3 class="section-title">
            <i class="bi bi-person-badge text-warning me-2"></i>
            Klasemen Kakang
        </h3>
        <div class="section-divider"></div>

        <?php if (count($klasemen['Kakang']) > 0): ?>

            <div class="row g-4">

                <?php foreach ($klasemen['Kakang'] as $index => $item): ?>

                    <?php
                    $suara = (int) $item['jumlah_suara'];

                    $persentase = $totalSuara['Kakang'] > 0
                        ? ($suara / $totalSuara['Kakang']) * 100
                        : 0;

                    $fotoPath = __DIR__ . '/../uploads/' . ($item['foto'] ?? '');
                    $fotoTersedia = !empty($item['foto']) && is_file($fotoPath);
                    $isTop = ($index === 0 && $suara > 0);
                    ?>

                    <div class="col-lg-6">

                        <div class="ranking-card-luxury <?= $isTop ? 'ranking-card-top' : '' ?>">

                            <div class="d-flex align-items-center gap-3">

                                <?php if ($fotoTersedia): ?>

                                    <img
                                        src="../uploads/<?= e($item['foto']) ?>"
                                        class="candidate-photo"
                                        alt="Foto <?= e($item['nama']) ?>"
                                        loading="lazy">

                                <?php else: ?>

                                    <div class="candidate-placeholder">
                                        <i class="bi bi-person"></i>
                                    </div>

                                <?php endif; ?>

                                <div class="flex-grow-1">

                                    <div class="d-flex align-items-center gap-2 mb-1">

                                        <span class="rank-number <?= $isTop ? 'rank-first' : '' ?>">
                                            <?= $index + 1 ?>
                                        </span>

                                        <span class="<?= $isTop ? 'badge-rank-top' : 'badge-rank-normal' ?>">
                                            <?= $isTop ? '<i class="bi bi-crown-fill text-warning me-1"></i> Unggulan #1' : 'Peringkat ' . ($index + 1) ?>
                                        </span>

                                    </div>

                                    <h5 class="font-serif fw-bold fs-5 mb-0" style="color: var(--royal-dark);">
                                        <?= e($item['nama']) ?>
                                    </h5>

                                    <small class="text-muted">
                                        No. Peserta <?= e($item['nomor_peserta']) ?>
                                    </small>

                                </div>

                            </div>

                            <div class="mt-4 pt-3 border-top">

                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="text-muted small fw-medium">Perolehan Suara</span>
                                    <span class="fw-bold" style="color: var(--royal-indigo);">
                                        <?= number_format($suara) ?> suara
                                        <span class="text-muted fw-normal ms-1">(<?= number_format($persentase, 2) ?>%)</span>
                                    </span>
                                </div>

                                <div class="progress progress-luxury">
                                    <div class="progress-bar <?= $isTop ? 'progress-bar-gold' : 'progress-bar-royal' ?>"
                                         style="width: <?= number_format($persentase, 2, '.', '') ?>%">
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="alert alert-light border text-center py-4 rounded-4">
                Belum ada data kontestan Kakang.
            </div>

        <?php endif; ?>

    </div>

    <!-- KLASEMEN SENDUK -->
    <div class="pt-2">

        <h3 class="section-title">
            <i class="bi bi-person-badge-fill text-warning me-2"></i>
            Klasemen Senduk
        </h3>
        <div class="section-divider"></div>

        <?php if (count($klasemen['Senduk']) > 0): ?>

            <div class="row g-4">

                <?php foreach ($klasemen['Senduk'] as $index => $item): ?>

                    <?php
                    $suara = (int) $item['jumlah_suara'];

                    $persentase = $totalSuara['Senduk'] > 0
                        ? ($suara / $totalSuara['Senduk']) * 100
                        : 0;

                    $fotoPath = __DIR__ . '/../uploads/' . ($item['foto'] ?? '');
                    $fotoTersedia = !empty($item['foto']) && is_file($fotoPath);
                    $isTop = ($index === 0 && $suara > 0);
                    ?>

                    <div class="col-lg-6">

                        <div class="ranking-card-luxury <?= $isTop ? 'ranking-card-top' : '' ?>">

                            <div class="d-flex align-items-center gap-3">

                                <?php if ($fotoTersedia): ?>

                                    <img
                                        src="../uploads/<?= e($item['foto']) ?>"
                                        class="candidate-photo"
                                        alt="Foto <?= e($item['nama']) ?>"
                                        loading="lazy">

                                <?php else: ?>

                                    <div class="candidate-placeholder">
                                        <i class="bi bi-person"></i>
                                    </div>

                                <?php endif; ?>

                                <div class="flex-grow-1">

                                    <div class="d-flex align-items-center gap-2 mb-1">

                                        <span class="rank-number <?= $isTop ? 'rank-first' : '' ?>">
                                            <?= $index + 1 ?>
                                        </span>

                                        <span class="<?= $isTop ? 'badge-rank-top' : 'badge-rank-normal' ?>">
                                            <?= $isTop ? '<i class="bi bi-crown-fill text-warning me-1"></i> Unggulan #1' : 'Peringkat ' . ($index + 1) ?>
                                        </span>

                                    </div>

                                    <h5 class="font-serif fw-bold fs-5 mb-0" style="color: var(--royal-dark);">
                                        <?= e($item['nama']) ?>
                                    </h5>

                                    <small class="text-muted">
                                        No. Peserta <?= e($item['nomor_peserta']) ?>
                                    </small>

                                </div>

                            </div>

                            <div class="mt-4 pt-3 border-top">

                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <span class="text-muted small fw-medium">Perolehan Suara</span>
                                    <span class="fw-bold" style="color: var(--royal-indigo);">
                                        <?= number_format($suara) ?> suara
                                        <span class="text-muted fw-normal ms-1">(<?= number_format($persentase, 2) ?>%)</span>
                                    </span>
                                </div>

                                <div class="progress progress-luxury">
                                    <div class="progress-bar <?= $isTop ? 'progress-bar-gold' : 'progress-bar-royal' ?>"
                                         style="width: <?= number_format($persentase, 2, '.', '') ?>%">
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="alert alert-light border text-center py-4 rounded-4">
                Belum ada data kontestan Senduk.
            </div>

        <?php endif; ?>

    </div>

    <div class="text-center mt-5">
        <a href="kontestan.php" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">
            <i class="bi bi-people me-2"></i>
            Lihat Daftar Kontestan
        </a>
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