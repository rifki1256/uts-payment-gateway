<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Melon Golden Aroma</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#EFF6D8;
    color:#4A4A4A;
}

/* ================= NAVBAR ================= */
header {
    background: #CBE38B;
    height: 90px;
    padding: 0 70px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo img {
    height: 55px;
}

/* MENU */
nav {
    display: flex;
    align-items: center;
}

nav a {
    margin: 0 20px;
    font-size: 15px;
    font-weight: 500;
    color: #4E6B2E;
    text-decoration: none;
}

nav a:hover {
    text-decoration: underline;
}

/* KANAN */
.nav-right{
    display:flex;
    align-items:center;
    gap:16px;
}

.cart{
    width:40px;
    height:40px;
    background:#EAF4C4;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:18px;
    color:#4E6B2E;
}

.profile{
    display:flex;
    align-items:center;
    gap:8px;
    text-decoration:none;
    color:#4E6B2E;
    font-weight:500;
}

.profile img{
    width:36px;
    height:36px;
    border-radius:50%;
    object-fit:cover;
}

/* ================= MAIN ================= */
.container{
    max-width:1200px;
    margin:70px auto;
    display:flex;
    gap:60px;
}

/* IMAGE */
.image-box{
    background:#F6C77A;
    border-radius:30px;
    padding:40px;
    width:430px;
    text-align:center;
}

.image-box img{
    width:100%;
}

.free-text{
    margin-top:20px;
    font-size:14px;
    font-weight:600;
}

/* INFO */
.info-box{
    background:#F7FDE6;
    border-radius:30px;
    padding:40px;
    width:620px;
    box-shadow:0 15px 30px rgba(0,0,0,0.15);
}

.info-box h2{
    color:#5E7C2E;
    font-size:22px;
    margin-bottom:12px;
}

/* QTY */
.qty{
    background:#D6E9A8;
    display:inline-flex;
    align-items:center;
    border-radius:12px;
    margin:18px 0;
}

.qty button{
    background:none;
    border:none;
    padding:8px 18px;
    font-size:18px;
    font-weight:600;
    cursor:pointer;
}

.qty span{
    padding:0 14px;
    font-weight:600;
}

/* TEXT */
.info-box p{
    font-size:14px;
    line-height:1.9;
}

.info-box ul{
    margin-top:15px;
    padding-left:20px;
    font-size:14px;
}

.info-box li{
    margin-bottom:8px;
}

/* BUTTON */
.buttons{
    margin-top:30px;
    display:flex;
    gap:18px;
}

.btn-cart{
    background:#FF9A4D;
    color:#fff;
    border:none;
    padding:12px 26px;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
}

.btn-order{
    background:#7DB642;
    color:#fff;
    border:none;
    padding:12px 30px;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
}

.btn-cart:hover,
.btn-order:hover{
    transform:translateY(-2px);
    opacity:0.9;
}

/* ================= FOOTER ================= */
footer{
    background:#CBE38B;
    padding:50px 70px;
    margin-top:80px;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:40px;
}

footer h4{
    font-size:15px;
    margin-bottom:10px;
}

footer p{
    font-size:14px;
    line-height:1.7;
}

.copyright{
    text-align:center;
    margin-top:35px;
    font-size:13px;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<header>
    <div class="logo">
        <img src="{{ asset('images_afterlogin/Logo.png') }}" alt="Logo Raden Farm">
    </div>

    <nav>
        <a href="{{ route('afterlogin') }}">Halaman Utama</a>
        <a href="{{ route('afterlogin.tentang') }}">Tentang Kami</a>
        <a href="{{ route('hubungi.kami') }}"> Hubungi Kami</a>
        <a href="{{ route('riwayat.pesanan') }}">Riwayat Pesanan</a>
    </nav>

    <div class="nav-right">
        <div class="cart-icon">
            🛒
        </div>

        <a href="{{ route('profile') }}" class="profile">
            <img src="{{ asset('images_afterlogin/Profile.png') }}">
            <span>Balakurawa</span>
        </a>
    </div>
</header>

<!-- ================= MAIN ================= -->
<main class="container">
    <div class="image-box">
        <img src="{{ asset('images_app/MelonProduk.png') }}">
        <div class="free-text">
            🚚 GRATIS BIAYA PENGIRIMAN, JIKA PENGAMBILAN DI TOKO
        </div>
    </div>

    <div class="info-box">
        <h2>🍈 Melon Golden Aroma – Segar Panen</h2>

        <div class="qty">
            <button>-</button>
            <span>1</span>
            <button>+</button>
        </div>

        <p>
            Melon Golden Aroma adalah melon premium dengan rasa manis alami dan aroma harum khas.
            Daging buah oranye cerah, juicy, dan menyegarkan.
        </p>

        <ul>
            <li>Rasa manis alami & aroma harum khas</li>
            <li>Daging buah tebal, juicy, dan segar</li>
            <li>Dipanen matang (fresh from farm)</li>
            <li>Disarankan pengiriman instant / same day</li>
        </ul>

        <div class="buttons">
            <a href="{{ route('keranjang') }}" class="btn-cart" title="Keranjang Belanja">
            🛒 
        </a>
        <a href="{{ route('checkout1') }}" class="btn-order" title="Pesan Sekarang">
            <button class="btn-order">Pesan Sekarang</button>
        </a>
        </div>
    </div>
</main>

<!-- ================= FOOTER ================= -->
<footer>
    <div class="footer-grid">
        <div>
            <h4>Raden Farm</h4>
            <p>Rasakan sensasi melon yang bikin hidup kamu lebih bahagia</p>
        </div>

        <div>
            <h4>Layanan</h4>
            <p>Tiket Satuan</p>
            <p>Pengemasan Premium</p>
            <p>Konsultasi Kualitas</p>
        </div>

        <div>
            <h4>Kontak</h4>
            <p>WhatsApp</p>
            <p>081262593277</p>
        </div>

        <div>
            <h4>Alamat</h4>
            <p>Penjuakan Kelompok Tani Raden<br>Banyumas, Jawa Tengah</p>
        </div>
    </div>

    <div class="copyright">
        © RadenFarm Seluruh Hak Cipta Dilindungi Undang-Undang
    </div>
</footer>

</body>
</html>
