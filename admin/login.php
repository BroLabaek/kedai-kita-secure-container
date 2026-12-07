
<?php
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error = isset($_GET['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Kedai Kita</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Poppins', sans-serif;

            background:
                linear-gradient(
                    rgba(25, 17, 13, 0.62),
                    rgba(25, 17, 13, 0.72)
                ),
                url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1800')
                center / cover fixed no-repeat;
        }

        .login-box {
            width: 100%;
            max-width: 460px;
            padding: 45px 42px;

            background: rgba(51, 35, 27, 0.58);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);

            border: 1px solid rgba(255, 255, 255, 0.23);
            border-radius: 20px;

            color: #fff;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.3);
        }

        .logo {
            text-align: center;
            margin-bottom: 38px;
        }

        .logo h1 {
            font-family: 'Playfair Display', serif;
            font-size: 39px;
            color: #e3bd7d;
            letter-spacing: 0.5px;
        }

        .logo-line {
            width: 48px;
            height: 3px;
            background: #d9ad65;
            margin: 14px auto 0;
            border-radius: 5px;
        }

        .form-title {
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .description {
            color: #e0d5cb;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 9px;
            color: #f3e9df;
        }

        input {
            width: 100%;
            padding: 15px 16px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 9px;

            background: rgba(255, 255, 255, 0.91);
            color: #33231b;

            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input::placeholder {
            color: #92877f;
        }

        input:focus {
            border-color: #e3bd7d;
            box-shadow: 0 0 0 3px rgba(217, 173, 101, 0.2);
            background: #fff;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;

            background: #d9ad65;
            color: #2b1c13;

            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
            margin-top: 5px;
        }

        button:hover {
            background: #edc987;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(0, 0, 0, 0.2);
        }

        .error {
            background: rgba(150, 55, 43, 0.35);
            border: 1px solid rgba(255, 160, 140, 0.4);
            color: #ffe0d9;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
        }

        @media (max-width: 600px) {
            .login-box {
                padding: 35px 25px;
            }

            .logo h1 {
                font-size: 34px;
            }

            .form-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-box">

        <div class="logo">
            <h1>Kedai Kita</h1>
            <div class="logo-line"></div>
        </div>

        <h2 class="form-title">Login Admin</h2>
        <p class="description">
            Silakan masuk untuk mengelola Kedai Kita.
        </p>

        <?php if ($error): ?>
            <div class="error">
                Username atau password salah. Silakan coba kembali.
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit">Masuk</button>

        </form>

        <div class="footer">
            &copy; 2026 Kedai Kita. All Rights Reserved.
        </div>

    </div>

</body>
</html>
