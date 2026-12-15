<?php
require_once "../config/koneksi.php";
require_once "../config/auth.php";

wajibAdmin();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: kontestan.php");
    exit;
}

// Ambil data kontestan
$stmt = $pdo->prepare("SELECT * FROM kontestan WHERE id = ?");
$stmt->execute([$id]);
$kontestan = $stmt->fetch();

if (!$kontestan) {
    header("Location: kontestan.php");
    exit;
}

$pesan = "";
$berhasil = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nomor = trim($_POST["nomor_peserta"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $kategori = $_POST["kategori"] ?? "";
    $asal = trim($_POST["asal_instansi"] ?? "");
    $visi = trim($_POST["visi"] ?? "");
    $misi = trim($_POST["misi"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    $fotoBaru = $kontestan["foto"];
    $fileUploadBaru = null;

    if (
        $nomor === "" ||
        $nama === "" ||
        !in_array($kategori, ["Kakang", "Senduk"], true)
    ) {
        $pesan = "Nomor peserta, nama, dan kategori wajib diisi.";
    } else {

        // Periksa apakah ada foto baru
        if (
            isset($_FILES["foto"]) &&
            $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
                $pesan = "Upload foto gagal.";
            } else {

                $tmp = $_FILES["foto"]["tmp_name"];
                $ukuran = $_FILES["foto"]["size"];
                $mime = mime_content_type($tmp);

                $formatDiizinkan = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if ($ukuran > 2 * 1024 * 1024) {
                    $pesan = "Ukuran foto maksimal 2 MB.";
                } elseif (!isset($formatDiizinkan[$mime])) {
                    $pesan = "Format foto harus JPG, PNG, atau WEBP.";
                } else {

                    $folderUpload = "../uploads/";

                    if (!is_dir($folderUpload)) {
                        mkdir($folderUpload, 0755, true);
                    }

                    $namaFile = bin2hex(random_bytes(16))
                        . "." . $formatDiizinkan[$mime];

                    if (move_uploaded_file(
                        $tmp,
                        $folderUpload . $namaFile
                    )) {
                        $fotoBaru = $namaFile;
                        $fileUploadBaru = $namaFile;
                    } else {
                        $pesan = "Foto gagal disimpan.";
                    }
                }
            }
        }

        if ($pesan === "") {
            try {

                $update = $pdo->prepare("
                    UPDATE kontestan
                    SET
                        nomor_peserta = ?,
                        nama = ?,
                        kategori = ?,
                        foto = ?,
                        asal_instansi = ?,
                        visi = ?,
                        misi = ?,
                        deskripsi = ?
                    WHERE id = ?
                ");

                $update->execute([
                    $nomor,
                    $nama,
                    $kategori,
                    $fotoBaru,
                    $asal,
                    $visi,
                    $misi,
                    $deskripsi,
                    $id
                ]);

                // Hapus foto lama setelah data berhasil diperbarui
                if (
                    $fileUploadBaru &&
                    !empty($kontestan["foto"])
                ) {
                    $fotoLama = "../uploads/" .
                        basename($kontestan["foto"]);

                    if (is_file($fotoLama)) {
                        unlink($fotoLama);
                    }
                }

                $berhasil = true;
                $pesan = "Data kontestan berhasil diperbarui.";

                // Ambil ulang data terbaru
                $stmt = $pdo->prepare(
                    "SELECT * FROM kontestan WHERE id = ?"
                );
                $stmt->execute([$id]);
                $kontestan = $stmt->fetch();

            } catch (PDOException $e) {

                if ($fileUploadBaru) {
                    $pathBaru = "../uploads/" . $fileUploadBaru;

                    if (is_file($pathBaru)) {
                        unlink($pathBaru);
                    }
                }

                $pesan = "Gagal memperbarui data. Nomor peserta mungkin sudah digunakan.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Kontestan - Admin Kakang Senduk Ponorogo</title>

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

        .admin-top-banner {
            background: var(--royal-gradient);
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 28px 32px;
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

        .form-card-luxury {
            background: #fff;
            border-radius: 22px;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .form-card-header {
            background: #fff;
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            padding: 18px 24px;
        }

        .form-label-royal {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--royal-indigo);
            margin-bottom: 6px;
        }

        .form-control-royal,
        .form-select-royal {
            border-radius: 12px;
            padding: 10px 14px;
            border-color: #cbd5e1;
        }

        .form-control-royal:focus,
        .form-select-royal:focus {
            border-color: var(--gold-primary);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.2);
        }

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

        .btn-outline-gold-light {
            background: rgba(255, 255, 255, 0.06);
            color: #f3e5ab;
            border: 1px solid rgba(212, 175, 55, 0.45);
            border-radius: 50px;
            padding: 9px 20px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.25s ease;
        }

        .btn-outline-gold-light:hover {
            background: rgba(212, 175, 55, 0.16);
            color: #fff;
            transform: translateY(-1px);
        }

        .foto-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 16px;
            margin-top: 12px;
            border: 2px solid rgba(212, 175, 55, 0.55);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        }

        .alert-royal-success {
            background: #fffdf7;
            border: 1px solid rgba(212, 175, 55, 0.55);
            color: var(--royal-dark);
            border-radius: 16px;
        }

        .alert-royal-danger {
            background: #fef2f2;
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #991b1b;
            border-radius: 16px;
        }
    </style>
</head>

<body>

<div class="container py-4 py-lg-5" style="max-width: 920px;">

    <!-- Banner Header -->
    <div class="admin-top-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="position-relative z-1">
            <span class="badge rounded-pill mb-2 px-3 py-1"
                  style="background: rgba(212, 175, 55, 0.15); border: 1px solid rgba(212, 175, 55, 0.4); color: #f3e5ab; font-size: 0.74rem; letter-spacing: 0.8px;">
                <i class="bi bi-pencil-square me-1"></i> PERBARUI PROFIL FINALIS
            </span>
            <h2 class="fw-bold mb-1 text-white">
                Edit <span class="text-gold-gradient">Kontestan</span>
            </h2>
            <p class="text-white-50 mb-0">
                Perbarui informasi <strong class="text-white"><?= htmlspecialchars($kontestan["nama"]) ?></strong>
                (#<?= htmlspecialchars($kontestan["nomor_peserta"]) ?>).
            </p>
        </div>

        <a href="kontestan.php" class="btn btn-outline-gold-light position-relative z-1">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar
        </a>
    </div>

    <div class="form-card-luxury">

        <div class="form-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="font-serif fw-bold mb-0" style="color: var(--royal-dark);">
                <i class="bi bi-card-list text-warning me-2"></i>
                Formulir Edit Kontestan
            </h5>
            <span class="badge rounded-pill px-3 py-1 text-dark fw-bold"
                  style="background: var(--gold-gradient); font-size: 0.75rem;">
                <?= htmlspecialchars($kontestan["kategori"]) ?>
            </span>
        </div>

        <div class="card-body p-4 p-lg-5">

            <?php if ($pesan !== ""): ?>
                <div class="alert <?= $berhasil ? "alert-royal-success" : "alert-royal-danger" ?> d-flex align-items-center gap-2 shadow-sm mb-4">
                    <i class="bi <?= $berhasil ? "bi-check-circle-fill text-warning" : "bi-exclamation-triangle-fill text-danger" ?> fs-5"></i>
                    <div><?= htmlspecialchars($pesan) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label form-label-royal">Nomor Peserta</label>
                        <input
                            type="text"
                            name="nomor_peserta"
                            class="form-control form-control-royal"
                            value="<?= htmlspecialchars($kontestan["nomor_peserta"]) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label form-label-royal">Nama Kontestan</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control form-control-royal"
                            value="<?= htmlspecialchars($kontestan["nama"]) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label form-label-royal">Kategori</label>
                        <select name="kategori" class="form-select form-select-royal" required>

                            <option value="Kakang"
                                <?= $kontestan["kategori"] === "Kakang" ? "selected" : "" ?>>
                                Kakang
                            </option>

                            <option value="Senduk"
                                <?= $kontestan["kategori"] === "Senduk" ? "selected" : "" ?>>
                                Senduk
                            </option>

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label form-label-royal">Asal Instansi</label>
                        <input
                            type="text"
                            name="asal_instansi"
                            class="form-control form-control-royal"
                            value="<?= htmlspecialchars($kontestan["asal_instansi"] ?? "") ?>"
                        >
                    </div>

                    <div class="col-12">

                        <label class="form-label form-label-royal">Foto Kontestan</label>

                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            class="form-control form-control-royal"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            <i class="bi bi-info-circle text-warning me-1"></i>
                            Kosongkan jika tidak ingin mengganti foto.
                            Format JPG, PNG, WEBP maksimal 2 MB.
                        </small>

                        <?php if (!empty($kontestan["foto"])): ?>
                            <div>
                                <img
                                    src="../uploads/<?= htmlspecialchars(basename($kontestan["foto"])) ?>"
                                    id="preview"
                                    class="foto-preview"
                                    alt="Foto <?= htmlspecialchars($kontestan["nama"]) ?>"
                                >
                            </div>
                        <?php else: ?>
                            <img
                                id="preview"
                                class="foto-preview"
                                style="display:none"
                                alt="Preview foto"
                            >
                        <?php endif; ?>

                    </div>

                    <div class="col-12">
                        <label class="form-label form-label-royal">Visi</label>
                        <textarea
                            name="visi"
                            class="form-control form-control-royal"
                            rows="3"
                        ><?= htmlspecialchars($kontestan["visi"] ?? "") ?></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label form-label-royal">Misi</label>
                        <textarea
                            name="misi"
                            class="form-control form-control-royal"
                            rows="4"
                        ><?= htmlspecialchars($kontestan["misi"] ?? "") ?></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label form-label-royal">Deskripsi</label>
                        <textarea
                            name="deskripsi"
                            class="form-control form-control-royal"
                            rows="4"
                        ><?= htmlspecialchars($kontestan["deskripsi"] ?? "") ?></textarea>
                    </div>

                    <div class="col-12 pt-3 d-flex flex-wrap gap-2">

                        <button type="submit" class="btn btn-gold-luxury">
                            <i class="bi bi-save-fill me-1"></i>
                            Simpan Perubahan
                        </button>

                        <a href="kontestan.php" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                            Batal
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
const inputFoto = document.getElementById("foto");
const preview = document.getElementById("preview");

inputFoto.addEventListener("change", function () {
    const file = this.files[0];

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>