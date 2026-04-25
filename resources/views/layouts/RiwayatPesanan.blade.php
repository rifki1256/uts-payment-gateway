<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --primary: #8BC34A;
            --primary-dark: #7CB342;
            --bg: #F3F9E6;
            --text-dark: #333;
            --text-muted: #9E9E9E;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: var(--bg);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 20px 80px;
            text-align: center;
        }

        /* ===== STATUS TABS ===== */
        .status-tabs {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 80px;
            position: relative;
            flex-wrap: wrap;
        }

        .status-tabs span {
            position: relative;
            padding-bottom: 8px;
            font-size: 16px;
            color: var(--text-muted);
            cursor: pointer;
            transition: 0.3s;
        }

        .status-tabs span::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--primary);
            border-radius: 10px;
            transition: 0.3s;
        }

        .status-tabs span:hover {
            color: var(--text-dark);
        }

        .status-tabs span:hover::after {
            width: 100%;
        }

        .status-tabs .active {
            color: var(--text-dark);
            font-weight: 600;
        }

        .status-tabs .active::after {
            width: 100%;
        }

        /* ===== CONTENT ===== */
        .title {
            font-size: 30px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .subtitle {
            font-size: 24px;
            color: var(--text-muted);
            margin-bottom: 40px;
        }

        .illustration {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .illustration img {
            width: 240px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
            100% { transform: translateY(0); }
        }

        .cta-text {
            font-size: 16px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        /* ===== BUTTON ===== */
        .btn {
            display: inline-block;
            padding: 14px 36px;
            border-radius: 40px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(139, 195, 74, 0.35);
            transition: 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.25);
            transition: 0.4s;
        }

        .btn:hover::after {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(139, 195, 74, 0.45);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .status-tabs {
                gap: 20px;
                font-size: 14px;
            }

            .illustration img {
                width: 200px;
            }

            .title {
                font-size: 26px;
            }

            .subtitle {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- STATUS PESANAN -->
    <div class="status-tabs">
        <span class="active">Pesanan diproses</span>
        <span>Pesanan dikirim</span>
        <span>Pesanan selesai</span>
        <span>Pesanan di batalkan</span>
    </div>

    <!-- KONTEN -->
    <div class="title">Pengiriman</div>
    <div class="subtitle">Belum ada pengiriman</div>

    <div class="illustration">
        <img src="{{ asset('images_riwayatpesanan/Kurir.png') }}" alt="Kurir">
    </div>

    <div class="cta-text">Pesan Sekarang!</div>

    <a href="{{ route('afterlogin') }}" class="btn">Temukan produk Kami</a>

</div>

</body>
</html>
