
<?php
require_once 'auth.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin | Kedai Kita</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    color: #fff;
    background:
        linear-gradient(rgba(25, 17, 13, .65), rgba(25, 17, 13, .76)),
        url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1800')
        center / cover fixed no-repeat;
}

.page {
    min-height: 100vh;
    padding: 35px 7%;
    display: flex;
    flex-direction: column;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255,255,255,.2);
    padding-bottom: 22px;
}

.logo {
    font-size: 25px;
    font-weight: 700;
    letter-spacing: 1px;
}

.logo span {
    color: #d9ad65;
}

.profile {
    position: relative;
}

.profile-button {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.4);
    background: rgba(255,255,255,.12);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: .2s;
}

.profile-button:hover,
.profile-button.active {
    background: #d9ad65;
    color: #2c1b12;
}

.dropdown {
    display: none;
    position: absolute;
    top: 55px;
    right: 0;
    width: 220px;
    background: rgba(38, 29, 23, .95);
    backdrop-filter: blur(15px);
    color: #fff;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 10px;
    padding: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,.25);
    z-index: 10;
}

.dropdown.show {
    display: block;
}

.dropdown strong {
    display: block;
    font-size: 14px;
}

.dropdown small {
    display: block;
    color: #c8b8a8;
    margin-top: 3px;
    margin-bottom: 14px;
}

.dropdown a {
    display: block;
    color: #e4b878;
    text-decoration: none;
    border-top: 1px solid rgba(255,255,255,.15);
    padding-top: 12px;
    font-size: 13px;
    font-weight: 600;
}

/* Konten utama */
.main {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 65px 0;
}

.heading {
    text-align: center;
    margin-bottom: 42px;
}

.heading .line {
    width: 55px;
    height: 3px;
    background: #d9ad65;
    margin: 0 auto 16px;
}

.heading h1 {
    font-size: 32px;
    font-weight: 600;
    letter-spacing: .5px;
}

.heading p {
    color: #e2d5c8;
    font-size: 14px;
    margin-top: 9px;
}

/* Kartu fitur transparan */
.features {
    width: 100%;
    max-width: 1000px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.feature-card {
    background: rgba(255, 255, 255, .10);
    color: #fff;
    border-radius: 13px;
    padding: 32px 25px;
    text-align: center;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,.23);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    box-shadow: 0 8px 25px rgba(0,0,0,.12);
    transition: .3s ease;
}

.feature-card:hover {
    transform: translateY(-7px);
    background: rgba(255,255,255,.17);
    border-color: rgba(217,173,101,.8);
    box-shadow: 0 12px 30px rgba(0,0,0,.25);
}

.feature-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: rgba(217,173,101,.16);
    border: 1px solid rgba(217,173,101,.45);
    color: #e7c18a;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.feature-icon svg {
    width: 28px;
    height: 28px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.feature-card h3 {
    font-size: 17px;
    font-weight: 600;
    margin-bottom: 10px;
}

.feature-card p {
    color: #e0d5ca;
    font-size: 12px;
    line-height: 1.7;
    min-height: 42px;
}

.feature-link {
    display: inline-block;
    margin-top: 22px;
    background: rgba(217,173,101,.88);
    color: #2c1b12;
    padding: 10px 19px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    transition: .3s;
}

.feature-card:hover .feature-link {
    background: #edc98f;
}

/* Footer */
.footer {
    text-align: center;
    color: rgba(255,255,255,.65);
    font-size: 11px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.18);
}

@media(max-width: 768px) {
    .page {
        padding: 25px 5%;
    }

    .features {
        grid-template-columns: 1fr;
        max-width: 400px;
    }

    .heading h1 {
        font-size: 26px;
    }

    .main {
        padding: 45px 0;
    }
}
</style>
</head>

<body>

<div class="page">

    <header class="header">
        <div class="logo">Kedai <span>Kita.</span></div>

        <div class="profile">
            <button class="profile-button" id="profileButton" onclick="toggleProfile()" aria-label="Profil administrator">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
                </svg>
            </button>

            <div class="dropdown" id="profileDropdown">
                <strong>Administrator</strong>
                <small>Pengelola Kedai Kita</small>
                <a href="logout.php">Keluar dari Akun</a>
            </div>
        </div>
    </header>

    <main class="main">

        <div class="heading">
            <div class="line"></div>
            <h1>Panel Pengelolaan</h1>
            <p>Silakan pilih fitur yang ingin dikelola.</p>
        </div>

        <div class="features">

            <!-- Pesanan Pelanggan -->
            <a href="admin.php" class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M8 4H6a2 2 0 0 0-2 2v14h16V6a2 2 0 0 0-2-2h-2"></path>
                        <rect x="8" y="2" width="8" height="4" rx="1"></rect>
                        <path d="M8 11h8M8 15h8"></path>
                    </svg>
                </div>
                <h3>Pesanan Pelanggan</h3>
                <p>Kelola pesanan dan perbarui status pemesanan pelanggan.</p>
                <span class="feature-link">Buka Halaman &rarr;</span>
            </a>

            <!-- Metering -->
            <a href="metering.php" class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 3v18h18"></path>
                        <path d="m7 14 4-4 4 3 6-7"></path>
                    </svg>
                </div>
                <h3>Metering</h3>
                <p>Lihat penggunaan layanan dan data aktivitas sistem.</p>
                <span class="feature-link">Buka Halaman &rarr;</span>
            </a>

            <!-- Billing -->
            <a href="billing.php" class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                        <path d="M8 6h8M8 10h2m4 0h2M8 14h2m4 0h2M8 18h2m4 0h2"></path>
                    </svg>
                </div>
                <h3>Billing</h3>
                <p>Lihat perhitungan biaya berdasarkan data penggunaan.</p>
                <span class="feature-link">Buka Halaman &rarr;</span>
            </a>

        </div>

    </main>

    <footer class="footer">
        &copy; 2026 Kedai Kita. All Rights Reserved.
    </footer>

</div>

<script>
function toggleProfile() {
    document.getElementById('profileDropdown').classList.toggle('show');
    document.getElementById('profileButton').classList.toggle('active');
}

document.addEventListener('click', function(event) {
    const profile = document.querySelector('.profile');

    if (!profile.contains(event.target)) {
        document.getElementById('profileDropdown').classList.remove('show');
        document.getElementById('profileButton').classList.remove('active');
    }
});
</script>

</body>
</html>
