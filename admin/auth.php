<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Memeriksa apakah user sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Fungsi pembatas akses berdasarkan role (RBAC)
function wajib_role($conn, $roles_diizinkan) {
    $role = $_SESSION['role'] ?? '';

    if (!in_array($role, $roles_diizinkan)) {
        // Mencatat akses yang ditolak ke security_log
        $username = $_SESSION['admin'];
        $event = 'AKSES_DITOLAK: ' . $_SERVER['REQUEST_URI'];
        $ip = $_SERVER['REMOTE_ADDR'];

        $stmt = mysqli_prepare($conn,
            "INSERT INTO security_log (username, event, ip_address) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sss", $username, $event, $ip);
        mysqli_stmt_execute($stmt);

        http_response_code(403);
        echo "<h2>ACCESS DENIED</h2>";
        echo "<p>Role Anda tidak memiliki izin untuk halaman ini.</p>";
        echo "<a href='dashboard.php'>Kembali ke dashboard</a>";
        exit;
    }
}
?>