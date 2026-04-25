<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Raden Farm</title>
    <style>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            flex-shrink: 0;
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

        /* LOGO */
        .logo-img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            border-radius: 10px;
        }

        /* CART */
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
            font-weight: bold;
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

        /* MAIN CONTENT */
        .content {
            padding: 40px;
            display: flex;
            justify-content: center;
            flex: 1;
        }

        .card {
            background: #f2f8df;
            max-width: 1100px;
            width: 100%;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            border: 2px solid #C5E08C;
            margin-bottom: 40px;
        }

        h1 {
            color: #2F4F2F;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            font-style: italic;
            font-size: 16px;
            color: #5a6c7d;
            margin-bottom: 30px;
            padding: 0 10px;
        }

        .images {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 30px 0;
            gap: 30px;
            flex-wrap: wrap;
        }

        .images img {
            width: 280px;
            height: 180px;
            border-radius: 15px;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .melon {
            width: 160px !important;
            height: 160px !important;
            border-radius: 50% !important;
            border: 4px solid #7DBB4A;
        }

        h2 {
            color: #2F4F2F;
            font-size: 24px;
            margin: 30px 0 20px;
            position: relative;
            display: inline-block;
        }

        h2::after {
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

        .text {
            text-align: justify;
            line-height: 1.7;
            color: #4d5c2f;
            font-size: 15px;
            padding: 0 10px;
        }

        /* FOOTER */
        .footer {
            background-color: #EEF6DD;
            padding: 50px 60px 20px;
            border-top: 3px solid #C5E08C;
            flex-shrink: 0;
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
            width: 30px;
            height: 30px;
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
            .navbar {
                padding: 0 30px;
            }
            
            .navbar-menu {
                gap: 20px;
            }
            
            .images {
                gap: 20px;
            }
            
            .images img {
                width: 240px;
                height: 160px;
            }
            
            .melon {
                width: 140px !important;
                height: 140px !important;
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0 20px;
            }
            
            .navbar-menu {
                display: none;
            }
            
            .content {
                padding: 20px;
            }
            
            .cart-icon {
                margin-right: 10px;
                font-size: 18px;
                padding: 6px;
            }
            
            .card {
                padding: 25px;
                margin-bottom: 20px;
            }
            
            h1 {
                font-size: 26px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            .images {
                flex-direction: column;
                gap: 15px;
            }
            
            .images img {
                width: 100%;
                max-width: 300px;
                height: 160px;
            }
            
            .melon {
                width: 130px !important;
                height: 130px !important;
            }
            
            .login-btn {
                padding: 6px 15px;
                font-size: 13px;
            }
            
            .footer {
                padding: 30px 20px 15px;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 0 15px;
            }
            
            .cart-icon {
                margin-right: 5px;
                font-size: 16px;
            }
            
            .content {
                padding: 15px;
            }
            
            .card {
                padding: 20px 15px;
            }
            
            .login-btn {
                padding: 5px 12px;
                font-size: 12px;
            }
            
            .footer {
                padding: 25px 15px 15px;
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
        <a href="{{ route('afterlogin') }}">Halaman Utama</a>
        <a href="{{ route('afterlogin.tentang') }}" class="active">Tentang Kami</a>
        <a href="{{ route('hubungi.kami') }}"> Hubungi Kami</a>
        <a href="#">Riwayat Pesanan</a>
    </nav>


    <div class="navbar-right">
        <!-- ICON KERANJANG YANG KE LOGIN -->
        <div class="cart-icon" title="Keranjang Belanja">
            🛒
        </div>
        <a href="{{ route('profile') }}" style="display:flex;align-items:center;gap:8px;text-decoration:none;color:#2F4F2F">
            <img src="{{ asset('images_afterlogin/Profile.png') }}" class="avatar" alt="Avatar"
                style="width:32px;height:32px;border-radius:50%;border:2px solid #7DBB4A;">
            <span style="font-weight:500;">Balakurawa</span>
    </a>
    </div>
</header>

<!-- MAIN CONTENT -->
<div class="content">
    <div class="card">
        <h1>Tentang Kami</h1>
        <p class="subtitle">
            "Kami menyediakan buah segar berkualitas langsung dari petani dengan pelayanan yang terbaik."
        </p>
        
        <div class="images">
            <img src="{{ asset('images_tentang/rectangle-37.png') }}" alt="Kebun Melon">
            <img src="{{ asset('images_tentang/rectangle-39.png') }}" class="melon" alt="Melon Golden Aroma">
            <img src="{{ asset('images_tentang/rectangle-38.png') }}" alt="Panen Melon">
        </div>

        <h2>Raden Farm</h2>

        <div class="text">
            <p>
                Kelompok Tani Raden berdiri di Kelurahan Pabuaran, Kecamatan Purwokerto Utara, Kabupaten Banyumas,
                sebagai wadah bagi para petani yang memiliki semangat untuk meningkatkan produktivitas dan kualitas
                hasil pertanian hortikultura. Kelompok ini didirikan sekitar tahun 2020-an oleh sekelompok petani muda dan praktisi pertanian
                modern dengan dukungan dari Dinas Pertanian Kabupaten Banyumas, dan saat ini diketuai oleh Bapak
                Mugiarsos. Program screen house hortikultura yang diperoleh melalui anggaran APBD Kabupaten Banyumas menjadi
                bukti apresiasi atas konsistensi dan keberhasilan kelompok ini dalam mengembangkan komoditas buah
                unggulan serta memperkuat posisi pertanian modern di Purwokerto Utara.
            </p>
        </div>
    </div>
</div>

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

</body>
</html>