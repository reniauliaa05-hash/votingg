<?php
require_once "../config/koneksi.php";
require_once "../config/auth.php";

wajibAdmin();

// Filter kategori
$kategori = $_GET["kategori"] ?? "";

if (in_array($kategori, ["Kakang", "Senduk"], true)) {
    $stmt = $pdo->prepare("
        SELECT * FROM kontestan
        WHERE kategori = ?
        ORDER BY id DESC
    ");
    $stmt->execute([$kategori]);
} else {
    $stmt = $pdo->query("
        SELECT * FROM kontestan
        ORDER BY id DESC
    ");
}

$kontestan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kontestan - Admin Kakang Senduk Ponorogo</title>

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

        .btn-gold-luxury {
            background: var(--gold-gradient);
            color: #0b1120;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            padding: 10px 22px;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.28);
            transition: all 0.25s ease;
        }

        .btn-gold-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(212, 175, 55, 0.42);
            color: #0b1120;
        }

        .btn-royal-gradient {
            background: var(--royal-gradient);
            color: #fff;
            font-weight: 600;
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 50px;
            padding: 8px 18px;
            transition: all 0.25s ease;
        }

        .btn-royal-gradient:hover {
            transform: translateY(-1px);
            color: #f3e5ab;
            box-shadow: 0 8px 20px rgba(30, 27, 75, 0.3);
        }

        /* ================= CONTENT CARDS ================= */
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

        .foto-kontestan {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 14px;
            border: 2px solid rgba(212, 175, 55, 0.35);
        }

        .foto-placeholder {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 24px;
        }

        .badge-nomor {
            background: rgba(212, 175, 55, 0.16);
            color: var(--royal-dark);
            border: 1px solid rgba(212, 175, 55, 0.45);
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.78rem;
        }

        .badge-kakang {
            background: rgba(11, 17, 32, 0.9);
            color: #f3e5ab;
            border: 1px solid rgba(212, 175, 55, 0.45);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-senduk {
            background: rgba(49, 16, 66, 0.9);
            color: #fde68a;
            border: 1px solid rgba(212, 175, 55, 0.5);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .btn-edit-gold {
            background: rgba(212, 175, 55, 0.16);
            color: var(--royal-dark);
            border: 1px solid rgba(212, 175, 55, 0.55);
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-edit-gold:hover {
            background: var(--gold-gradient);
            color: #0b1120;
            transform: translateY(-1px);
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

        .form-select-royal {
            border-radius: 12px;
            padding: 10px 14px;
            border-color: #cbd5e1;
        }

        .form-select-royal:focus {
            border-color: var(--gold-primary);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.2);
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

    <a href="kontestan.php" class="active">
        <i class="bi bi-people me-2"></i>
        Data Kontestan
    </a>

    <a href="pemilih.php">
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
                <i class="bi bi-people-fill me-1"></i> MANAJEMEN PESERTA
            </span>
            <h2 class="fw-bold mb-1 text-white">
                Data <span class="text-gold-gradient">Kontestan</span>
            </h2>
            <p class="text-white-50 mb-0">
                Kelola profil, nomor urut, dan kategori finalis Kakang Senduk Ponorogo.
            </p>
        </div>

        <a href="tambah-kontestan.php" class="btn btn-gold-luxury position-relative z-1">
            <i class="bi bi-plus-circle-fill me-1"></i>
            Tambah Kontestan
        </a>
    </div>

    <!-- Filter kategori -->
    <div class="content-card-luxury mb-4">
        <div class="card-body p-4">

            <form method="GET" class="row g-2 align-items-center">

                <div class="col-md-4">
                    <select name="kategori" class="form-select form-select-royal">
                        <option value="">Semua Kategori</option>

                        <option value="Kakang"
                            <?= $kategori === "Kakang" ? "selected" : "" ?>>
                            Kakang
                        </option>

                        <option value="Senduk"
                            <?= $kategori === "Senduk" ? "selected" : "" ?>>
                            Senduk
                        </option>
                    </select>
                </div>

                <div class="col-auto d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-royal-gradient">
                        <i class="bi bi-funnel me-1"></i>
                        Filter
                    </button>

                    <a href="kontestan.php" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.88rem;">
                        Reset
                    </a>
                </div>

            </form>

        </div>
    </div>

    <!-- Tabel kontestan -->
    <div class="content-card-luxury">

        <div class="content-card-header d-flex justify-content-between align-items-center">
            <h5 class="font-serif fw-bold mb-0" style="color: var(--royal-dark);">
                <i class="bi bi-list-ul text-warning me-2"></i>
                Daftar Kontestan
            </h5>
            <span class="badge rounded-pill px-3 py-2 text-dark fw-bold"
                  style="background: var(--gold-gradient);">
                <?= count($kontestan) ?> Data
            </span>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-royal align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Foto</th>
                            <th>Nomor Peserta</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Asal Instansi</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($kontestan) > 0): ?>

                        <?php foreach ($kontestan as $index => $data): ?>

                            <tr>

                                <td class="ps-4 fw-semibold text-muted"><?= $index + 1 ?></td>

                                <td>
                                    <?php if (!empty($data["foto"])): ?>
                                        <img
                                            src="../uploads/<?= htmlspecialchars(basename($data["foto"])) ?>"
                                            class="foto-kontestan"
                                            alt="Foto <?= htmlspecialchars($data["nama"]) ?>"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <div class="foto-placeholder">
                                            <i class="bi bi-person"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="badge-nomor">
                                        #<?= htmlspecialchars($data["nomor_peserta"]) ?>
                                    </span>
                                </td>

                                <td class="fw-bold" style="color: var(--royal-dark);">
                                    <?= htmlspecialchars($data["nama"]) ?>
                                </td>

                                <td>
                                    <span class="<?= $data["kategori"] === "Kakang" ? "badge-kakang" : "badge-senduk" ?>">
                                        <?= htmlspecialchars($data["kategori"]) ?>
                                    </span>
                                </td>

                                <td class="text-muted">
                                    <?= htmlspecialchars($data["asal_instansi"] ?? "-") ?>
                                </td>

                                <td class="pe-4 text-end">
                                    <a href="edit-kontestan.php?id=<?= (int) $data["id"] ?>"
                                       class="btn btn-edit-gold">
                                        <i class="bi bi-pencil-square me-1"></i>
                                        Edit
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                                Belum ada data kontestan.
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