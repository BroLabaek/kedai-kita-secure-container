
<?php
require_once 'auth.php';
require_once __DIR__ . '/../koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

if (!$query) {
    die("Gagal mengambil data pesanan: " . mysqli_error($conn));
}

$total_pesanan = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan Pelanggan | Kedai Kita</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background:
        linear-gradient(rgba(25, 19, 15, .68), rgba(25, 19, 15, .78)),
        url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1800')
        center/cover fixed;
    color: #fff;
}

main {
    max-width: 1250px;
    margin: 45px auto 25px;
    padding: 30px;
    background: rgba(255, 255, 255, .10);
    border: 1px solid rgba(255, 255, 255, .20);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    color: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 35px rgba(0,0,0,.20);
    overflow-x: auto;
}

h1 {
    margin: 0 0 8px;
    font-size: 27px;
    font-weight: 600;
}

.subtitle {
    color: #e0d5ca;
    margin-bottom: 25px;
    font-size: 14px;
}

.info {
    background: rgba(255, 255, 255, .10);
    border: 1px solid rgba(201, 164, 107, .55);
    border-left: 4px solid #c9a46b;
    padding: 17px 20px;
    border-radius: 9px;
    margin-bottom: 25px;
    color: #eee4d8;
}

.info strong {
    display: block;
    font-size: 27px;
    margin-top: 7px;
    color: #e5c28e;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
    background: rgba(255, 255, 255, .04);
    border-radius: 9px;
    overflow: hidden;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid rgba(255,255,255,.13);
    text-align: left;
    font-size: 13px;
}

th {
    background: rgba(201, 164, 107, .20);
    color: #f0d5ad;
    font-weight: 600;
}

td {
    color: #f5eee7;
}

tbody tr {
    transition: .2s;
}

tbody tr:hover {
    background: rgba(255,255,255,.09);
}

select {
    padding: 8px 9px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 6px;
    background: rgba(35, 27, 21, .85);
    color: #fff;
    outline: none;
    max-width: 150px;
}

select option {
    background: #30251e;
    color: #fff;
}

.save-button {
    padding: 9px 14px;
    background: rgba(201, 164, 107, .90);
    color: #211914;
    border: 1px solid #c9a46b;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: .3s;
}

.save-button:hover {
    background: #e2c18e;
    transform: translateY(-1px);
}

.empty-row {
    text-align: center;
    padding: 25px;
    color: #e0d5ca;
}

.back-container {
    max-width: 1250px;
    margin: 0 auto;
    padding: 0 22px 30px;
    display: flex;
    justify-content: flex-end;
}

.back-button {
    display: inline-block;
    padding: 12px 20px;
    color: #fff;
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

@media(max-width: 600px) {
    main {
        margin: 20px 12px;
        padding: 20px;
    }

    .back-container {
        padding: 0 12px 25px;
    }
}
</style>
</head>

<body>

<main>
    <h1>Pesanan Pelanggan</h1>
    <p class="subtitle">Pengelolaan pesanan dan pembayaran pelanggan Kedai Kita.</p>

    <div class="info">
        Total Pesanan
        <strong><?= $total_pesanan; ?></strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>Jenis Pesanan</th>
                <th>Total</th>
                <th>Status Pesanan</th>
                <th>Status Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php if ($total_pesanan > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td>
                    <form method="POST" action="../update_status.php"
                          id="update-order-<?= $row['id']; ?>"></form>
                    <?= htmlspecialchars($row['id']); ?>
                </td>

                <td><?= htmlspecialchars($row['customer_name']); ?></td>
                <td><?= htmlspecialchars($row['order_type']); ?></td>
                <td>Rp<?= number_format($row['total'], 0, ',', '.'); ?></td>

                <td>
                    <select name="status" form="update-order-<?= $row['id']; ?>">
                        <?php
                        $statuses = ['Menunggu', 'Dikonfirmasi', 'Diproses', 'Selesai', 'Dibatalkan'];
                        foreach ($statuses as $status):
                        ?>
                        <option value="<?= $status; ?>"
                            <?= $row['status'] == $status ? 'selected' : ''; ?>>
                            <?= $status; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </td>

                <td>
                    <select name="payment_status" form="update-order-<?= $row['id']; ?>">
                        <option value="Belum Dibayar"
                            <?= $row['payment_status'] == 'Belum Dibayar' ? 'selected' : ''; ?>>
                            Belum Dibayar
                        </option>

                        <option value="Dibayar"
                            <?= $row['payment_status'] == 'Dibayar' ? 'selected' : ''; ?>>
                            Dibayar
                        </option>
                    </select>
                </td>

                <td>
                    <input type="hidden" name="id"
                           value="<?= $row['id']; ?>"
                           form="update-order-<?= $row['id']; ?>">

                    <button type="submit" class="save-button"
                            form="update-order-<?= $row['id']; ?>">
                        Simpan
                    </button>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="empty-row">Belum ada pesanan.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>

<div class="back-container">
    <a href="dashboard.php" class="back-button">
        ← Kembali ke Halaman Utama
    </a>
</div>

</body>
</html>
