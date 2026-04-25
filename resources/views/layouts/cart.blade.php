<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Saya</title>

<style>
:root{
    --green:#9bc93c;
    --green-soft:#c6e48b;
    --bg:#eef6d8;
    --text:#2f3e1f;
}
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Poppins', Arial, sans-serif;
    background:var(--bg);
    color:var(--text);
}

/* NAVBAR */
.navbar{
    background:var(--green-soft);
    padding:14px 50px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.nav-left img{height:42px}
.nav-menu a{
    margin:0 18px;
    text-decoration:none;
    color:var(--text);
    font-weight:500;
    position:relative;
}
.nav-menu a::after{
    content:"";
    position:absolute;
    left:0; bottom:-6px;
    width:0;
    height:2px;
    background:var(--green);
    transition:.3s;
}
.nav-menu a:hover::after{width:100%}
.nav-right{
    display:flex;
    align-items:center;
    gap:18px;
}
.cart-icon{
    width:38px;height:38px;border-radius:50%;
    background:#eaf3c5;
    display:flex;align-items:center;justify-content:center;
    cursor:pointer;
}
.user{
    display:flex;align-items:center;gap:8px;cursor:pointer;
}
.user img{
    width:36px;height:36px;border-radius:50%;
}

/* CONTENT */
.container{padding:50px 70px;}
h2{text-align:center;margin-bottom:45px}

.cart-header,.cart-item{
    display:grid;
    grid-template-columns:3fr 1fr 1fr 1fr .5fr;
    align-items:center;
}
.cart-header{
    font-weight:600;
    border-bottom:2px solid var(--green-soft);
    padding-bottom:15px;
}
.cart-item{
    padding:25px 0;
    border-bottom:1px solid var(--green-soft);
    transition:.3s;
}

/* PRODUK */
.product{
    display:flex;
    gap:20px;
    align-items:center;
}
.melon-box{
    width:110px;height:110px;
    background:#f6c97f;
    border-radius:18px;
    display:flex;
    justify-content:center;
    align-items:center;
}
.melon-box img{width:90px}

/* QTY */
.qty{
    background:var(--green);
    width:90px;
    display:flex;
    justify-content:space-between;
    padding:6px 10px;
    border-radius:6px;
    font-weight:600;
    color:white;
}
.qty span{cursor:pointer}

/* HAPUS */
.hapus{
    background:#ff6b6b;
    border:none;
    color:white;
    width:32px;height:32px;
    border-radius:50%;
    cursor:pointer;
    transition:.3s;
}
.hapus:hover{
    background:#ff4d4d;
    transform:scale(1.1);
}

/* TOTAL */
.total-box{
    margin-top:35px;
    display:flex;
    justify-content:flex-end;
    gap:40px;
    align-items:center;
}
.btn{
    background:var(--green);
    border:none;
    color:white;
    padding:12px 30px;
    border-radius:8px;
    cursor:pointer;
    transition:.3s;
}
.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(0,0,0,.15);
}

/* FOOTER */
footer{
    background:var(--green-soft);
    padding:45px 70px;
    margin-top:90px;
    display:grid;
    grid-template-columns:1.5fr 1fr 1fr 1fr;
    gap:40px;
}
footer img{width:70px}
.copyright{
    text-align:center;
    padding:15px;
    font-size:13px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <img src="{{ asset('images_cart/LogoRadenFarm.png') }}">
    </div>
    <div class="nav-menu">
        <a href="/after-login">Halaman utama</a>
        <a href="/after-login/tentang-kami">Tentang Kami</a>
        <a href="{{ route('hubungi.kami') }}"> Hubungi Kami</a>
        <a href="/riwayat-pesanan">Riwayat Pesanan</a>
    </div>
    <div class="nav-right">
        <div class="cart-icon" onclick="location.href='/keranjang'">🛒</div>
        <div class="user" onclick="location.href='/profile'">
            <img src="{{ asset('images_cart/Profile.png') }}">
            <span>Balakurawa</span>
        </div>
    </div>
</div>

<!-- CONTENT -->
<div class="container">
<h2>Keranjang Saya</h2>

<div class="cart-header">
    <div>Produk</div>
    <div>Harga</div>
    <div>Jumlah</div>
    <div>Total</div>
    <div>Aksi</div>
</div>

<div class="cart-item" id="item">
    <div class="product">
        <div class="melon-box">
            <img src="{{ asset('images_cart/Melon.png') }}">
        </div>
<a href="/melon-premium" style="text-decoration:none;color:inherit">
    <strong>Melon Golden Aroma</strong>
</a>

    </div>
    <div>35.000</div>
    <div class="qty">
        <span onclick="updateQty(-1)">−</span>
        <span id="qty">1</span>
        <span onclick="updateQty(1)">+</span>
    </div>
    <div id="totalItem">35.000</div>
    <button class="hapus" onclick="hapusItem()">✕</button>
</div>

<div class="total-box">
    <strong>Total Bayar: Rp <span id="grandTotal">35.000</span></strong>
    <button class="btn" onclick="location.href='/checkout2'">Pesan</button>
</div>
</div>

<!-- FOOTER -->
<footer>
    <div>
        <img src="{{ asset('images_cart/LogoRadenFarm.png') }}">
        <p>Rasakan sensasi melon yang bikin hidup kamu lebih bahagia</p>
    </div>
    <div>
        <strong>Layanan</strong>
        <p>Tiket Satuan</p>
        <p>Pengemasan Premium</p>
        <p>Konsultasi Kualitas</p>
    </div>
    <div>
        <strong>Kontak</strong>
        <p>081262593277</p>
    </div>
    <div>
        <strong>Alamat</strong>
        <p>Banyumas Jawa Tengah</p>
    </div>
</footer>

<div class="copyright">
©RadenFarm Seluruh Hak Cipta Dilindungi Undang-Undang
</div>

<script>
let qty = 1;
const price = 35000;

function updateQty(v){
    qty += v;
    if(qty < 1) qty = 1;
    document.getElementById('qty').innerText = qty;
    document.getElementById('totalItem').innerText =
        (price * qty).toLocaleString('id-ID');
    document.getElementById('grandTotal').innerText =
        (price * qty).toLocaleString('id-ID');
}
function hapusItem(){
    const item = document.getElementById('item');
    item.style.opacity = '0';
    setTimeout(()=>{
        item.remove();
        document.getElementById('grandTotal').innerText = '0';
    },300);
}
</script>

</body>
</html>
