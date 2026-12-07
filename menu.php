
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

$total_menu = count($menus);

// Menentukan gambar berdasarkan nama menu
function gambarMenu($nama, $type) {
    $nama = strtolower(trim($nama));

    $gambar = [
        'roti bakar' => 'https://i.gojekapi.com/darkroom/gofood-indonesia/v2/images/uploads/089e806c-83a9-49b2-84e6-9dd8d7f6ff30_Go-Biz_20250922_170059.jpeg',
        'es teh manis' => 'https://static.wixstatic.com/media/05f3d8_e1aeed1f46cc43008546e836a3af98c7~mv2.jpg/v1/fill/w_640%2Ch_640%2Cal_c%2Cq_85%2Cenc_auto/05f3d8_e1aeed1f46cc43008546e836a3af98c7~mv2.jpg',
        'matcha latte' => 'https://cdn.shopify.com/s/files/1/0242/4655/0592/files/DSC07263.jpg?v=1741251302',
        'chicken katsu' => 'https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/chicken_katsu_with_rice.jpg',
        'caffe latte' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=800',
        'french fries' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=800'
    ];

    foreach ($gambar as $keyword => $url) {
        if (strpos($nama, $keyword) !== false) {
            return $url;
        }
    }

    if ($type == 'Minuman') {
        return 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800';
    }

    return 'https://images.unsplash.com/photo-1547592180-85f173990554?w=800';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Kita | Daftar Menu</title>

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

        .menu-summary {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .menu-summary h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 600;
        }

        .menu-summary p {
            color: #c9bbaa;
            font-size: 14px;
            margin-top: 9px;
        }

        .total-menu {
            color: #d9ad65;
            font-size: 14px;
            font-weight: 600;
            margin-top: 13px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .menu-card {
            background: #30241d;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 10px;
            overflow: hidden;
            transition: .3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            border-color: rgba(201,164,107,.45);
            box-shadow: 0 12px 25px rgba(0,0,0,.2);
        }

        .menu-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            background: #302117;
        }

        .menu-info {
            padding: 22px 18px;
            text-align: center;
        }

        .menu-type {
            display: block;
            color: #d9ad65;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .menu-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .price {
            color: #d9ad65;
            font-size: 16px;
            font-weight: 700;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #c9bbaa;
            grid-column: 1 / -1;
            background: #30241d;
            border-radius: 10px;
        }

        .order-button {
            display: block;
            width: fit-content;
            margin: 35px auto 0;
            padding: 15px 27px;
            background: #c9a46b;
            color: #211914;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .order-button:hover {
            background: #dfbd86;
            transform: translateY(-2px);
        }

        footer {
            padding: 22px;
            background: #211914;
            border-top: 1px solid rgba(255,255,255,.08);
            color: #c9bbaa;
            text-align: center;
            font-size: 12px;
        }

        @media(max-width: 900px) {
            .menu-grid {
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
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .menu-card img {
                height: 230px;
            }

            .menu-summary h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php" class="active">Daftar Menu</a>
    </nav>
</header>

<section class="page-hero">
    <div class="page-hero-content">
        <div class="page-label">MENU CATALOG</div>

        <h1>Daftar Menu</h1>

        <p>
            Temukan berbagai pilihan makanan dan minuman favorit
            yang tersedia di Kedai Kita.
        </p>
    </div>
</section>

<main class="content">
    <div class="content-inner">

        <div class="menu-summary">
            <h2>Pilihan Makanan & Minuman</h2>

            <p>
                Pilihan menu yang bisa kamu nikmati di Kedai Kita.
            </p>

            <div class="total-menu">
                <?= $total_menu; ?> Menu Tersedia
            </div>
        </div>

        <div class="menu-grid">

            <?php if ($api_error) : ?>

                <div class="empty">
                    <h3>Gagal Mengambil Menu</h3>
                    <p>Silakan periksa koneksi API dan coba kembali.</p>
                </div>

            <?php elseif ($total_menu > 0) : ?>

                <?php foreach ($menus as $menu) : ?>

                    <div class="menu-card">

                        <img
                            src="<?= htmlspecialchars(gambarMenu($menu['name'], $menu['type'])); ?>"
                            alt="<?= htmlspecialchars($menu['name']); ?>"
                            loading="lazy"
                        >

                        <div class="menu-info">

                            <span class="menu-type">
                                <?= htmlspecialchars($menu['type']); ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($menu['name']); ?>
                            </h3>

                            <div class="price">
                                Rp <?= number_format($menu['price'], 0, ',', '.'); ?>
                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else : ?>

                <div class="empty">
                    <h3>Belum Ada Menu</h3>
                    <p>Silakan tambahkan menu terlebih dahulu.</p>
                </div>

            <?php endif; ?>

        </div>

        <a href="pesan.php" class="order-button">
            Pesan Sekarang
        </a>

    </div>
</main>

<footer>
    &copy; <?= date('Y'); ?> Kedai Kita. All Rights Reserved.
</footer>

</body>
</html>