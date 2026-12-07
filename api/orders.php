
<?php
require_once '../koneksi.php';
require_once 'api_auth.php';

header("Content-Type: application/json; charset=UTF-8");

// Fungsi untuk mengirim respons JSON
function response($status, $message, $data = null, $code = 200) {
    http_response_code($code);

    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);

    exit;
}

// Mencatat setiap permintaan API
$log = mysqli_query($conn, "
    INSERT INTO api_usage (total_requests)
    VALUES (1)
");

if (!$log) {
    response("error", "Gagal mencatat penggunaan API", null, 500);
}

$method = strtoupper($_SERVER['REQUEST_METHOD']);

// Pembatasan akses API pesanan (POST dibiarkan terbuka untuk pelanggan)
if ($method === 'GET' || $method === 'PUT') {
    api_wajib_role($conn, ['admin', 'kasir']);
} elseif ($method === 'DELETE') {
    api_wajib_role($conn, ['admin']);
}

$input = json_decode(file_get_contents("php://input"), true);

// Memeriksa JSON untuk metode yang membutuhkan data
if (in_array($method, ['POST', 'PUT', 'DELETE']) && !is_array($input)) {
    response("error", "Format JSON tidak valid", null, 400);
}

// =========================
// GET: Melihat pesanan
// =========================
if ($method === 'GET') {

    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];

        $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($result);

        if (!$order) {
            response("error", "Pesanan tidak ditemukan", null, 404);
        }

        $stmt_detail = mysqli_prepare($conn, "
            SELECT od.menu_id, m.name, od.quantity, od.subtotal
            FROM orders_detail od
            JOIN menus m ON od.menu_id = m.id
            WHERE od.order_id = ?
        ");

        mysqli_stmt_bind_param($stmt_detail, "i", $id);
        mysqli_stmt_execute($stmt_detail);

        $details = mysqli_stmt_get_result($stmt_detail);
        $order['items'] = mysqli_fetch_all($details, MYSQLI_ASSOC);

        response("success", "Data pesanan berhasil ditemukan", $order);
    }

    $result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

    if (!$result) {
        response("error", "Gagal mengambil data pesanan", null, 500);
    }

    $orders = [];

    while ($order = mysqli_fetch_assoc($result)) {
        $id = (int) $order['id'];

        $stmt = mysqli_prepare($conn, "
            SELECT od.menu_id, m.name, od.quantity, od.subtotal
            FROM orders_detail od
            JOIN menus m ON od.menu_id = m.id
            WHERE od.order_id = ?
        ");

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $details = mysqli_stmt_get_result($stmt);
        $order['items'] = mysqli_fetch_all($details, MYSQLI_ASSOC);

        $orders[] = $order;
    }

    response("success", "Data pesanan berhasil diambil", $orders);
}

// =========================
// POST: Membuat pesanan
// =========================
elseif ($method === 'POST') {

    $customer_name = trim($input['customer_name'] ?? '');
    $order_type = $input['order_type'] ?? '';
    $items = $input['items'] ?? [];

    if ($customer_name === '' || strlen($customer_name) > 100) {
        response("error", "Nama pelanggan wajib diisi (maksimal 100 karakter)", null, 400);
    }

    if (!in_array($order_type, ['Dine In', 'Take Away'])) {
        response("error", "Jenis pesanan tidak valid", null, 400);
    }

    if (!is_array($items) || count($items) === 0) {
        response("error", "Daftar menu pesanan tidak boleh kosong", null, 400);
    }

    $total = 0;
    $order_items = [];

    // Mengambil harga menu langsung dari database
    foreach ($items as $item) {
        $menu_id = (int) ($item['menu_id'] ?? 0);
        $quantity = (int) ($item['quantity'] ?? 0);

        if ($menu_id <= 0 || $quantity <= 0) {
            response("error", "ID menu atau jumlah pesanan tidak valid", null, 400);
        }

        $stmt = mysqli_prepare($conn, "SELECT name, price FROM menus WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $menu_id);
        mysqli_stmt_execute($stmt);

        $menu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$menu) {
            response("error", "Menu dengan ID $menu_id tidak ditemukan", null, 404);
        }

        $subtotal = (int) $menu['price'] * $quantity;
        $total += $subtotal;

        $order_items[] = [
            "menu_id" => $menu_id,
            "name" => $menu['name'],
            "quantity" => $quantity,
            "subtotal" => $subtotal
        ];
    }

    mysqli_begin_transaction($conn);

    try {
        $stmt = mysqli_prepare($conn, "
            INSERT INTO orders
            (customer_name, order_type, status, payment_status, total)
            VALUES (?, ?, 'Menunggu', 'Belum Dibayar', ?)
        ");

        mysqli_stmt_bind_param($stmt, "ssi", $customer_name, $order_type, $total);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal menyimpan pesanan");
        }

        $order_id = mysqli_insert_id($conn);

        $stmt_detail = mysqli_prepare($conn, "
            INSERT INTO orders_detail
            (order_id, menu_id, quantity, subtotal)
            VALUES (?, ?, ?, ?)
        ");

        foreach ($order_items as $item) {
            mysqli_stmt_bind_param(
                $stmt_detail,
                "iiii",
                $order_id,
                $item['menu_id'],
                $item['quantity'],
                $item['subtotal']
            );

            if (!mysqli_stmt_execute($stmt_detail)) {
                throw new Exception("Gagal menyimpan detail pesanan");
            }
        }

        mysqli_commit($conn);

        response("success", "Pesanan berhasil dibuat", [
            "order_id" => $order_id,
            "customer_name" => $customer_name,
            "order_type" => $order_type,
            "status" => "Menunggu",
            "payment_status" => "Belum Dibayar",
            "total" => $total,
            "items" => $order_items
        ], 201);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        response("error", $e->getMessage(), null, 500);
    }
}

// =========================
// PUT: Memperbarui pesanan
// =========================
elseif ($method === 'PUT') {

    $id = (int) ($input['id'] ?? 0);
    $status = $input['status'] ?? null;
    $payment_status = $input['payment_status'] ?? null;

    $allowed_status = [
        'Menunggu',
        'Dikonfirmasi',
        'Diproses',
        'Selesai',
        'Dibatalkan'
    ];

    $allowed_payment = [
        'Belum Dibayar',
        'Dibayar'
    ];

    if ($id <= 0 || ($status === null && $payment_status === null)) {
        response("error", "ID dan data yang akan diperbarui wajib diisi", null, 400);
    }

    if ($status !== null && !in_array($status, $allowed_status)) {
        response("error", "Status pesanan tidak valid", null, 400);
    }

    if ($payment_status !== null && !in_array($payment_status, $allowed_payment)) {
        response("error", "Status pembayaran tidak valid", null, 400);
    }

    $stmt = mysqli_prepare($conn, "SELECT id FROM orders WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        response("error", "Pesanan tidak ditemukan", null, 404);
    }

    if ($status !== null && $payment_status !== null) {
        $stmt = mysqli_prepare($conn, "
            UPDATE orders SET status = ?, payment_status = ? WHERE id = ?
        ");
        mysqli_stmt_bind_param($stmt, "ssi", $status, $payment_status, $id);

    } elseif ($status !== null) {
        $stmt = mysqli_prepare($conn, "
            UPDATE orders SET status = ? WHERE id = ?
        ");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);

    } else {
        $stmt = mysqli_prepare($conn, "
            UPDATE orders SET payment_status = ? WHERE id = ?
        ");
        mysqli_stmt_bind_param($stmt, "si", $payment_status, $id);
    }

    if (mysqli_stmt_execute($stmt)) {
        response("success", "Pesanan berhasil diperbarui", [
            "id" => $id,
            "status" => $status,
            "payment_status" => $payment_status
        ]);
    }

    response("error", "Gagal memperbarui pesanan", null, 500);
}

// =========================
// DELETE: Menghapus pesanan
// =========================
elseif ($method === 'DELETE') {

    $id = (int) ($input['id'] ?? 0);

    if ($id <= 0) {
        response("error", "ID pesanan wajib diisi", null, 400);
    }

    $stmt = mysqli_prepare($conn, "SELECT id FROM orders WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        response("error", "Pesanan tidak ditemukan", null, 404);
    }

    mysqli_begin_transaction($conn);

    try {
        $stmt_detail = mysqli_prepare($conn, "
            DELETE FROM orders_detail WHERE order_id = ?
        ");
        mysqli_stmt_bind_param($stmt_detail, "i", $id);

        if (!mysqli_stmt_execute($stmt_detail)) {
            throw new Exception("Gagal menghapus detail pesanan");
        }

        $stmt_order = mysqli_prepare($conn, "
            DELETE FROM orders WHERE id = ?
        ");
        mysqli_stmt_bind_param($stmt_order, "i", $id);

        if (!mysqli_stmt_execute($stmt_order)) {
            throw new Exception("Gagal menghapus pesanan");
        }

        mysqli_commit($conn);

        response("success", "Pesanan berhasil dihapus", [
            "id" => $id
        ]);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        response("error", $e->getMessage(), null, 500);
    }
}

// =========================
// Metode tidak didukung
// =========================
else {
    response("error", "Metode HTTP tidak didukung", null, 405);
}