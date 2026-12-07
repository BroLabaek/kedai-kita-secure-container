
<?php
session_start();

// Memastikan CS sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: admin/login.php");
    exit;
}

include 'koneksi.php';

// Memastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin/admin.php");
    exit;
}

// Mengambil data dari form
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$status = $_POST['status'] ?? '';
$payment_status = $_POST['payment_status'] ?? '';

// Daftar status yang diperbolehkan
$daftar_status = [
    'Menunggu',
    'Dikonfirmasi',
    'Diproses',
    'Selesai',
    'Dibatalkan'
];

// Validasi data
if (
    $id <= 0 ||
    !in_array($status, $daftar_status, true) ||
    !in_array($payment_status, ['Belum Dibayar', 'Dibayar'], true)
) {
    echo "Data pesanan tidak valid.";
    exit;
}

// Memperbarui pesanan
$stmt = mysqli_prepare(
    $conn,
    "UPDATE orders SET status = ?, payment_status = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "ssi", $status, $payment_status, $id);
mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

// Kembali ke halaman Admin Pesanan
header("Location: admin/admin.php");
exit;
?>
