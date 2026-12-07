<?php
session_start();
require '../koneksi.php';

// Memastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'];

// Fungsi mencatat kejadian keamanan ke tabel security_log
function catat($conn, $username, $event, $ip) {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO security_log (username, event, ip_address) VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sss", $username, $event, $ip);
    mysqli_stmt_execute($stmt);
}

// Mengambil akun dari database
$stmt = mysqli_prepare($conn,
    "SELECT username, password_hash, role FROM users WHERE username = ?"
);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Memeriksa password dengan hash
if ($user && password_verify($password, $user['password_hash'])) {

    // Membuat ID session baru (mencegah session fixation)
    session_regenerate_id(true);

    $_SESSION['admin'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    catat($conn, $user['username'], 'LOGIN_BERHASIL', $ip);

    header("Location: dashboard.php");
    exit;

} else {

    catat($conn, $username, 'LOGIN_GAGAL', $ip);

    echo "<script>
        alert('Username atau password salah!');
        window.location='login.php';
    </script>";
    exit;
}
?>