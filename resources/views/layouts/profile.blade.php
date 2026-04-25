<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Akun</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Segoe UI', Arial, sans-serif;
            background:#F2F8D8;
            color:#2F4F2F;
        }

        /* ================= NAVBAR ================= */
        .navbar{
            background:#BADE8B;
            padding:14px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 3px 10px rgba(0,0,0,.1);
        }

        .menu a{
            margin:0 14px;
            text-decoration:none;
            color:#2F4F2F;
            font-weight:500;
            position:relative;
        }

        .menu a::after{
            content:'';
            position:absolute;
            left:0;
            bottom:-6px;
            width:0;
            height:2px;
            background:#6AA83D;
            transition:.3s;
        }

        .menu a:hover::after{
            width:100%;
        }

        .nav-right{
            display:flex;
            align-items:center;
            gap:18px;
        }

        .cart{
            font-size:18px;
            text-decoration:none;
        }

        .nav-profile{
            display:flex;
            align-items:center;
            gap:8px;
            text-decoration:none;
            color:#2f4f1f;
            font-weight:600;
        }

        .nav-profile img{
            width:34px;
            height:34px;
            border-radius:50%;
            object-fit:cover;
            border:2px solid #8bc34a;
            transition:0.3s;
        }

        .nav-profile:hover img{
            transform:scale(1.08);
            box-shadow:0 4px 10px rgba(0,0,0,0.15);
        }


        /* ================= LAYOUT ================= */
        .container{
            padding:40px;
            display:grid;
            grid-template-columns:1fr 2fr 1fr;
            gap:30px;
        }

        .card{
            background:#F7FBDF;
            padding:25px;
            border-radius:18px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
            position:relative;
            transition:.3s;
        }

        .card:hover{
            transform:translateY(-4px);
        }

        .edit{
            position:absolute;
            top:18px;
            right:18px;
            width:32px;
            height:32px;
            border-radius:50%;
            background:#EAF4C7;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            font-size:14px;
        }

        /* ================= LEFT ================= */
        .profile-box img{
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            display:block;
            margin:10px auto;
            border:4px solid #7DBB4A;
        }

        .profile-box h3{
            text-align:center;
            margin-top:10px;
        }

        .left-column .card{
            margin-bottom:20px;
        }

        .account-info{
            margin-top:10px;
            font-size:14px;
            line-height:1.8;
        }

        .logout{
            margin-top:20px;
            width:100%;
            background:#FF8C42;
            color:white;
            border:none;
            padding:10px;
            border-radius:25px;
            cursor:pointer;
            font-weight:bold;
        }

        .logout:hover{
            background:#E67832;
        }

        /* ================= TABLE ================= */
        table{
            width:100%;
            font-size:14.5px;
        }

        td{
            padding:8px 0;
            vertical-align:top;
        }

        td:first-child{
            font-weight:600;
            width:40%;
        }

        /* ================= PAYMENT ================= */
        .method{
            font-size:14px;
            margin-bottom:12px;
            font-weight:600;
        }

        .cash-box,
        .qr-box{
            background:white;
            padding:18px;
            border-radius:14px;
            display:flex;
            justify-content:center;
            margin-bottom:15px;
        }

        .cash-box img{ width:120px; }
        .qr-box img{ width:140px; }

        .scan{
            text-align:center;
            font-weight:bold;
            margin-bottom:10px;
            color:#6AA83D;
        }

        /* ================= RESPONSIVE ================= */
        @media(max-width:1100px){
            .container{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <strong>RADEN FARM</strong>
    <div class="menu">
        <a href="{{ route('afterlogin') }}">Halaman Utama</a>
        <a href="{{ route('afterlogin.tentang') }}">Tentang Kami</a>
        <a href="{{ route('hubungi.kami') }}"> Hubungi Kami</a>
        <a href="{{ route('riwayat.pesanan') }}">Riwayat Pesanan</a>
    </div>
    <div class="nav-right">
        <a href="#" class="cart">🛒</a>
        <a href="{{ route('profile') }}" class="nav-profile">
            <img src="{{ asset('images_profile/Rectangle-52.png') }}">
            <span>Balakurawa</span>
        </a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">

    <!-- LEFT -->
<div class="left-column">
    <div class="card profile-box">
        <a href="{{ route('profil.edit') }}" class="edit">✎</a>
        
<img src="{{ asset('images_profil/' . (Auth::user()->foto ?? 'default.png')) }}" alt="Foto Profil">
<h3>{{ Auth::user()->nama_pelanggan }}</h3>



    </div>

    <div class="card">
        <a href="{{ route('akun.edit') }}" class="edit">✎</a>
        <strong>Akun Anda</strong>
        <div class="account-info">
            📧 {{ Auth::user()->email }}<br>
            🔑 ********
        </div>

    <form method="POST" action="{{ route('logout') }}">
@csrf
    <button class="logout">Logout</button>
    </form>

    </div>
</div>


    <!-- CENTER -->
    <div>
        <div class="card">
            <a href="{{ route('detail.edit') }}" class="edit">✎</a>
            <h3>Detail Akun</h3>
            <table>
                <tr>
                <td>Nama Depan</td>
                <td>{{ Auth::user()->nama_depan }}</td>
                </tr>
                <tr>
                <td>Nama Belakang</td>
                <td>{{ Auth::user()->nama_belakang }}</td>
                </tr>
                <tr>
                <td>Tanggal Lahir</td>
                <td>{{ Auth::user()->tanggal_lahir }}</td>
                </tr>
                <tr>
                <td>Jenis Kelamin</td>
                <td>{{ Auth::user()->jenis_kelamin }}</td>
                </tr>
            </table>
        </div>

        <br>

        <div class="card">
    <a href="{{ route('alamat.edit') }}" class="edit">✎</a>
    <h3>Alamat Pengiriman</h3>

    <table>
        <tr>
            <td>Alamat</td>
            <td>{{ Auth::user()->alamat ?? '-' }}</td>
        </tr>
        <tr>
            <td>No. Telepon</td>
            <td>{{ Auth::user()->no_hp ?? '-' }}</td>
        </tr>
        <tr>
            <td>Provinsi / Kota</td>
            <td>{{ Auth::user()->provinsi_kota ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jalan</td>
            <td>{{ Auth::user()->jalan ?? '-' }}</td>
        </tr>
        <tr>
            <td>Detail</td>
            <td>{{ Auth::user()->detail_alamat ?? '-' }}</td>
        </tr>
    </table>
</div>

    </div>

    <!-- RIGHT -->
    <div>
        <div class="card">
            <h3>Metode Pembayaran</h3>

            <p class="method">Tunai – Cek Dulu</p>

            <div class="cash-box">
                <img src="{{ asset('images_profile/Rectangle-56.png') }}">
            </div>

            <div class="scan">SCAN ME</div>

            <div class="qr-box">
                <img src="{{ asset('images_profile/Rectangle-54.png') }}">
            </div>
        </div>
    </div>

</div>

</body>
</html>
