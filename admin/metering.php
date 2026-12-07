
<?php
require_once 'auth.php';
wajib_role($conn, ['admin']);
require_once __DIR__ . '/../koneksi.php';

$query_orders = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$query_items = mysqli_query($conn, "SELECT SUM(quantity) AS total FROM orders_detail");
$query_api = mysqli_query($conn, "SELECT SUM(total_requests) AS total FROM api_usage");

if (!$query_orders || !$query_items || !$query_api) {
    die("Gagal mengambil data metering: " . mysqli_error($conn));
}

$data_orders = mysqli_fetch_assoc($query_orders);
$data_items = mysqli_fetch_assoc($query_items);
$data_api = mysqli_fetch_assoc($query_api);

$total_orders = $data_orders['total'] ?? 0;
$total_items = $data_items['total'] ?? 0;
$total_api = $data_api['total'] ?? 0;

$total_items = $total_items ?: 0;
$total_api = $total_api ?: 0;

$simpan = mysqli_query(
    $conn,
    "INSERT INTO metering (total_orders, total_items, api_requests)
     VALUES ('$total_orders', '$total_items', '$total_api')"
);

if (!$simpan) {
    die("Gagal menyimpan metering: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Metering | Kedai Kita</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background:
        linear-gradient(rgba(25, 17, 13, .65), rgba(25, 17, 13, .76)),
        url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1800')
        center/cover fixed no-repeat;
    color: white;
}

main {
    max-width: 1100px;
    margin: 55px auto 25px;
    padding: 32px;
}

h1 {
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 8px;
}

.subtitle {
    color: #ded2c4;
    margin-bottom: 30px;
    font-size: 14px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.card {
    background: rgba(255,255,255,.10);
    color: white;
    padding: 28px 23px;
    border-radius: 13px;
    border: 1px solid rgba(255,255,255,.22);
    border-bottom: 3px solid #c9a46b;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    box-shadow: 0 8px 25px rgba(0,0,0,.15);
    transition: .3s;
}

.card:hover {
    background: rgba(255,255,255,.16);
    transform: translateY(-4px);
}

.card-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(217,173,101,.16);
    border: 1px solid rgba(217,173,101,.35);
    color: #e7c18a;
    margin-bottom: 20px;
}

.card-icon svg {
    width: 23px;
    height: 23px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.card p {
    color: #e0d5ca;
    margin: 0 0 12px;
    font-size: 13px;
}

.card strong {
    font-size: 32px;
    font-weight: 600;
    color: #f0d3a5;
}

.description {
    margin-top: 25px;
    padding: 20px 22px;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.20);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 10px;
    color: #eee4d8;
    line-height: 1.8;
    font-size: 13px;
}

.back-container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 32px 30px;
    display: flex;
    justify-content: flex-end;
}

.back-button {
    display: inline-block;
    padding: 12px 20px;
    color: white;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(201,164,107,.75);
    backdrop-filter: blur(10px);
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .3s;
}

.back-button:hover {
    background: #c9a46b;
    color: #211914;
}

@media(max-width: 700px) {
    main {
        padding: 25px 18px;
        margin-top: 25px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .back-container {
        padding: 0 18px 25px;
    }
}
</style>
</head>

<body>

<main>
    <h1>Metering</h1>
    <p class="subtitle">Ringkasan penggunaan layanan dan aktivitas sistem Kedai Kita.</p>

    <div class="cards">

        <!-- Total Pesanan -->
        <div class="card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M8 4H6a2 2 0 0 0-2 2v14h16V6a2 2 0 0 0-2-2h-2"></path>
                    <rect x="8" y="2" width="8" height="4" rx="1"></rect>
                    <path d="M8 11h8M8 15h8"></path>
                </svg>
            </div>
            <p>Total Pesanan</p>
            <strong><?= number_format($total_orders, 0, ',', '.'); ?></strong>
        </div>

        <!-- Total Item -->
        <div class="card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                    <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                    <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                </svg>
            </div>
            <p>Total Item Terjual</p>
            <strong><?= number_format($total_items, 0, ',', '.'); ?></strong>
        </div>

        <!-- API Requests -->
        <div class="card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M8 8 4 12l4 4"></path>
                    <path d="m16 8 4 4-4 4"></path>
                    <path d="m14 5-4 14"></path>
                </svg>
            </div>
            <p>Total API Requests</p>
            <strong><?= number_format($total_api, 0, ',', '.'); ?></strong>
        </div>

    </div>

    <div class="description">
        Data metering menampilkan jumlah pesanan, total item, dan jumlah permintaan API
        yang tercatat pada sistem. Data ini digunakan sebagai dasar perhitungan billing.
    </div>
</main>

<div class="back-container">
    <a href="dashboard.php" class="back-button">
        ← Kembali ke Halaman Utama
    </a>
</div>

</body>
</html>
