<?php
// Mengambil daftar menu melalui Menu API
$url = 'http://localhost/api/menus.php';

$options = [
    'http' => [
        'method' => 'GET',
        'timeout' => 10,
        'ignore_errors' => true
    ]
];

$context = stream_context_create($options);
$result = @file_get_contents($url, false, $context);

$menus = [];
$api_error = false;

if ($result !== false) {
    $response = json_decode($result, true);

    if (
        is_array($response) &&
        ($response['status'] ?? '') === 'success' &&
        isset($response['data']) &&
        is_array($response['data'])
    ) {
        $menus = $response['data'];
    } else {
        $api_error = true;
    }
} else {
    $api_error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Kita | Pemesanan</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #211914;
            color: #fff;
        }

        header {
            width: 100%;
            padding: 20px;
            background: #211914;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex;
            justify-content: center;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            padding: 9px;
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.10);
            border-radius: 13px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 16px 25px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 500;
            transition: .3s;
        }

        nav a:hover {
            background: rgba(201,164,107,.18);
            color: #e4bd7e;
        }

        nav a.active {
            background: #c9a46b;
            color: #211914;
        }

        .page-hero {
            min-height: 390px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 65px 10%;
            background:
                linear-gradient(
                    90deg,
                    rgba(25,19,15,.82) 0%,
                    rgba(25,19,15,.62) 55%,
                    rgba(25,19,15,.25) 100%
                ),
                url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1800')
                center/cover no-repeat;
        }

        .page-hero-content {
            max-width: 850px;
            margin: 0 auto;
        }

        .page-label {
            color: #d9ad65;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .page-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 5vw, 68px);
            line-height: 1.18;
            font-weight: 600;
            margin: 15px 0 20px;
        }

        .page-hero p {
            max-width: 790px;
            margin: 0 auto;
            color: rgba(255,255,255,.9);
            font-size: 17px;
            line-height: 1.9;
        }

        .content {
            padding: 55px 10% 75px;
            background: #211914;
        }

        .content-inner {
            max-width: 1250px;
            margin: 0 auto;
        }

        .form-heading {
            margin-bottom: 30px;
            padding-bottom: 22px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .form-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: #c9bbaa;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #f5eee5;
        }

        input[type="text"],
        select {
            width: 100%;
            max-width: 650px;
            padding: 15px 16px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: #30241d;
            color: #fff;
            outline: none;
        }

        input[type="text"]::placeholder {
            color: #b9aa99;
        }

        select option {
            background: #30241d;
            color: #fff;
        }

        input[type="text"]:focus,
        select:focus,
        input[type="number"]:focus {
            border-color: #c9a46b;
            box-shadow: 0 0 0 3px rgba(201,164,107,.13);
        }

        .menu-heading {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            margin: 35px 0 10px;
        }

        .menu-description {
            color: #c9bbaa;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .menu-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 18px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 10px;
            background: #30241d;
            transition: .2s;
        }

        .menu-item:hover {
            border-color: rgba(201,164,107,.5);
            background: #392b22;
        }

        .menu-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #c9a46b;
            flex-shrink: 0;
            cursor: pointer;
        }

        .menu-info {
            flex: 1;
            min-width: 0;
        }

        .menu-info strong {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #fff;
        }

        .menu-info span {
            color: #d9ad65;
            font-size: 13px;
            font-weight: 700;
        }

        .quantity {
            width: 65px;
            padding: 10px 5px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 7px;
            font-family: inherit;
            text-align: center;
            background: #211914;
            color: #fff;
        }

        .quantity:focus {
            outline: none;
        }

        .submit-button {
            display: inline-block;
            margin-top: 32px;
            padding: 15px 28px;
            border: none;
            border-radius: 9px;
            background: #c9a46b;
            color: #211914;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .submit-button:hover {
            background: #dfbd86;
            transform: translateY(-2px);
        }

        .empty-menu {
            padding: 25px;
            background: #30241d;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 10px;
            color: #c9bbaa;
        }

        footer {
            padding: 22px;
            background: #211914;
            border-top: 1px solid rgba(255,255,255,.08);
            color: #c9bbaa;
            text-align: center;
            font-size: 12px;
        }

        @media(max-width: 950px) {
            .menu-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 768px) {
            header {
                padding: 14px 10px;
            }

            nav {
                width: 100%;
                gap: 3px;
                padding: 6px;
            }

            nav a {
                flex: 1;
                text-align: center;
                padding: 13px 7px;
                font-size: 12px;
            }

            .page-hero {
                min-height: 320px;
                padding: 55px 25px;
                background-position: center;
            }

            .page-hero h1 {
                font-size: clamp(39px, 10vw, 58px);
            }

            .page-hero p {
                font-size: 14px;
                line-height: 1.9;
            }

            .content {
                padding: 40px 25px 60px;
            }
        }

        @media(max-width: 600px) {
            .menu-list {
                grid-template-columns: 1fr;
            }

            .menu-heading,
            .form-heading h2 {
                font-size: 22px;
            }

            input[type="text"],
            select {
                max-width: 100%;
            }

            .submit-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php">Daftar Menu</a>
    </nav>
</header>

<section class="page-hero">
    <div class="page-hero-content">
        <div class="page-label">ORDER YOUR FAVORITE</div>

        <h1>Form Pemesanan</h1>

        <p>
            Pilih makanan dan minuman favoritmu, lalu lakukan pemesanan
            dengan mudah di Kedai Kita.
        </p>
    </div>
</section>

<main class="content">
    <div class="content-inner">

        <div class="form-heading">
            <h2>Informasi Pemesanan</h2>
            <p>
                Lengkapi informasi pelanggan dan pilih menu yang ingin dipesan.
            </p>
        </div>

        <form action="proses_pesan.php" method="POST">

            <div class="form-group">
                <label>Nama Pelanggan</label>

                <input
                    type="text"
                    name="customer_name"
                    placeholder="Masukkan nama pelanggan"
                    required
                >
            </div>

            <div class="form-group">
                <label>Jenis Pesanan</label>

                <select name="order_type" required>
                    <option value="Dine In">Dine In</option>
                    <option value="Take Away">Take Away</option>
                </select>
            </div>

            <h2 class="menu-heading">Pilih Menu</h2>

            <p class="menu-description">
                Centang menu yang ingin dipesan dan tentukan jumlahnya.
            </p>

            <?php if ($api_error) : ?>

                <div class="empty-menu">
                    Gagal mengambil menu dari API.
                    Silakan periksa koneksi API dan coba kembali.
                </div>

            <?php elseif (count($menus) > 0) : ?>

                <div class="menu-list">

                    <?php foreach ($menus as $menu) : ?>

                        <label class="menu-item">

                            <input
                                type="checkbox"
                                name="menu_id[]"
                                value="<?= (int) $menu['id']; ?>"
                            >

                            <div class="menu-info">
                                <strong>
                                    <?= htmlspecialchars($menu['name']); ?>
                                </strong>

                                <span>
                                    Rp <?= number_format($menu['price'], 0, ',', '.'); ?>
                                </span>
                            </div>

                            <input
                                class="quantity"
                                type="number"
                                name="quantity[<?= (int) $menu['id']; ?>]"
                                min="1"
                                value="1"
                                aria-label="Jumlah menu"
                            >

                        </label>

                    <?php endforeach; ?>

                </div>

                <button type="submit" class="submit-button">
                    Kirim Pesanan
                </button>

            <?php else : ?>

                <div class="empty-menu">
                    Belum ada menu yang tersedia.
                </div>

            <?php endif; ?>

        </form>

    </div>
</main>

<footer>
    &copy; <?= date('Y'); ?> Kedai Kita. All Rights Reserved.
</footer>

</body>
</html>