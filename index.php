<?php
$nama_kedai = "Kedai Kita";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $nama_kedai; ?> | Beranda</title>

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

        .hero {
            min-height: calc(100vh - 96px);
            display: flex;
            align-items: center;
            padding: 70px 10%;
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

        .hero-content {
            max-width: 1000px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 88px);
            line-height: 1.18;
            font-weight: 600;
            margin-bottom: 28px;
        }

        .hero h1 span {
            display: block;
            color: #d9ad65;
            font-style: italic;
        }

        .hero p {
            max-width: 790px;
            color: rgba(255,255,255,.9);
            font-size: 18px;
            line-height: 2;
            margin-bottom: 42px;
        }

        .welcome {
            display: flex;
            align-items: center;
            gap: 20px;
            color: #d9ad65;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .welcome::before {
            content: "";
            width: 58px;
            height: 1px;
            background: #d9ad65;
        }

        @media (max-width: 768px) {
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

            .hero {
                min-height: calc(100vh - 75px);
                padding: 55px 25px;
                background-position: center;
            }

            .hero h1 {
                font-size: clamp(39px, 10vw, 58px);
            }

            .hero p {
                font-size: 14px;
                line-height: 1.9;
            }

            .welcome {
                font-size: 11px;
                letter-spacing: 1.5px;
            }
        }
    </style>
</head>

<body>

<header>
    <nav>
        <a href="index.php" class="active">Beranda</a>
        <a href="menu.php">Daftar Menu</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">

        <h1>
            Your Favorite Place,
            <span>Your Special Moments.</span>
        </h1>

        <p>
            Selamat datang di Kedai Kita. Temukan berbagai pilihan makanan dan minuman favorit,
            nikmati suasana yang nyaman, dan rasakan pengalaman pemesanan yang praktis dalam
            satu tempat.
        </p>

        <div class="welcome">
            WELCOME TO KEDAI KITA
        </div>

    </div>
</section>

</body>
</html>