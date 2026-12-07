<?php
// Kredensial database dibaca dari environment variable, bukan ditulis di kode
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$database = getenv('DB_NAME');

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    // Detail error hanya masuk ke log server, tidak ditampilkan ke pengguna
    error_log("Koneksi database gagal: " . mysqli_connect_error());
    die("Layanan sedang tidak tersedia.");
}
?>