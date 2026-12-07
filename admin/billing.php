
<?php
require_once 'auth.php';
wajib_role($conn, ['admin']);
require_once __DIR__ . '/../koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM metering ORDER BY id DESC LIMIT 1");

if (!$query) {
    die("Gagal mengambil data metering: " . mysqli_error($conn));
}

$metering = mysqli_fetch_assoc($query);

$tarif_pesanan = 100;
$tarif_item = 50;
$tarif_api = 10;

$order_cost = 0;
$item_cost = 0;
$api_cost = 0;
$total_cost = 0;
$pesan = "";

if ($metering) {
    $order_cost = (int)$metering['total_orders'] * $tarif_pesanan;
    $item_cost = (int)$metering['total_items'] * $tarif_item;
    $api_cost = (int)$metering['api_requests'] * $tarif_api;
    $total_cost = $order_cost + $item_cost + $api_cost;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $metering) {
    $metering_id = (int)$metering['id'];

    $simpan = mysqli_query(
        $conn,
        "INSERT INTO billing (metering_id, order_cost, item_cost, api_cost, total_cost)
         VALUES ('$metering_id', '$order_cost', '$item_cost', '$api_cost', '$total_cost')"
    );

    if ($simpan) {
        $pesan = "Data billing berhasil disimpan.";
    } else {
        $pesan = "Gagal menyimpan billing: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Billing | Kedai Kita</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background:
        linear-gradient(rgba(25, 19, 15, .82), rgba(25, 19, 15, .88)),
        url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1800')
        center/cover fixed;
    color: #fff;
}

main {
    max-width: 950px;
    margin: 50px auto 25px;
    padding: 32px;
    background: rgba(255, 255, 255, .10);
    border: 1px solid rgba(255, 255, 255, .20);
    border-radius: 16px;
    box-shadow: 0 10px 35px rgba(0, 0, 0, .25);
    backdrop-filter: blur(15px);
}

.header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 8px;
}

.header-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(201, 164, 107, .15);
    border: 1px solid rgba(201, 164, 107, .4);
    border-radius: 12px;
    color: #d9ad65;
    flex-shrink: 0;
}

.header-icon svg {
    width: 25px;
    height: 25px;
}

h1 {
    margin: 0;
    font-size: 26px;
    font-weight: 600;
}

.subtitle {
    color: rgba(255, 255, 255, .68);
    margin: 8px 0 28px;
    font-size: 13px;
}

.table-container {
    width: 100%;
    overflow-x: auto;
    border: 1px solid rgba(255, 255, 255, .16);
    border-radius: 10px;
}

table {
    width: 100%;
    min-width: 550px;
    border-collapse: collapse;
}

th, td {
    padding: 15px;
    border-bottom: 1px solid rgba(255, 255, 255, .12);
    text-align: left;
    font-size: 13px;
}

th {
    background: rgba(201, 164, 107, .18);
    color: #e6c58e;
    font-weight: 600;
}

td {
    color: rgba(255, 255, 255, .88);
}

tbody tr {
    transition: .2s;
}

tbody tr:hover {
    background: rgba(255, 255, 255, .07);
}

tbody tr:last-child td {
    border-bottom: none;
}

.total {
    margin-top: 24px;
    padding: 22px 24px;
    background: rgba(201, 164, 107, .12);
    border: 1px solid rgba(201, 164, 107, .35);
    border-left: 4px solid #c9a46b;
    border-radius: 10px;
}

.total p {
    margin: 0 0 8px;
    color: rgba(255, 255, 255, .70);
    font-size: 13px;
}

.total strong {
    font-size: 30px;
    color: #e6c58e;
    font-weight: 600;
}

.save-button {
    margin-top: 22px;
    padding: 12px 22px;
    background: #c9a46b;
    color: #211914;
    border: 1px solid #c9a46b;
    border-radius: 8px;
    cursor: pointer;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    transition: .3s;
}

.save-button:hover {
    background: #e0bd83;
    transform: translateY(-2px);
}

.message {
    margin-top: 18px;
    padding: 13px 16px;
    background: rgba(201, 164, 107, .14);
    border: 1px solid rgba(201, 164, 107, .35);
    color: #f0d7a9;
    border-radius: 8px;
    font-size: 13px;
}

.empty {
    padding: 20px;
    background: rgba(255, 255, 255, .08);
    border: 1px solid rgba(255, 255, 255, .16);
    border-radius: 10px;
    color: rgba(255, 255, 255, .85);
    font-size: 13px;
    line-height: 1.8;
}

.empty a {
    color: #e6c58e;
    font-weight: 600;
    text-decoration: none;
}

.empty a:hover {
    text-decoration: underline;
}

.back-container {
    max-width: 950px;
    margin: 0 auto;
    padding: 0 32px 30px;
    display: flex;
    justify-content: flex-end;
}

.back-button {
    display: inline-block;
    padding: 11px 19px;
    color: rgba(255, 255, 255, .9);
    background: rgba(255, 255, 255, .09);
    border: 1px solid rgba(201, 164, 107, .55);
    border-radius: 8px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    transition: .3s;
    backdrop-filter: blur(10px);
}

.back-button:hover {
    background: #c9a46b;
    color: #211914;
}

@media(max-width: 600px) {
    main {
        margin: 20px 12px;
        padding: 20px;
    }

    h1 {
        font-size: 22px;
    }

    .total strong {
        font-size: 25px;
    }

    .back-container {
        padding: 0 12px 25px;
    }
}
</style>
</head>

<body>

<main>

    <div class="header">
        <div class="header-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="3" width="16" height="18" rx="2"/>
                <path d="M8 7h8M8 11h2m4 0h2M8 15h2m4 0h2M8 18h8"/>
            </svg>
        </div>
        <h1>Billing</h1>
    </div>

    <p class="subtitle">
        Perhitungan biaya berdasarkan data penggunaan sistem.
    </p>

    <?php if ($metering): ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Komponen</th>
                    <th>Jumlah</th>
                    <th>Tarif</th>
                    <th>Biaya</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Pesanan</td>
                    <td><?= number_format($metering['total_orders'], 0, ',', '.'); ?></td>
                    <td>Rp100</td>
                    <td>Rp<?= number_format($order_cost, 0, ',', '.'); ?></td>
                </tr>

                <tr>
                    <td>Item</td>
                    <td><?= number_format($metering['total_items'], 0, ',', '.'); ?></td>
                    <td>Rp50</td>
                    <td>Rp<?= number_format($item_cost, 0, ',', '.'); ?></td>
                </tr>

                <tr>
                    <td>API Requests</td>
                    <td><?= number_format($metering['api_requests'], 0, ',', '.'); ?></td>
                    <td>Rp10</td>
                    <td>Rp<?= number_format($api_cost, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="total">
        <p>Total Biaya Penggunaan</p>
        <strong>Rp<?= number_format($total_cost, 0, ',', '.'); ?></strong>
    </div>

    <form method="POST">
        <button type="submit" class="save-button">Simpan Billing</button>
    </form>

    <?php else: ?>

        <div class="empty">
            Belum ada data metering. Silakan lakukan pencatatan metering terlebih dahulu.
            <br><br>
            <a href="metering.php">Buka Metering</a>
        </div>

    <?php endif; ?>

    <?php if ($pesan): ?>
        <div class="message">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

</main>

<div class="back-container">
    <a href="dashboard.php" class="back-button">
        ← Kembali ke Halaman Utama
    </a>
</div>

</body>
</html>
