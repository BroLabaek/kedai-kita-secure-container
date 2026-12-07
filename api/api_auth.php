<?php
session_start();

// Menolak request API dan mencatatnya ke security_log
function api_tolak($conn, $kode, $pesan, $event) {
    $username = $_SESSION['admin'] ?? 'anonim';
    $ip = $_SERVER['REMOTE_ADDR'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO security_log (username, event, ip_address) VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sss", $username, $event, $ip);
    mysqli_stmt_execute($stmt);

    http_response_code($kode);
    echo json_encode([
        "status" => "error",
        "message" => $pesan
    ]);
    exit;
}

// 401 jika belum login, 403 jika role tidak diizinkan
function api_wajib_role($conn, $roles_diizinkan) {
    $aksi = $_SERVER['REQUEST_METHOD'] . ' ' . $_SERVER['REQUEST_URI'];

    if (!isset($_SESSION['admin'])) {
        api_tolak($conn, 401, "Belum login", "API_TANPA_LOGIN: " . $aksi);
    }

    if (!in_array($_SESSION['role'] ?? '', $roles_diizinkan)) {
        api_tolak($conn, 403, "Role tidak diizinkan", "API_DITOLAK: " . $aksi);
    }
}