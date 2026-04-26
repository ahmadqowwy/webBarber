<?php
$conn = mysqli_connect("localhost", "root", "", "gobarbershop");
$page = isset($_GET['p']) ? $_GET['p'] : 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamoen Barber | Premium App</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050510;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
            --accent: #4d4dff;
            --gold: #f1c40f;
            --text-gray: #8e8ea0;
        }

        body {
            background-color: var(--bg);
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            overflow-x: hidden;
        }

        .app-container {
            width: 100%;
            max-width: 420px;
            min-height: 100vh;
            background: radial-gradient(circle at top right, #101030, #050510);
            position: relative;
            padding-bottom: 40px;
        }

        /* --- HERO --- */
        .hero {
            width: 100%;
            height: 380px;
            background: url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=1000') center/cover;
            position: relative;
            border-radius: 0 0 40px 40px;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent, var(--bg));
        }
        .hero-text {
            position: absolute;
            bottom: 40px;
            padding: 0 30px;
        }
        .hero-text h2 { font-size: 22px; font-weight: 800; text-transform: uppercase; margin: 0; line-height: 1.3; }

        /* --- SHOP GRID --- */
        .shop-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; padding: 20px; }
        .shop-card { 
            background: var(--glass); 
            border: 1px solid var(--glass-border); 
            border-radius: 24px; 
            padding: 12px;
            text-decoration: none; 
            color: #fff; 
            transition: 0.3s;
            backdrop-filter: blur(10px);
        }
        .shop-card:hover { transform: translateY(-5px); border-color: var(--accent); }
        .shop-img { width: 100%; height: 110px; border-radius: 18px; object-fit: cover; margin-bottom: 12px; }

        /* --- NAVIGATION --- */
        .header-nav { padding: 40px 25px 10px; display: flex; align-items: center; }
        .back-circle {
            width: 45px; height: 45px; background: var(--glass); 
            border: 1px solid var(--glass-border); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; color: #fff; font-size: 20px;
        }

        /* --- LISTS & CARDS --- */
        .category-title { margin: 30px 25px 15px; font-weight: 800; font-size: 16px; color: #fff; letter-spacing: 0.5px; }
        .service-list { padding: 0 20px; display: flex; flex-direction: column; gap: 14px; }
        
        .card-service {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            backdrop-filter: blur(10px);
        }

        .icon-wrapper {
            width: 55px; height: 55px;
            background: rgba(255,255,255,0.05);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin-right: 15px;
        }

        .info-wrapper h4 { margin: 0; font-size: 16px; font-weight: 700; }
        .info-wrapper p { margin: 4px 0 0; color: var(--accent); font-weight: 800; font-size: 14px; }

        .product-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; padding: 0 20px; }
        .product-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 12px;
            position: relative;
        }
        .product-img { width: 100%; aspect-ratio: 1/1; border-radius: 15px; object-fit: cover; margin-bottom: 10px; }

        .staff-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            margin: 0 20px 10px;
            padding: 12px 20px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .staff-img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent); }

        .btn-action {
            width: 38px; height: 38px;
            background: var(--accent);
            border: none; border-radius: 12px;
            color: #fff; font-size: 20px; font-weight: bold;
            cursor: pointer; transition: 0.3s;
        }
        .btn-action:hover { background: #fff; color: var(--accent); }

        .premium-tag {
            font-size: 9px; background: rgba(241, 196, 15, 0.2);
            color: var(--gold); padding: 3px 10px; border-radius: 8px;
            display: inline-block; margin-bottom: 6px; font-weight: 700;
            text-transform: uppercase;
        }
        /* Pastikan ini ada di bagian <style> */

.card-service {
    background: var(--glass); /* Menggunakan variabel yang sudah Anda buat */
    border: 1px solid var(--glass-border);
    border-radius: 28px;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px); /* Efek kaca transparan */
    -webkit-backdrop-filter: blur(10px);
}

/* EFEK HOVER YANG HILANG */
.card-service:hover {
    border-color: var(--accent);
    background: rgba(77, 77, 255, 0.12); /* Memberi warna biru transparan saat hover */
    transform: translateY(-5px) scale(1.02); /* Sedikit naik ke atas */
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5), 0 0 15px rgba(77, 77, 255, 0.2);
}

/* Efek Cahaya (Glow) di belakang ikon */
.card-service::after {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: radial-gradient(circle at center left, rgba(77, 77, 255, 0.15), transparent 70%);
    opacity: 0;
    transition: 0.5s;
    pointer-events: none;
}

.card-service:hover::after {
    opacity: 1;
}

/* Memperbaiki Icon Wrapper agar tidak menutupi efek */
.icon-wrapper {
    z-index: 2;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(5px);
}
/* EFEK UNTUK PRODUK */
.product-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    padding: 12px;
    position: relative;
    backdrop-filter: blur(10px); /* Efek Kaca */
    -webkit-backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px); /* Efek melayang */
    border-color: var(--accent);
    background: rgba(77, 77, 255, 0.08);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
}

/* EFEK UNTUK KAPSTER */
.staff-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    margin: 0 20px 10px;
    padding: 12px 20px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    backdrop-filter: blur(10px); /* Efek Kaca */
    -webkit-backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.staff-card:hover {
    border-color: var(--accent);
    background: rgba(77, 77, 255, 0.1);
    transform: scale(1.02);
}

/* Memastikan tombol plus juga bereaksi */
.product-card:hover .btn-action,
.staff-card:hover .btn-action {
    background: #fff;
    color: var(--accent);
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.5);
}

    </style>
</head>
<body>

<div class="app-container">

    <?php if ($page == 'home'): ?>
        <div class="hero">
            <div class="hero-overlay"></div>
            <div class="hero-text">
                <h2>Wujudkan Style Rambut<br>Terbaikmu dan Tampil Percaya Diri</h2>
                <p style="font-size: 11px; color: var(--gold); margin-top: 10px; font-weight: 600;">Smart Online Booking your hair style!</p>
            </div>
        </div>

        <div class="shop-grid">
            <a href="?p=layanan" class="shop-card">
                <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?q=80&w=300" class="shop-img">
                <h4 style="margin:0; font-size:14px;">Gamoen Pusat</h4>
                <p style="font-size:10px; color:var(--gold); margin:4px 0 10px;">Banyuwangi Kota</p>
                <button style="background:var(--accent); color:#fff; border:none; width:100%; padding:8px; border-radius:10px; font-size:11px; font-weight:700;">Book Now</button>
            </a>
            
            <a href="?p=layanan" class="shop-card">
                <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=300" class="shop-img">
                <h4 style="margin:0; font-size:14px;">Gamoen South</h4>
                <p style="font-size:10px; color:var(--gold); margin:4px 0 10px;">Genteng South</p>
                <button style="background:var(--accent); color:#fff; border:none; width:100%; padding:8px; border-radius:10px; font-size:11px; font-weight:700;">Book Now</button>
            </a>
        </div>

    <?php elseif ($page == 'layanan'): ?>
        <div class="header-nav">
            <a href="?p=home" class="back-circle">←</a>
            <div style="margin-left: 15px;">
                <h3 style="margin:0; font-size:20px; font-weight:800;">Layanan & Produk</h3>
                <p style="margin:2px 0 0; font-size:11px; color:var(--gold); font-weight:600;">GAMOEN BARBERSHOP</p>
            </div>
        </div>

        <div class="category-title">Treatment</div>
        <div class="service-list">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM layanan");
            while($d = mysqli_fetch_array($res)) {
                $icon = "✂️";
                if(strpos(strtolower($d['nama_layanan']), 'massage') !== false) $icon = "💆‍♂️";
                if(strpos(strtolower($d['nama_layanan']), 'wash') !== false) $icon = "🚿";
            ?>
                <div class="card-service">
                    <div style="display:flex; align-items:center;">
                        <div class="icon-wrapper"><?= $icon ?></div>
                        <div class="info-wrapper">
                            <?php if($d['harga'] >= 100000) echo '<span class="premium-tag">Premium Care</span>'; ?>
                            <h4><?= $d['nama_layanan'] ?></h4>
                            <p>Rp <?= number_format($d['harga'], 0, ',', '.') ?></p>
                        </div>
                    </div>
                    <button class="btn-action">+</button>
                </div>
            <?php } ?>
        </div>

        <div class="category-title">Haircare</div>
<div class="product-grid">
    <?php
    // Mengambil data Haircare dari database
    $haircare = mysqli_query($conn, "SELECT * FROM produk WHERE kategori='Haircare'");
    while($p = mysqli_fetch_array($haircare)) : ?>
        <div class="product-card">
            <img src="img/<?= $p['foto'] ?>" class="product-img">
            <h5><?= $p['nama_produk'] ?></h5>
            <p>Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
            <button class="btn-action">+</button>
        </div>
    <?php endwhile; ?>
</div>

<div class="category-title">Hairstyling</div>
<div class="product-grid">
    <?php
    // Mengambil data Hairstyling dari database
    $styling = mysqli_query($conn, "SELECT * FROM produk WHERE kategori='Hairstyling'");
    while($s = mysqli_fetch_array($styling)) : ?>
        <div class="product-card">
            <img src="img/<?= $s['foto'] ?>" class="product-img">
            <h5><?= $s['nama_produk'] ?></h5>
            <p>Rp <?= number_format($s['harga'], 0, ',', '.') ?></p>
            <button class="btn-action">+</button>
        </div>
    <?php endwhile; ?>
</div>

        <div class="category-title">Kapster</div>
        <div class="staff-card">
            <div style="display:flex; align-items:center;">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=100" class="staff-img">
                <div style="margin-left:15px;">
                    <h4 style="margin:0; font-size:14px;">Aldo Febyansyan</h4>
                    <p style="margin:0; font-size:11px; color:var(--text-gray);">id. #14</p>
                </div>
            </div>
            <button class="btn-action" style="width:35px; height:35px;">+</button>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
