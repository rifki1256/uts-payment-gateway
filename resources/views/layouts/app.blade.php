<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raden Farm - Melon Golden Aroma</title>
    <style>
        /* RESET & BASE STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F6F9E9;
            color: #2F4F2F;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            height: 64px;
            background-color: #C5E08C;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 60px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
        }

        .navbar-left, .navbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-menu {
            display: flex;
            gap: 32px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .navbar-menu a {
            text-decoration: none;
            color: #2F4F2F;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 0;
            transition: all 0.3s;
        }

        .navbar-menu a:hover {
            color: #7DBB4A;
        }

        .navbar-menu a.active {
            font-weight: bold;
            border-bottom: 2px solid #2F4F2F;
        }

        /* LOGO STYLES */
        .logo-img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            border-radius: 10px;
        }
        
        .logo-navbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo-footer {
            width: 28px;
            height: 28px;
            object-fit: contain;
            border-radius: 6px;
        }

        /* CART ICON - SEKARANG LINK KE LOGIN */
        .cart-icon {
            font-size: 20px;
            margin-right: 15px;
            position: relative;
            cursor: pointer;
            color: #2F4F2F;
            text-decoration: none;
            transition: all 0.3s;
            padding: 8px;
            border-radius: 8px;
            display: inline-block;
        }

        .cart-icon:hover {
            background-color: rgba(125, 187, 74, 0.1);
            color: #7DBB4A;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #FF6B6B;
            color: white;
            font-size: 11px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* LOGIN BUTTON */
        .login-btn {
            padding: 8px 20px;
            background-color: #7DBB4A;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(125, 187, 74, 0.3);
            text-decoration: none;
            display: inline-block;
        }

        .login-btn:hover {
            background-color: #6AA83D;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(125, 187, 74, 0.4);
        }

        /* HERO SECTION */
        .hero {
            height: 485px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 115%;
            height: 115%;
            object-fit: cover;
            z-index: 1;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 2;
        }

        .hero-box {
            background: rgba(255, 220, 160, 0.95);
            padding: 40px 60px;
            border-radius: 20px;
            text-align: center;
            max-width: 650px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            z-index: 3;
        }

        .hero-box h1 {
            font-size: 34px;
            margin-bottom: 15px;
            line-height: 1.3;
            color: #2F4F2F;
            text-shadow: 1px 1px 2px rgba(255,255,255,0.5);
        }

        /* BUTTONS */
        .btn {
            padding: 14px 32px;
            background-color: #7DBB4A;
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(125, 187, 74, 0.3);
        }

        .btn:hover {
            background-color: #6AA83D;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(125, 187, 74, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* PRODUCT SECTION */
        .product-section {
            padding: 50px 40px;
            text-align: center;
            background-color: #F6F9E9;
        }

        .section-title {
            font-size: 32px;
            margin-bottom: 15px;
            color: #2F4F2F;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: #7DBB4A;
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 17px;
            margin-bottom: 25px;
            color: #666;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .availability-title {
            font-size: 20px;
            margin: 35px 0 20px;
            color: #2F4F2F;
            font-weight: 600;
        }

        .product-card {
            background: linear-gradient(145deg, #F7CB88, #F0B55A);
            width: 300px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 
                0 10px 25px rgba(0,0,0,0.15),
                inset 0 1px 0 rgba(255,255,255,0.4);
            border: 2px solid rgba(255,255,255,0.3);
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        /* FOTO MELON - SEKARANG LINK KE LOGIN */
        .product-image-link {
            width: 100%;
            height: 180px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 3px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: block;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s;
            text-decoration: none;
        }

        .product-image-link:hover {
            transform: scale(1.05);
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-price {
            font-size: 26px;
            font-weight: bold;
            margin: 20px 0;
            color: #2F4F2F;
            text-shadow: 1px 1px 1px rgba(255,255,255,0.8);
        }

        /* BUTTON CONTAINER UNTUK PESAN SEKARANG + CART */
        .button-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        /* CART BUTTON DENGAN GAMBAR */
        .cart-img-btn {
            width: 50px;
            height: 50px;
            background-color: #F0B55A;
            border: 2px solid white;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .cart-img-btn:hover {
            background-color: #E8A742;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.25);
        }

        .cart-img-btn:active {
            transform: translateY(0);
        }

        .cart-img {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        /* PESAN SEKARANG BUTTON */
        .pesan-btn {
            padding: 14px 32px;
            background-color: #7DBB4A;
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(125, 187, 74, 0.3);
            min-width: 180px;
        }

        .pesan-btn:hover {
            background-color: #6AA83D;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(125, 187, 74, 0.4);
        }

        /* DESCRIPTION SECTION */
        .desc-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 70px;
            padding: 50px 90px;
            background-color: #F6F9E9;
            text-align: left;
        }

        .desc-content {
            flex: 1;
            max-width: 550px;
        }

        .desc-title {
            font-size: 32px;
            margin-bottom: 25px;
            color: #2F4F2F;
        }

        .desc-text {
            font-size: 16.5px;
            margin-bottom: 30px;
            line-height: 1.7;
            color: #444;
        }

        .desc-image {
            width: 380px;
            height: 280px;
            border-radius: 15px;
            object-fit: cover;
            box-shadow: 
                0 12px 30px rgba(0,0,0,0.15),
                0 4px 10px rgba(0,0,0,0.1);
            border: 3px solid white;
        }

        /* TESTIMONI SECTION */
        .testimoni-section {
            background-color: #C5E08C;
            padding: 70px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .testimoni-title {
            font-size: 32px;
            margin-bottom: 15px;
            color: #2F4F2F;
            position: relative;
            z-index: 1;
        }

        .testimoni-subtitle {
            font-size: 16px;
            margin-bottom: 50px;
            color: #555;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 1;
        }

        .testi-cards {
            display: flex;
            justify-content: center;
            gap: 35px;
            margin-top: 30px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .testi-card {
            background: linear-gradient(145deg, #F0F7E1, #E2EED0);
            padding: 30px 25px;
            border-radius: 16px;
            width: 280px;
            box-shadow: 
                0 8px 20px rgba(0,0,0,0.1),
                inset 0 1px 0 rgba(255,255,255,0.8);
            border: 1px solid rgba(255,255,255,0.5);
            transition: transform 0.3s;
            text-align: left;
        }

        .testi-card:hover {
            transform: translateY(-3px);
        }

        /* BINTANG RATING */
        .rating-stars {
            margin-bottom: 15px;
            display: flex;
            gap: 4px;
        }

        .star {
            color: #FFD700;
            font-size: 20px;
            text-shadow: 0 0 2px rgba(0,0,0,0.2);
        }

        .testi-text {
            font-style: italic;
            margin-bottom: 15px;
            font-size: 15.5px;
            line-height: 1.5;
            color: #444;
            padding-left: 5px;
            border-left: 3px solid #7DBB4A;
        }

        .testi-author {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(0,0,0,0.1);
        }

        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #7DBB4A;
        }

        .author-info {
            flex: 1;
        }

        .author-name {
            font-weight: bold;
            color: #2F4F2F;
            font-size: 14.5px;
        }

        .author-role {
            font-size: 12.5px;
            color: #666;
            margin-top: 2px;
        }

        /* POWER RANGERS SPECIFIC */
        .power-rangers-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid;
        }

        /* FOOTER */
        .footer {
            background-color: #EEF6DD;
            padding: 50px 60px 20px;
            border-top: 3px solid #C5E08C;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1.3fr;
            gap: 50px;
            margin-bottom: 30px;
        }

        .footer-column h4 {
            margin-bottom: 20px;
            font-size: 17px;
            color: #2F4F2F;
            position: relative;
            padding-bottom: 8px;
        }

        .footer-column h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: #7DBB4A;
        }

        .footer-column p {
            margin-bottom: 12px;
            font-size: 14.5px;
            color: #555;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .footer-logo img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        .footer-tagline {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-top: 10px;
        }

        .footer-bottom {
            border-top: 1px solid #C5D9A5;
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #666;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .desc-section {
                padding: 50px 40px;
                gap: 40px;
                flex-direction: column;
                text-align: center;
            }
            
            .desc-content {
                max-width: 100%;
            }
            
            .desc-image {
                width: 100%;
                max-width: 500px;
                height: 300px;
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
                gap: 40px;
            }
            
            .navbar {
                padding: 0 20px;
            }
            
            .navbar-menu {
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .hero-box {
                padding: 30px 20px;
                margin: 0 15px;
            }
            
            .hero-box h1 {
                font-size: 26px;
            }
            
            .testi-cards {
                flex-direction: column;
                align-items: center;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .navbar-menu {
                display: none;
            }
            
            .product-image-link {
                height: 150px;
            }
            
            .btn {
                padding: 12px 25px;
                font-size: 15px;
            }
            
            .button-container {
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }
            
            .cart-img-btn {
                width: 45px;
                height: 45px;
            }
            
            .cart-img {
                width: 24px;
                height: 24px;
            }
            
            .pesan-btn {
                width: 100%;
                max-width: 200px;
                padding: 12px 20px;
            }
        }

        @media (max-width: 480px) {
            .button-container {
                gap: 8px;
            }
            
            .cart-img-btn {
                width: 40px;
                height: 40px;
            }
            
            .cart-img {
                width: 22px;
                height: 22px;
            }
            
            .pesan-btn {
                font-size: 14px;
                padding: 10px 18px;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="navbar-left">
        <img src="{{ asset('images_app/Logo.png') }}" alt="Logo Raden Farm" class="logo-img">
    </div>

    <nav class="navbar-menu">
        <a href="{{ route('home') }}" class="active">Halaman Utama</a>
        <a href="{{ route('tentang') }}">Tentang Kami</a>
        <a href="#kontak">Hubungi Kami</a>
    </nav>

    <div class="navbar-right">
        <!-- ICON KERANJANG SEKARANG LINK KE LOGIN -->
        <a href="{{ route('login') }}" class="cart-icon" title="Keranjang Belanja">
            🛒
        </a>
        <!-- TOMBOL LOGIN -->
        <a href="{{ route('login') }}" class="login-btn">Login</a>
    </div>
</header>

<!-- HERO -->
<div class="hero">
    <img src="{{ asset('images_app/Melon.png') }}" alt="Melon Golden Aroma" class="hero-bg">
    <div class="hero-overlay"></div>
    
    <div class="hero-box">
        <h1>Sistem Informasi Penjualan<br>Melon Golden Aroma</h1>
        <!-- BUTTON HERO TANPA LINK -->
        <button class="btn">Lihat produk sekarang</button>
    </div>
</div>

<!-- PRODUK -->
<section class="product-section">
    <h2 class="section-title">Melon Golden Aroma</h2>
    <p class="section-subtitle">Pesan sekarang untuk Anda atau orang yang Anda cintai</p>
    
    <h3 class="availability-title">Tersedia saat ini</h3>
    
    <div class="product-card">
        <!-- FOTO MELON SEKARANG LINK KE LOGIN -->
        <a href="{{ route('login') }}" class="product-image-link">
            <img src="{{ asset('images_app/MelonProduk.png') }}" alt="Melon Golden Aroma" class="product-image">
        </a>
        <div class="product-price">Rp. 35.000 / kg</div>
        
        <!-- CONTAINER UNTUK CART BUTTON + PESAN SEKARANG -->
        <div class="button-container">
            <!-- CART BUTTON DENGAN GAMBAR TANPA LINK -->
            <button class="cart-img-btn" title="Tambah ke Keranjang">
                <img src="{{ asset('images_app/cart-icon.png') }}" alt="Tambah ke Keranjang" class="cart-img">
            </button>
            
            <!-- PESAN SEKARANG BUTTON TANPA LINK -->
            <button class="pesan-btn">Pesan sekarang</button>
        </div>
    </div>
</section>

<!-- DESKRIPSI -->
<section class="desc-section">
    <div class="desc-content">
        <h2 class="desc-title">Melon Golden Aroma</h2>
        <p class="desc-text">
            Melon Golden Aroma merupakan jenis melon premium dengan kulit kuning keemasan dan aroma manis yang khas. Teksturnya lembut, rasanya segar, dan cocok dinikmati langsung atau dijadikan campuran pada hidangan. Produk ini dipanen langsung dari kebun kami dengan kualitas terbaik.
        </p>
        <!-- BUTTON PELAJARI LEBIH LANJUT KE HALAMAN PELAJARI -->
        <a href="{{ route('pelajari') }}" class="btn">Pelajari lebih lanjut</a>
    </div>
    <img src="{{ asset('images_afterlogin/Melon2.png') }}" alt="Potongan Melon" class="desc-image">
</section>

<!-- TESTIMONI -->
<section class="testimoni-section">
    <h2 class="testimoni-title">Testimoni</h2>
    <p class="testimoni-subtitle">Beberapa kutipan dari pelanggan kami yang puas</p>
    
    <div class="testi-cards">
        <!-- TESTIMONI 1: MIGHTY MORPHIN -->
        <div class="testi-card">
            <div class="rating-stars">
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
            </div>
            <p class="testi-text">"Rasane pancen jos"</p>
            <div class="testi-author">
                <img src="{{ asset('images_app/PwHijau.png') }}" alt="Red Ranger" class="power-rangers-avatar">
                <div class="author-info">
                    <div class="author-name">Mighty Morphin Power Rangers</div>                   
                </div>
            </div>
        </div>

        <!-- TESTIMONI 2: POWER RANGERS ZEO -->
        <div class="testi-card">
            <div class="rating-stars">
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
            </div>
            <p class="testi-text">"Buset enak ini mah endul"</p>
            <div class="testi-author">
                <img src="{{ asset('images_app/PwMerah.png') }}" alt="Gold Ranger" class="power-rangers-avatar">
                <div class="author-info">
                    <div class="author-name">Power Rangers Zeo</div>
                </div>
            </div>
        </div>

        <!-- TESTIMONI 3: DINO THUNDER -->
        <div class="testi-card">
            <div class="rating-stars">
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
                <span class="star">★</span>
            </div>
            <p class="testi-text">"Enak kie, ora ngelembo"</p>
            <div class="testi-author">
                <img src="{{ asset('images_app/PwHitam.png') }}" alt="Blue Ranger" class="power-rangers-avatar">
                <div class="author-info">
                    <div class="author-name">Power Rangers Dino Thunder</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-column">
            <div class="footer-logo">
                <img src="{{ asset('images_app/Logo.png') }}" alt="Logo Raden Farm" class="logo-footer">
            </div>
            <p class="footer-tagline">Rasakan sensasi melon yang bikin hidup lebih bahagia.</p>
        </div>
        
        <div class="footer-column">
            <h4>Layanan</h4>
            <p>Tiket Satuan</p>
            <p>Pengemasan Premium</p>
            <p>Konsultasi Kualitas</p>
            <p>Kemitraan Toko Buah & Supermarket</p>
        </div>
        
        <div class="footer-column">
            <h4>Kontak</h4>
            <p>WhatsApp: 0815 6259 3277</p>
            <p>Telepon: (0281) 654321</p>
            <p>Email: info@radenfarm.com</p>
            <p>Instagram: @radenfarm_official</p>
        </div>
        
        <div class="footer-column">
            <h4>Alamat</h4>
            <p>Kelompok Tani Raden</p>
            <p>Jl. Raya Nasional No. 123</p>
            <p>Banyumas, Jawa Tengah</p>
            <p>Kode Pos: 53152</p>
        </div>
    </div>

    <div class="footer-bottom">
        ©RadenFarm Seluruh Hak Cipta Dilindungi Undang-Undang
    </div>
</footer>

<script>
    // Tambahkan event listener untuk button yang tidak punya link
    document.addEventListener('DOMContentLoaded', function() {
        // Button "Lihat produk sekarang"
        const lihatProdukBtn = document.querySelector('.hero-box .btn');
        if (lihatProdukBtn) {
            lihatProdukBtn.addEventListener('click', function() {
                alert('Fitur "Lihat produk sekarang" bisa diakses ketika anda sudah Login/Daftar');
            });
        }
        
        // Button cart di product card
        const cartImgBtn = document.querySelector('.cart-img-btn');
        if (cartImgBtn) {
            cartImgBtn.addEventListener('click', function() {
                alert('Fitur "Tambahkan ke keranjang" bisa diakses ketika anda sudah Login/Daftar');
            });
        }
        
        // Button "Pesan sekarang"
        const pesanBtn = document.querySelector('.pesan-btn');
        if (pesanBtn) {
            pesanBtn.addEventListener('click', function() {
                alert('Fitur "Pesan sekarang" bisa diakses ketika anda sudah Login/Daftar');
            });
        }
    });
</script>

</body>
</html>