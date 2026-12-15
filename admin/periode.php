<?php
require_once "../config/koneksi.php";
require_once "../config/auth.php";

wajibAdmin();

$pesan = "";
$jenisPesan = "danger";

// Proses tambah periode
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["tambah_periode"])) {

    $nama = trim($_POST["nama_periode"] ?? "");
    $mulai = $_POST["tanggal_mulai"] ?? "";
    $selesai = $_POST["tanggal_selesai"] ?? "";

    if ($nama === "" || $mulai === "" || $selesai === "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strtotime($selesai) <= strtotime($mulai)) {
        $pesan = "Tanggal selesai harus setelah tanggal mulai.";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO periode_voting
                    (nama_periode, tanggal_mulai, tanggal_selesai, status)
                VALUES (?, ?, ?, 'Nonaktif')
            ");

            $stmt->execute([
                $nama,
                $mulai,
                $selesai
            ]);

            $pesan = "Periode voting berhasil ditambahkan.";
            $jenisPesan = "success";

        } catch (PDOException $e) {
            $pesan = "Gagal menambahkan periode voting.";
        }
    }
}

// Proses mengaktifkan periode
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["aktifkan"])) {

    $id = filter_var(
        $_POST["periode_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        $pesan = "ID periode tidak valid.";
    } else {
        try {
            $stmt = $pdo->prepare("
                SELECT id, tanggal_mulai, tanggal_selesai
                FROM periode_voting
                WHERE id = ?
            ");

            $stmt->execute([$id]);
            $data = $stmt->fetch();

            if (!$data) {
                $pesan = "Periode tidak ditemukan.";
            } elseif (
                strtotime($data["tanggal_mulai"]) > time() ||
                strtotime($data["tanggal_selesai"]) < time()
            ) {
                $pesan = "Periode hanya dapat diaktifkan pada rentang tanggal yang telah ditentukan.";
            } else {
                $pdo->beginTransaction();

                // Nonaktifkan semua periode terlebih dahulu
                $pdo->exec("
                    UPDATE periode_voting
                    SET status = 'Nonaktif'
                ");

                // Aktifkan periode yang dipilih
                $aktif = $pdo->prepare("
                    UPDATE periode_voting
                    SET status = 'Aktif'
                    WHERE id = ?
                ");

                $aktif->execute([$id]);

                $pdo->commit();

                $pesan = "Periode voting berhasil diaktifkan.";
                $jenisPesan = "success";
            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $pesan = "Gagal mengaktifkan periode voting.";
        }
    }
}

// Proses menonaktifkan periode
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nonaktifkan"])) {

    $id = filter_var(
        $_POST["periode_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        $pesan = "ID periode tidak valid.";
    } else {
        $stmt = $pdo->prepare("
            UPDATE periode_voting
            SET status = 'Nonaktif'
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $pesan = "Periode voting berhasil dinonaktifkan.";
        $jenisPesan = "success";
    }
}

// Ambil daftar periode
$daftarPeriode = $pdo->query("
    SELECT *
    FROM periode_voting
    ORDER BY id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Periode Voting - Admin Kakang Senduk Ponorogo</title>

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

        /* ================= BUTTONS ================= */
        .btn-gold-luxury {
            background: var(--gold-gradient);
            color: #0b1120;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            padding: 10px 24px;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.28);
            transition: all 0.25s ease;
        }

        .btn-gold-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(212, 175, 55, 0.42);
            color: #0b1120;
        }

        .btn-activate-royal {
            background: var(--royal-gradient);
            color: #f3e5ab;
            font-weight: 600;
            border: 1px solid rgba(212, 175, 55, 0.45);
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.74rem;
            transition: all 0.2s ease;
        }

        .btn-activate-royal:hover {
            transform: translateY(-1px);
            color: #fff;
            box-shadow: 0 6px 16px rgba(30, 27, 75, 0.3);
        }

        .btn-deactivate-soft {
            background: rgba(220, 38, 38, 0.1);
            color: #b91c1c;
            font-weight: 600;
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.74rem;
            transition: all 0.2s ease;
        }

        .btn-deactivate-soft:hover {
            background: #dc2626;
            color: #fff;
            transform: translateY(-1px);
        }

        /* ================= CONTENT CARDS & FORMS ================= */
        .content-card-luxury {
            background: #fff;
            border-radius: 22px;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .content-card-compact {
            background: #fff;
            border-radius: 18px;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .content-card-header {
            background: #fff;
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            padding: 20px 24px;
        }

        .content-card-header-compact {
            background: #fff;
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            padding: 13px 18px;
        }

        .form-control-royal {
            border-radius: 12px;
            padding: 11px 14px;
            border-color: #cbd5e1;
        }

        .form-control-royal:focus {
            border-color: var(--gold-primary);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.2);
        }

        .badge-status-aktif {
            background: var(--gold-gradient);
            color: #0b1120;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            box-shadow: 0 3px 8px rgba(212, 175, 55, 0.25);
        }

        .badge-status-nonaktif {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .table-royal-compact thead th {
            background-color: #f8fafc;
            color: var(--royal-indigo);
            font-size: 0.71rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 14px;
        }

        .table-royal-compact tbody td {
            padding: 9px 14px;
            border-color: #f1f5f9;
            font-size: 0.85rem;
        }

        .alert-royal-success {
            background: #fffdf7;
            border: 1px solid rgba(212, 175, 55, 0.5);
            color: var(--royal-dark);
            border-radius: 16px;
        }

        .alert-royal-danger {
            background: #fef2f2;
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #991b1b;
            border-radius: 16px;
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

    <a href="pemilih.php">
        <i class="bi bi-person-check me-2"></i>
        Data Pemilih
    </a>

    <a href="hasil-voting.php">
        <i class="bi bi-bar-chart me-2"></i>
        Hasil Voting
    </a>

    <a href="periode.php" class="active">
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
                <i class="bi bi-calendar-range-fill me-1"></i> PENJADWALAN PEMILIHAN
            </span>
            <h2 class="fw-bold mb-1 text-white">
                Pengaturan <span class="text-gold-gradient">Periode Voting</span>
            </h2>
            <p class="text-white-50 mb-0">
                Atur jadwal mulai, batas akhir, dan status aktif pemilihan Kakang Senduk Ponorogo.
            </p>
        </div>

        <span class="badge-admin-gold position-relative z-1">
            <i class="bi bi-calendar2-week me-1"></i> <?= count($daftarPeriode) ?> Periode
        </span>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="alert <?= $jenisPesan === 'success' ? 'alert-royal-success' : 'alert-royal-danger' ?> d-flex align-items-center gap-2 shadow-sm mb-4">
            <i class="bi <?= $jenisPesan === 'success' ? 'bi-check-circle-fill text-warning' : 'bi-exclamation-triangle-fill text-danger' ?> fs-5"></i>
            <div><?= htmlspecialchars($pesan) ?></div>
        </div>
    <?php endif; ?>

    <!-- Form tambah periode -->
    <div class="content-card-luxury mb-4">

        <div class="content-card-header">
            <h5 class="font-serif fw-bold mb-0" style="color: var(--royal-dark);">
                <i class="bi bi-plus-circle-fill text-warning me-2"></i>
                Tambah Periode Voting
            </h5>
        </div>

        <div class="card-body p-4">

            <form method="POST">

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-uppercase text-muted">
                            Nama Periode
                        </label>

                        <input
                            type="text"
                            name="nama_periode"
                            class="form-control form-control-royal"
                            placeholder="Contoh: Pemilihan Kakang Senduk Ponorogo 2027"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-uppercase text-muted">
                            Tanggal dan Jam Mulai
                        </label>

                        <input
                            type="datetime-local"
                            name="tanggal_mulai"
                            class="form-control form-control-royal"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-uppercase text-muted">
                            Tanggal dan Jam Selesai
                        </label>

                        <input
                            type="datetime-local"
                            name="tanggal_selesai"
                            class="form-control form-control-royal"
                            required
                        >
                    </div>

                    <div class="col-12 pt-2">
                        <button
                            type="submit"
                            name="tambah_periode"
                            class="btn btn-gold-luxury"
                        >
                            <i class="bi bi-save-fill me-1"></i>
                            Simpan Periode
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Daftar periode (Compact) -->
    <div class="content-card-compact">

        <div class="content-card-header-compact d-flex justify-content-between align-items-center">
            <h6 class="font-serif fw-bold mb-0" style="color: var(--royal-dark); font-size: 1rem;">
                <i class="bi bi-calendar-week-fill text-warning me-1"></i>
                Daftar Periode Voting
            </h6>
            <span class="badge rounded-pill px-2 py-1 text-dark fw-bold"
                  style="background: var(--gold-gradient); font-size: 0.72rem;">
                <?= count($daftarPeriode) ?> Jadwal
            </span>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-royal-compact align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama Periode</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th class="pe-3 text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($daftarPeriode) > 0): ?>

                        <?php foreach ($daftarPeriode as $index => $data): ?>

                            <tr>

                                <td class="ps-3 fw-semibold text-muted"><?= $index + 1 ?></td>

                                <td class="fw-semibold" style="color: var(--royal-dark);">
                                    <?= htmlspecialchars($data["nama_periode"]) ?>
                                </td>

                                <td class="text-muted" style="font-size: 0.8rem;">
                                    <i class="bi bi-clock text-warning me-1"></i>
                                    <?= date(
                                        "d-m-Y H:i",
                                        strtotime($data["tanggal_mulai"])
                                    ) ?>
                                </td>

                                <td class="text-muted" style="font-size: 0.8rem;">
                                    <i class="bi bi-clock-history text-danger me-1"></i>
                                    <?= date(
                                        "d-m-Y H:i",
                                        strtotime($data["tanggal_selesai"])
                                    ) ?>
                                </td>

                                <td>

                                    <?php if ($data["status"] === "Aktif"): ?>

                                        <span class="badge-status-aktif">
                                            <i class="bi bi-broadcast me-1"></i> Aktif
                                        </span>

                                    <?php else: ?>

                                        <span class="badge-status-nonaktif">
                                            Nonaktif
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td class="pe-3 text-end">

                                    <?php if ($data["status"] === "Aktif"): ?>

                                        <form method="POST" class="d-inline"
                                              onsubmit="return confirm('Nonaktifkan periode ini?')">

                                            <input
                                                type="hidden"
                                                name="periode_id"
                                                value="<?= (int) $data["id"] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="nonaktifkan"
                                                class="btn btn-deactivate-soft"
                                            >
                                                <i class="bi bi-x-circle me-1"></i>
                                                Nonaktifkan
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <form method="POST" class="d-inline"
                                              onsubmit="return confirm('Aktifkan periode ini?')">

                                            <input
                                                type="hidden"
                                                name="periode_id"
                                                value="<?= (int) $data["id"] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="aktifkan"
                                                class="btn btn-activate-royal"
                                            >
                                                <i class="bi bi-check-circle me-1"></i>
                                                Aktifkan
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4" style="font-size: 0.85rem;">
                                <i class="bi bi-calendar-x fs-4 d-block mb-1 opacity-50"></i>
                                Belum ada periode voting.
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