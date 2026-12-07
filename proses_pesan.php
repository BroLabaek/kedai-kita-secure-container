<?php

// Mengambil data dari formulir pelanggan
$customer_name = trim($_POST['customer_name'] ?? '');
$order_type = $_POST['order_type'] ?? '';
$menu_ids = $_POST['menu_id'] ?? [];
$quantities = $_POST['quantity'] ?? [];

// Memeriksa kelengkapan data
if (
    $customer_name === '' ||
    !in_array($order_type, ['Dine In', 'Take Away']) ||
    !is_array($menu_ids) ||
    !is_array($quantities) ||
    empty($menu_ids)
) {
    die("Data pesanan tidak lengkap atau tidak valid.");
}

// Menyiapkan daftar menu untuk dikirim ke API
$items = [];

foreach ($menu_ids as $menu_id) {

    $menu_id = (int) $menu_id;
    $quantity = (int) ($quantities[$menu_id] ?? 0);

    if ($menu_id > 0 && $quantity > 0) {
        $items[] = [
            'menu_id' => $menu_id,
            'quantity' => $quantity
        ];
    }
}

// Memeriksa apakah ada menu yang dipilih
if (empty($items)) {
    die("Silakan pilih minimal satu menu.");
}

// Menyiapkan data JSON
$data = [
    'customer_name' => $customer_name,
    'order_type' => $order_type,
    'items' => $items
];

$json_data = json_encode($data);

if ($json_data === false) {
    die("Gagal menyiapkan data pesanan.");
}

// Mengirim pesanan ke Orders API
$url = 'http://localhost/api/orders.php';

$options = [
    'http' => [
        'header' => "Content-Type: application/json\r\n",
        'method' => 'POST',
        'content' => $json_data,
        'ignore_errors' => true,
        'timeout' => 10
    ]
];

$context = stream_context_create($options);
$result = @file_get_contents($url, false, $context);

// Memeriksa koneksi API
if ($result === false) {
    die("Tidak dapat terhubung ke API pesanan. Silakan coba kembali.");
}

// Membaca respons JSON dari API
$response = json_decode($result, true);

// Memeriksa hasil respons API
if (
    !is_array($response) ||
    ($response['status'] ?? '') !== 'success'
) {
    $message = $response['message'] ?? 'Pesanan gagal diproses.';
    die(htmlspecialchars($message));
}

// Mengambil data hasil pesanan
$order = $response['data'];

$order_id = $order['order_id'];
$customer_name = $order['customer_name'];
$order_type = $order['order_type'];
$total = $order['total'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil | Kedai Kita</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #17110e;
            color: #f5eee5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: #251b16;
            border: 1px solid #49372b;
            border-radius: 20px;
            padding: 45px 35px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        }

        .check-icon {
            width: 75px;
            height: 75px;
            background: #d6a45d;
            color: #211710;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 38px;
            font-weight: bold;
            margin: 0 auto 25px;
        }

        .subtitle {
            color: #d6a45d;
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .description {
            color: #b9a99c;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .order-info {
            background: #32241c;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 13px;
            font-size: 14px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-label {
            color: #b9a99c;
        }

        .info-value {
            font-weight: 600;
            text-align: right;
        }

        .total {
            border-top: 1px solid #594536;
            padding-top: 15px;
            margin-top: 15px;
        }

        .total .info-value {
            color: #e4b66f;
            font-size: 19px;
        }

        .status {
            display: inline-block;
            background: rgba(214,164,93,0.13);
            color: #e4b66f;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: #d6a45d;
            color: #211710;
            text-decoration: none;
            font-weight: 700;
            border-radius: 9px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #edbd78;
            transform: translateY(-2px);
        }

        .footer {
            color: #8f7d70;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 35px 22px;
            }

            h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="check-icon">✓</div>

        <div class="subtitle">Kedai Kita</div>

        <h1>Pesanan Berhasil!</h1>

        <p class="description">
            Terima kasih telah memesan di Kedai Kita.
            Pesanan kamu berhasil dibuat dan sedang menunggu konfirmasi admin.
        </p>

        <div class="status">● Menunggu Konfirmasi</div>

        <div class="order-info">

            <div class="info-row">
                <span class="info-label">Nomor Pesanan</span>
                <span class="info-value">
                    #<?= htmlspecialchars((string) $order_id) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Nama Pelanggan</span>
                <span class="info-value">
                    <?= htmlspecialchars($customer_name) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Jenis Pesanan</span>
                <span class="info-value">
                    <?= htmlspecialchars($order_type) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Pembayaran</span>
                <span class="info-value">Belum Dibayar</span>
            </div>

            <div class="info-row total">
                <span class="info-label">Total Pembayaran</span>
                <span class="info-value">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </span>
            </div>

        </div>

        <a href="index.php" class="btn">Kembali ke Beranda</a>

        <div class="footer">
            Terima kasih sudah memilih Kedai Kita.
        </div>

    </div>

</body>
</html>