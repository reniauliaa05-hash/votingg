<?php
require_once "../config/koneksi.php";
require_once "../config/auth.php";

wajibAdmin();

// Pencarian pemilih
$cari = trim($_GET["cari"] ?? "");

if ($cari !== "") {
    $stmt = $pdo->prepare("
        SELECT
            users.id,
            users.nama,
            users.email,
            users.no_hp,
            users.created_at,
            COUNT(voting.id) AS total_voting
        FROM users
        LEFT JOIN voting ON users.id = voting.user_id
        WHERE users.role = 'pemilih'
          AND (
              users.nama LIKE ?
              OR users.email LIKE ?
              OR users.no_hp LIKE ?
          )
        GROUP BY
            users.id,
            users.nama,
            users.email,
            users.no_hp,
            users.created_at
        ORDER BY users.id DESC
    ");

    $keyword = "%$cari%";

    $stmt->execute([
        $keyword,
        $keyword,
        $keyword
    ]);

} else {

    $stmt = $pdo->query("
        SELECT
            users.id,
            users.nama,
            users.email,
            users.no_hp,
            users.created_at,
            COUNT(voting.id) AS total_voting
        FROM users
        LEFT JOIN voting ON users.id = voting.user_id
        WHERE users.role = 'pemilih'
        GROUP BY
            users.id,
            users.nama,
            users.email,
            users.no_hp,
            users.created_at
        ORDER BY users.id DESC
    ");
}

$pemilih = $stmt->fetchAll();

// Total pemilih
$totalPemilih = $pdo->query("
    SELECT COUNT(*) FROM users WHERE role = 'pemilih'
")->fetchColumn();

// Total pemilih yang sudah voting
$totalSudahVoting = $pdo->query("
    SELECT COUNT(DISTINCT users.id)
    FROM users
    INNER JOIN voting ON users.id = voting.user_id
    WHERE users.role = 'pemilih'
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pemilih - Admin Kakang Senduk Ponorogo</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

        /* ================= SIDEBAR ROYAL ================= */
        .sidebar-royal {
            width: 265px;
            min-height: 100vh;
            background: linear-gradient(180deg, #080d1a 0%, #0b1120 45%, #1e1b4b 100%);
            border-right: 1px solid rgba(212, 175, 55, 0.22);
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            color: #fff;
            z-index: 100;
            box-shadow: 10px 0 30px rgba(11, 17, 32, 0.15);
        }

        .sidebar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 700;
            text-align: center;
            padding-bottom: 22px;
            margin-bottom: 24px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-brand i {
            -webkit-text-fill-color: #d4af37;
            display: block;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .sidebar-royal a {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 0.94rem;
            transition: all 0.25s ease;
            border: 1px solid transparent;
        }

        .sidebar-royal a:hover {
            color: #f3e5ab;
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(3px);
        }

        .sidebar-royal a.active {
            background: var(--gold-gradient);
            color: #0b1120;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.25);
        }

        .sidebar-royal hr {
            border-color: rgba(212, 175, 55, 0.2);
            margin: 18px 0;
        }

        /* ================= MAIN CONTENT ================= */
        .main-royal {
            margin-left: 265px;
            padding: 32px;
        }

        .admin-top-banner {
            background: var(--royal-gradient);
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 30px 32px;
            color: #fff;
            border: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
            margin-bottom: 24px;
        }

        .admin-top-banner::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -8%;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .badge-admin-gold {
            background: var(--gold-gradient);
            color: #0b1120;
            font-weight: 700;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.82rem;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 16px rgba(212, 175, 55, 0.28);
        }

        .btn-royal-gradient {
            background: var(--royal-gradient);
            color: #fff;
            font-weight: 600;
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 50px;
            padding: 9px 20px;
            transition: all 0.25s ease;
        }

        .btn-royal-gradient:hover {
            transform: translateY(-1px);
            color: #f3e5ab;
            box-shadow: 0 8px 20px rgba(30, 27, 75, 0.3);
        }

        /* ================= STAT & CONTENT CARDS ================= */
        .stat-card-luxury {
            background: #fff;
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: var(--card-shadow);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .stat-card-luxury::before {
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

        .stat-card-luxury:hover {
            transform: translateY(-6px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-card-luxury:hover::before {
            opacity: 1;
        }

        .stat-icon-box {
            font-size: 26px;
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.08) 0%, rgba(212, 175, 55, 0.16) 100%);
            color: var(--royal-indigo);
            flex-shrink: 0;
        }

        .content-card-luxury {
            background: #fff;
            border-radius: 22px;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .content-card-header {
            background: #fff;
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            padding: 20px 24px;
        }

        .form-control-royal {
            border-radius: 12px;
            padding: 10px 14px;
            border-color: #cbd5e1;
        }

        .form-control-royal:focus {
            border-color: var(--gold-primary);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.2);
        }

        .table-royal thead th {
            background-color: #f8fafc;
            color: var(--royal-indigo);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 16px;
        }

        .table-royal tbody td {
            padding: 14px 16px;
            border-color: #f1f5f9;
        }

        .badge-suara-royal {
            background: rgba(11, 17, 32, 0.9);
            color: #f3e5ab;
            border: 1px solid rgba(212, 175, 55, 0.45);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-suara-kosong {
            background: #f1f5f9;
            color: #64748b;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        @media(max-width: 768px) {
            .sidebar-royal {
                width: 100%;
                min-height: auto;
                position: relative;
                padding: 20px 15px;
            }

            .main-royal {
                margin-left: 0;
                padding: 18px;
            }

            .admin-top-banner {
                padding: 22px 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar-royal">

    <div class="sidebar-brand">
        <i class="bi bi-award-fill"></i>
        Kakang Senduk<br>Ponorogo
    </div>

    <a href="dashboard.php">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

    <a href="kontestan.php">
        <i class="bi bi-people me-2"></i>
        Data Kontestan
    </a>

    <a href="pemilih.php" class="active">
        <i class="bi bi-person-check me-2"></i>
        Data Pemilih
    </a>

    <a href="hasil-voting.php">
        <i class="bi bi-bar-chart me-2"></i>
        Hasil Voting
    </a>

    <a href="periode.php">
        <i class="bi bi-calendar-event me-2"></i>
        Periode Voting
    </a>

    <hr>

    <a href="../auth/logout.php"
       onclick="return confirm('Yakin ingin logout?')">
        <i class="bi bi-box-arrow-right me-2"></i>
        Logout
    </a>

</aside>

<main class="main-royal">

    <!-- Banner Header -->
    <div class="admin-top-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="position-relative z-1">
            <span class="badge rounded-pill mb-2 px-3 py-1"
                  style="background: rgba(212, 175, 55, 0.15); border: 1px solid rgba(212, 175, 55, 0.4); color: #f3e5ab; font-size: 0.75rem; letter-spacing: 0.8px;">
                <i class="bi bi-person-check-fill me-1"></i> BASIS DATA PENGGUNA
            </span>
            <h2 class="fw-bold mb-1 text-white">
                Data <span class="text-gold-gradient">Pemilih</span>
            </h2>
            <p class="text-white-50 mb-0">
                Pantau akun terdaftar dan status partisipasi suara pemilih.
            </p>
        </div>

        <span class="badge-admin-gold position-relative z-1">
            <i class="bi bi-people me-1"></i> <?= count($pemilih) ?> Ditampilkan
        </span>
    </div>

    <!-- Statistik -->
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="stat-card-luxury">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-medium mb-1">Total Pemilih Terdaftar</p>
                        <h2 class="fw-bold mb-0" style="color: var(--royal-indigo);">
                            <?= $totalPemilih ?>
                        </h2>
                    </div>
                    <div class="stat-icon-box">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card-luxury">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-medium mb-1">Pemilih yang Sudah Voting</p>
                        <h2 class="fw-bold mb-0" style="color: var(--royal-indigo);">
                            <?= $totalSudahVoting ?>
                        </h2>
                    </div>
                    <div class="stat-icon-box">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Daftar pemilih -->
    <div class="content-card-luxury">

        <div class="content-card-header d-flex justify-content-between align-items-center">
            <h5 class="font-serif fw-bold mb-0" style="color: var(--royal-dark);">
                <i class="bi bi-table text-warning me-2"></i>
                Daftar Pemilih
            </h5>
            <span class="badge rounded-pill px-3 py-2 text-dark fw-bold"
                  style="background: var(--gold-gradient);">
                <?= count($pemilih) ?> Akun
            </span>
        </div>

        <div class="card-body p-4">

            <form method="GET" class="row g-2 mb-4">

                <div class="col-md-5">
                    <input
                        type="text"
                        name="cari"
                        class="form-control form-control-royal"
                        placeholder="Cari nama, email, atau nomor HP..."
                        value="<?= htmlspecialchars($cari) ?>"
                    >
                </div>

                <div class="col-auto d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-royal-gradient">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="pemilih.php" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.88rem;">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-hover table-royal align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Pemilih</th>
                            <th>Email</th>
                            <th>Nomor HP</th>
                            <th>Total Suara</th>
                            <th class="pe-4">Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($pemilih) > 0): ?>

                        <?php foreach ($pemilih as $index => $data): ?>

                            <?php $jumlahSuara = (int) $data["total_voting"]; ?>

                            <tr>

                                <td class="ps-4 fw-semibold text-muted"><?= $index + 1 ?></td>

                                <td class="fw-bold" style="color: var(--royal-dark);">
                                    <?= htmlspecialchars($data["nama"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data["email"]) ?>
                                </td>

                                <td class="text-muted">
                                    <?= htmlspecialchars($data["no_hp"]) ?>
                                </td>

                                <td>
                                    <span class="<?= $jumlahSuara > 0 ? 'badge-suara-royal' : 'badge-suara-kosong' ?>">
                                        <?= $jumlahSuara ?> suara
                                    </span>
                                </td>

                                <td class="pe-4 text-muted small">
                                    <i class="bi bi-calendar3 me-1 text-warning"></i>
                                    <?= date(
                                        "d-m-Y",
                                        strtotime($data["created_at"])
                                    ) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-search fs-3 d-block mb-2 opacity-50"></i>
                                Data pemilih tidak ditemukan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>