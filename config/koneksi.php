
<?php

$host = "localhost";
$db   = "db_voting_kakang_senduk";
$user = "root";
$pass = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    http_response_code(500);
    error_log("Database connection error: " . $e->getMessage());
    die("Koneksi database gagal. Pastikan MySQL aktif dan database db_voting_kakang_senduk sudah dibuat.");

}

?>
