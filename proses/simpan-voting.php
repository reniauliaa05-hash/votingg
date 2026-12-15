
<?php
session_start();

require_once "../config/koneksi.php";
require_once "../config/auth.php";

// Pastikan pengguna sudah login
wajibLogin();

// Pastikan hanya pemilih yang bisa melakukan voting
if (!adalahPemilih()) {
    header("Location: ../pages/index.php");
    exit;
}

// Pastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/voting.php");
    exit;
}

// Ambil data dari form
$user_id = $_SESSION["user_id"];
$periode_id = (int) ($_POST["periode_id"] ?? 0);

$pilihan = [
    "Kakang" => $_POST["kakang"] ?? null,
    "Senduk" => $_POST["senduk"] ?? null
];

try {
    // Pastikan periode masih aktif
    $periode = ambilPeriodeAktif($pdo);

    if (!$periode || (int) $periode["id"] !== $periode_id) {
        throw new Exception("Periode voting sudah berakhir atau tidak aktif.");
    }

    $pdo->beginTransaction();

    foreach ($pilihan as $kategori => $kontestan_id) {

        // Periksa apakah pemilih sudah memberikan suara
        $cekVoting = $pdo->prepare("
            SELECT id
            FROM voting
            WHERE user_id = ?
              AND kategori = ?
              AND periode_id = ?
            LIMIT 1
        ");

        $cekVoting->execute([
            $user_id,
            $kategori,
            $periode_id
        ]);

        // Jika sudah pernah voting, lewati kategori ini
        if ($cekVoting->fetch()) {
            continue;
        }

        // Jika belum memilih kategori ini, pilihan wajib tersedia
        if (empty($kontestan_id)) {
            throw new Exception(
                "Silakan pilih satu kontestan kategori " . $kategori . "."
            );
        }

        $kontestan_id = (int) $kontestan_id;

        // Pastikan kontestan benar-benar ada dan sesuai kategori
        $cekKontestan = $pdo->prepare("
            SELECT id
            FROM kontestan
            WHERE id = ?
              AND kategori = ?
            LIMIT 1
        ");

        $cekKontestan->execute([
            $kontestan_id,
            $kategori
        ]);

        if (!$cekKontestan->fetch()) {
            throw new Exception(
                "Kontestan kategori " . $kategori . " tidak valid."
            );
        }

        // Simpan suara
        $simpan = $pdo->prepare("
            INSERT INTO voting
                (user_id, kontestan_id, kategori, periode_id)
            VALUES
                (?, ?, ?, ?)
        ");

        $simpan->execute([
            $user_id,
            $kontestan_id,
            $kategori,
            $periode_id
        ]);
    }

    $pdo->commit();

    $_SESSION["pesan_voting"] = "Suara berhasil disimpan!";
    $_SESSION["jenis_pesan"] = "success";

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Voting database error: " . $e->getMessage());
    $_SESSION["pesan_voting"] =
        "Suara gagal disimpan. Periksa kembali pilihan atau coba beberapa saat lagi.";
    $_SESSION["jenis_pesan"] = "danger";

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION["pesan_voting"] = $e->getMessage();
    $_SESSION["jenis_pesan"] = "warning";

}

// Kembali ke halaman voting
header("Location: ../pages/voting.php");
exit;
