
<?php
require_once "../config/koneksi.php";
require_once "../config/auth.php";

// Pastikan pengguna sudah login dan merupakan pemilih
wajibLogin();

if (!adalahPemilih()) {
    header("Location: ../admin/dashboard.php");
    exit;
}

// Ambil pesan dari proses voting
$pesan = $_SESSION["pesan_voting"] ?? "";
$jenisPesan = $_SESSION["jenis_pesan"] ?? "info";

unset($_SESSION["pesan_voting"], $_SESSION["jenis_pesan"]);

// Ambil periode voting aktif
$periode = ambilPeriodeAktif($pdo);

// Jika periode aktif tersedia, periksa status voting pengguna
$sudahMemilih = [];

if ($periode) {
    $stmt = $pdo->prepare("
        SELECT kategori
        FROM voting
        WHERE user_id = ? AND periode_id = ?
    ");
    $stmt->execute([$_SESSION["user_id"], $periode["id"]]);

    $hasilVoting = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $sudahMemilih = $hasilVoting;
}

// Ambil data kontestan
$kakang = [];
$senduk = [];

if ($periode) {
    $stmt = $pdo->prepare("
        SELECT * FROM kontestan
        WHERE kategori = 'Kakang'
        ORDER BY nomor_peserta ASC
    ");
    $stmt->execute();
    $kakang = $stmt->fetchAll();

    $stmt = $pdo->prepare("
        SELECT * FROM kontestan
        WHERE kategori = 'Senduk'
        ORDER BY nomor_peserta ASC
    ");
    $stmt->execute();
    $senduk = $stmt->fetchAll();
}

$kakangSudah = in_array("Kakang", $sudahMemilih);
$sendukSudah = in_array("Senduk", $sudahMemilih);

$semuaSudah = $kakangSudah && $sendukSudah;

// Periksa ketersediaan kontestan untuk kategori yang belum dipilih
$kategoriTidakLengkap =
    (!$kakangSudah && count($kakang) === 0) ||
    (!$sendukSudah && count($senduk) === 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Voting - Kakang Senduk Ponorogo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --royal-dark: #0b1120;
            --royal-indigo: #1e1b4b;
            --royal-purple: #311042;
            --gold-primary: #d4af37;
            --gold-light: #f3e5ab;
            --gold-gradient: linear-gradient(135deg, #d4af37 0%, #f3e5ab 50%, #c59b27 100%);
            --royal-gradient: linear-gradient(135deg, #0b1120 0%, #1e1b4b 55%, #311042 100%);
            --text-muted: #64748b;
        }

        body {
            background: #f8fafc;
            font-family: "Plus Jakarta Sans", sans-serif;
            color: #0f172a;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .font-serif {
            font-family: "Playfair Display", serif;
        }

        .navbar-royal {
            background: rgba(11, 17, 32, 0.96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 14px 0;
        }

        .navbar-brand {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar .nav-link {
            color: rgba(255, 255, 255, 0.82) !important;
            margin: 0 5px;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--gold-light) !important;
        }

        .voting-header {
            position: relative;
            overflow: hidden;
            background: var(--royal-gradient);
            color: white;
            padding: 48px 0 54px;
        }

        .voting-header::after {
            content: "";
            position: absolute;
            right: -100px;
            bottom: -220px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.22), transparent 68%);
        }

        .container-voting {
            max-width: 1100px;
            margin: 38px auto 60px;
            padding: 0 15px;
        }

        .text-gold-gradient {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .kartu-periode {
            background: white;
            border: 1px solid #e9edf4;
            border-left: 5px solid var(--gold-primary);
            border-radius: 16px;
            padding: 22px 24px;
            margin-bottom: 25px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.07);
        }

        .kategori-title {
            color: var(--royal-indigo);
            font-weight: 700;
            border-bottom: 2px solid rgba(212, 175, 55, 0.65);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kartu-kontestan {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 12px;
            height: 100%;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.07);
            transition: all .25s ease;
        }

        .kartu-kontestan:hover {
            border-color: rgba(212, 175, 55, 0.75);
            transform: translateY(-5px);
            box-shadow: 0 18px 38px rgba(30, 27, 75, 0.13);
        }

        .kartu-kontestan.selected {
            border: 2px solid var(--gold-primary);
            box-shadow: 0 16px 35px rgba(212, 175, 55, 0.18);
        }

        .kartu-kontestan img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            border-radius: 12px;
            background: #eee;
        }

        .nomor-peserta {
            display: inline-block;
            background: var(--gold-gradient);
            color: var(--royal-dark);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-top: 12px;
        }

        .nama-kontestan {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            margin-top: 10px;
            color: #222;
        }

        .pilihan-radio {
            display: block;
            margin-top: 15px;
            padding: 10px;
            background: #f1f4f9;
            border-radius: 8px;
            cursor: pointer;
        }

        .kartu-kontestan.selected .pilihan-radio {
            background: #fff8dc;
            color: #8a6815;
            font-weight: 700;
        }

        .status-sudah {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .tombol-voting {
            background: var(--royal-gradient);
            color: white;
            border: 1px solid rgba(212, 175, 55, 0.55);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: bold;
        }

        .tombol-voting:hover {
            color: var(--gold-light);
            transform: translateY(-2px);
        }

        .footer-luxury {
            background: #080d1a;
            color: rgba(255, 255, 255, 0.7);
            padding: 28px 0;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }

        @media (max-width: 767.98px) {
            .voting-header { padding: 38px 0 42px; }
            .kartu-kontestan img { height: 260px; }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-royal sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-award-fill me-1"></i>
            KAKANG SENDUK PONOROGO
        </a>

        <button class="navbar-toggler bg-light" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kontestan.php">Kontestan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="voting.php">Voting</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="klasemen.php">Klasemen</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../auth/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="voting-header">
    <div class="container position-relative" style="z-index:1;">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(212,175,55,.15);border:1px solid rgba(212,175,55,.45);color:#f3e5ab;">
            <i class="bi bi-check2-circle me-1"></i> Lembar Pemilihan Resmi
        </span>
        <h1 class="fw-bold mb-2">Pemilihan <span class="text-gold-gradient">Kakang dan Senduk</span></h1>
        <p class="mb-0 text-white-50">Tentukan pilihan Anda untuk mendukung kontestan favorit.</p>
    </div>
</header>

<div class="container-voting">
    <?php if ($pesan !== ""): ?>
        <div class="alert alert-<?=
            htmlspecialchars(
                in_array($jenisPesan, ["success", "danger", "warning", "info"])
                ? $jenisPesan
                : "info"
            )
        ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($pesan) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!$periode): ?>

        <div class="alert alert-warning text-center">
            <h5>Voting Belum Tersedia</h5>
            <p class="mb-0">
                Saat ini belum ada periode voting yang aktif.
                Silakan kembali ketika periode pemilihan sudah dibuka.
            </p>
        </div>

    <?php else: ?>

        <div class="kartu-periode">
            <h5 class="fw-bold text-primary">
                <?= htmlspecialchars($periode["nama_periode"]) ?>
            </h5>

            <p class="mb-1">
                <strong>Mulai:</strong>
                <?= date("d-m-Y H:i", strtotime($periode["tanggal_mulai"])) ?>
            </p>

            <p class="mb-0">
                <strong>Selesai:</strong>
                <?= date("d-m-Y H:i", strtotime($periode["tanggal_selesai"])) ?>
            </p>
        </div>

        <div class="mb-4">
            <h5 class="fw-bold">Status Pilihan Anda</h5>

            <div class="d-flex flex-wrap gap-2">
                <?php if ($kakangSudah): ?>
                    <span class="badge bg-success p-2">
                        <i class="bi bi-check-circle"></i>
                        Kakang sudah dipilih
                    </span>
                <?php else: ?>
                    <span class="badge bg-secondary p-2">
                        Kakang belum dipilih
                    </span>
                <?php endif; ?>

                <?php if ($sendukSudah): ?>
                    <span class="badge bg-success p-2">
                        Senduk sudah dipilih
                    </span>
                <?php else: ?>
                    <span class="badge bg-secondary p-2">
                        Senduk belum dipilih
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($semuaSudah): ?>

            <div class="status-sudah text-center">
                <h5 class="fw-bold">Voting Selesai!</h5>
                <p class="mb-3">
                    Anda sudah memberikan suara untuk kategori Kakang
                    dan Senduk pada periode ini.
                </p>

                <a href="klasemen.php" class="btn btn-success">
                    Lihat Hasil Voting
                </a>
            </div>

        <?php elseif ($kategoriTidakLengkap): ?>

            <div class="alert alert-warning">
                Kontestan untuk salah satu kategori belum tersedia.
                Silakan hubungi admin agar data kontestan dilengkapi
                sebelum voting dilakukan.
            </div>

        <?php else: ?>

            <form action="../proses/simpan-voting.php"
                  method="POST"
                  id="formVoting">

                <input type="hidden"
                       name="periode_id"
                       value="<?= (int) $periode["id"] ?>">

                <?php if (!$kakangSudah): ?>

                    <section class="mb-5">
                        <h4 class="kategori-title">Pilih Kakang</h4>

                        <div class="row g-4">

                            <?php foreach ($kakang as $item): ?>
                                <div class="col-md-4 col-sm-6">
                                    <div class="kartu-kontestan">

                                        <?php
                                        $foto = !empty($item["foto"])
                                            ? "../uploads/" . rawurlencode(basename($item["foto"]))
                                            : "";
                                        ?>

                                        <?php if ($foto): ?>
                                            <img
                                                src="<?= htmlspecialchars($foto) ?>"
                                                alt="Foto <?= htmlspecialchars($item["nama"]) ?>"
                                            >
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="height:210px;">
                                                <span class="text-muted">
                                                    Foto belum tersedia
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <span class="nomor-peserta">
                                            <?= htmlspecialchars($item["nomor_peserta"]) ?>
                                        </span>

                                        <h5 class="nama-kontestan">
                                            <?= htmlspecialchars($item["nama"]) ?>
                                        </h5>

                                        <p class="text-muted mb-0">
                                            <?= htmlspecialchars($item["asal_instansi"] ?? "-") ?>
                                        </p>

                                        <label class="pilihan-radio" for="kakang<?= (int) $item["id"] ?>">
                                            <input
                                                type="radio"
                                                name="kakang"
                                                id="kakang<?= (int) $item["id"] ?>"
                                                value="<?= (int) $item["id"] ?>"
                                                required
                                                class="form-check-input me-2"
                                            >
                                            Pilih Kakang ini
                                        </label>

                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </section>

                <?php else: ?>

                    <div class="status-sudah">
                        Anda sudah memilih kategori Kakang.
                    </div>

                <?php endif; ?>


                <?php if (!$sendukSudah): ?>

                    <section class="mb-5">
                        <h4 class="kategori-title">Pilih Senduk</h4>

                        <div class="row g-4">

                            <?php foreach ($senduk as $item): ?>
                                <div class="col-md-4 col-sm-6">
                                    <div class="kartu-kontestan">

                                        <?php
                                        $foto = !empty($item["foto"])
                                            ? "../uploads/" . rawurlencode(basename($item["foto"]))
                                            : "";
                                        ?>

                                        <?php if ($foto): ?>
                                            <img
                                                src="<?= htmlspecialchars($foto) ?>"
                                                alt="Foto <?= htmlspecialchars($item["nama"]) ?>"
                                            >
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="height:210px;">
                                                <span class="text-muted">
                                                    Foto belum tersedia
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <span class="nomor-peserta">
                                            <?= htmlspecialchars($item["nomor_peserta"]) ?>
                                        </span>

                                        <h5 class="nama-kontestan">
                                            <?= htmlspecialchars($item["nama"]) ?>
                                        </h5>

                                        <p class="text-muted mb-0">
                                            <?= htmlspecialchars($item["asal_instansi"] ?? "-") ?>
                                        </p>

                                        <label class="pilihan-radio" for="senduk<?= (int) $item["id"] ?>">
                                            <input
                                                type="radio"
                                                name="senduk"
                                                id="senduk<?= (int) $item["id"] ?>"
                                                value="<?= (int) $item["id"] ?>"
                                                required
                                                class="form-check-input me-2"
                                            >
                                            Pilih Senduk ini
                                        </label>

                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </section>

                <?php else: ?>

                    <div class="status-sudah">
                        Anda sudah memilih kategori Senduk.
                    </div>

                <?php endif; ?>


                <div class="text-center mb-5">
                    <div class="alert alert-info">
                        Periksa kembali pilihan Anda sebelum menekan tombol
                        kirim. Suara yang sudah tersimpan tidak dapat diubah
                        melalui halaman pemilih.
                    </div>

                    <button type="submit" class="tombol-voting">
                        Kirim Suara
                    </button>
                </div>

            </form>

        <?php endif; ?>

    <?php endif; ?>

</div>

<footer class="footer-luxury text-center">
    <div class="container">
        <h5 class="font-serif fw-bold text-gold-gradient mb-1">
            <i class="bi bi-award-fill me-1"></i>
            Voting Kakang Senduk Ponorogo
        </h5>
        <p class="small mb-0">
            &copy; <?= date("Y") ?> Sistem Informasi Pemilihan Duta Wisata Kabupaten Ponorogo
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const formVoting = document.getElementById("formVoting");

document.querySelectorAll("#formVoting input[type='radio']").forEach(function(radio) {
    radio.addEventListener("change", function() {
        document.querySelectorAll(`input[name="${radio.name}"]`).forEach(function(item) {
            item.closest(".kartu-kontestan")?.classList.remove("selected");
        });

        radio.closest(".kartu-kontestan")?.classList.add("selected");
    });
});

formVoting?.addEventListener("submit", function(e) {
    const yakin = confirm(
        "Apakah Anda yakin dengan pilihan tersebut? Suara yang sudah dikirim tidak dapat diubah."
    );

    if (!yakin) {
        e.preventDefault();
    }
});
</script>

</body>
</html>
