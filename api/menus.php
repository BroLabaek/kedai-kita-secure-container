
<?php
include '../koneksi.php';
require_once 'api_auth.php';

header("Content-Type: application/json; charset=UTF-8");

// Mengambil HTTP method
$method = strtoupper($_SERVER['REQUEST_METHOD']);

// Hanya admin yang boleh menambah, mengubah, dan menghapus menu
if ($method !== 'GET') {
    api_wajib_role($conn, ['admin']);
}

header("Content-Type: application/json; charset=UTF-8");

// Mengambil HTTP method
$method = strtoupper($_SERVER['REQUEST_METHOD']);

// Mencatat request API
mysqli_query($conn, "
    INSERT INTO api_usage (total_requests)
    VALUES (1)
");

// Mengambil data JSON
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Jika JSON tidak valid
if (in_array($method, ['POST', 'PUT', 'DELETE']) && !is_array($data)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Format JSON tidak valid"
    ]);
    exit;
}

// GET: Menampilkan semua menu
if ($method === 'GET') {

    $query = mysqli_query($conn, "SELECT * FROM menus ORDER BY id ASC");

    if (!$query) {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Gagal mengambil data menu"
        ]);
        exit;
    }

    $menus = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $menus[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "method" => "GET",
        "data" => $menus
    ]);

// POST: Menambahkan menu
} elseif ($method === 'POST') {

    $name = trim($data['name'] ?? '');
    $type = trim($data['type'] ?? '');
    $price = (int) ($data['price'] ?? 0);

    if ($name === '' || $type === '' || $price <= 0) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Data menu tidak valid"
        ]);
        exit;
    }

    $stmt = mysqli_prepare($conn,
        "INSERT INTO menus (name, type, price) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "ssi", $name, $type, $price);

    if (mysqli_stmt_execute($stmt)) {
        http_response_code(201);
        echo json_encode([
            "status" => "success",
            "method" => "POST",
            "message" => "Menu berhasil ditambahkan",
            "id" => mysqli_insert_id($conn)
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menambahkan menu"
        ]);
    }

// PUT: Memperbarui menu
} elseif ($method === 'PUT') {

    $id = (int) ($data['id'] ?? 0);
    $name = trim($data['name'] ?? '');
    $type = trim($data['type'] ?? '');
    $price = (int) ($data['price'] ?? 0);

    if ($id <= 0 || $name === '' || $type === '' || $price <= 0) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Data update tidak valid"
        ]);
        exit;
    }

    $check = mysqli_prepare($conn,
        "SELECT id FROM menus WHERE id = ?"
    );

    mysqli_stmt_bind_param($check, "i", $id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($result) === 0) {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Menu tidak ditemukan"
        ]);
        exit;
    }

    $stmt = mysqli_prepare($conn,
        "UPDATE menus SET name = ?, type = ?, price = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "ssii", $name, $type, $price, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            "status" => "success",
            "method" => "PUT",
            "message" => "Menu berhasil diperbarui",
            "data" => [
                "id" => $id,
                "name" => $name,
                "type" => $type,
                "price" => $price
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Gagal memperbarui menu"
        ]);
    }

// DELETE: Menghapus menu
} elseif ($method === 'DELETE') {

    $id = (int) ($data['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "method" => "DELETE",
            "message" => "ID menu tidak valid"
        ]);
        exit;
    }

    $stmt = mysqli_prepare($conn,
        "DELETE FROM menus WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo json_encode([
                "status" => "success",
                "method" => "DELETE",
                "message" => "Menu berhasil dihapus",
                "id" => $id
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "method" => "DELETE",
                "message" => "Menu tidak ditemukan"
            ]);
        }

    } else {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus menu"
        ]);
    }

// Method tidak didukung
} else {

    http_response_code(405);

    echo json_encode([
        "status" => "error",
        "method" => $method,
        "message" => "HTTP method tidak diizinkan"
    ]);
}
