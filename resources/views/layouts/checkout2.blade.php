<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Selesaikan Pesanan</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#eef7dc;
}
.container{
    display:flex;
    min-height:100vh;
}

/* LEFT */
.left{
    width:55%;
    padding:30px 40px;
}
h2,h3{margin-top:0;color:#2f5e1b}

/* ADDRESS */
.address{
    background:#f3fbe3;
    border-radius:16px;
    padding:18px;
    display:flex;
    gap:14px;
    align-items:flex-start;
    margin-bottom:25px;
}
.address img{
    width:26px;
}
.address-content{
    flex:1;
}
.address-content strong{
    display:block;
}
.edit-address{
    font-size:13px;
    color:#ff6b35;
    text-decoration:none;
    font-weight:600;
}

/* SHIPPING */
.shipping-option{
    background:#f6fde9;
    border-radius:16px;
    padding:18px;
    margin-bottom:15px;
    border:2px solid transparent;
    cursor:pointer;
    transition:.25s;
    position:relative;
}
.shipping-option.active{
    border-color:#8ecf3f;
    background:#e9f8cc;
}
.bullet{
    width:18px;height:18px;
    border:2px solid #8ecf3f;
    border-radius:50%;
    position:absolute;
    right:18px;top:18px;
}
.shipping-option.active .bullet,
.payment-option.active .bullet{
    background:#8ecf3f;
}

/* TIME */
.time-list{
    display:flex;
    gap:10px;
    margin-top:14px;
    flex-wrap:wrap;
}
.time{
    padding:8px 14px;
    border-radius:20px;
    border:1px solid #9ad14b;
    background:white;
    cursor:pointer;
    font-size:13px;
}
.time.active{
    background:#9ad14b;
    color:white;
}

/* PAYMENT */
.payment-option{
    background:#f6fde9;
    border-radius:16px;
    padding:18px;
    margin-bottom:15px;
    display:flex;
    align-items:center;
    gap:15px;
    border:2px solid transparent;
    cursor:pointer;
    transition:.25s;
    position:relative;
}
.payment-option.active{
    border-color:#8ecf3f;
    background:#e9f8cc;
}
.payment-option img{
    width:60px;
}

/* QRIS */
.qris-box{
    margin-top:15px;
    background:#f6fde9;
    border-radius:20px;
    padding:25px;
    text-align:center;
    display:none;
}
.qris-box img{
    width:200px;
    margin:15px 0;
}
.confirm-btn{
    display:inline-block;
    margin-top:10px;
    background:#9ad14b;
    color:white;
    padding:12px 30px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
}

/* BACK */
.back-btn{
    display:inline-block;
    margin-top:25px;
    color:#ff6b35;
    text-decoration:none;
    font-weight:600;
}

/* RIGHT */
.right{
    width:45%;
    padding:30px;
    background:#bfe08a;
}
.product{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:25px;
}
.product img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:16px;
    background:#f4c45c;
    padding:10px;
}
.summary-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
}
.total{
    font-size:22px;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">

<!-- LEFT -->
<div class="left">
<h2>Selesaikan Pesanan</h2>

<div class="address">
    <img src="{{ asset('images_checkout1/Lokasi.png') }}">
    <div class="address-content">
        <strong>Dikirim ke</strong>
        Balakurawa (089786868776)<br>
        Jl. DI Panjaitan No.128, Depan Telkom,<br>
        Karangreja, Purwokerto Kidul,<br>
        Kabupaten Banyumas, Jawa Tengah 53147
        <br><br>
        <a href="{{ route('profile') }}" class="edit-address">
            Ubah alamat
        </a>
    </div>
</div>

<h3>Pilih metode pengiriman</h3>

<div class="shipping-option active" onclick="pickup()">
    <div class="bullet"></div>
    <strong>Pengambilan di Toko — Gratis</strong>
    <div class="time-list">
        <div class="time active">09.00 - 10.00</div>
        <div class="time">10.00 - 11.00</div>
        <div class="time">13.00 - 14.00</div>
        <div class="time">15.00 - 16.00</div>
    </div>
</div>

<div class="shipping-option" onclick="delivery()">
    <div class="bullet"></div>
    <strong>Pengiriman Standar — Rp 7.000</strong>
</div>

<h3>Pilih metode pembayaran</h3>

<div class="payment-option" onclick="qris()">
    <div class="bullet"></div>
    <img src="{{ asset('images_checkout1/QRIS.png') }}">
    <strong>QRIS</strong>
</div>

<div class="qris-box" id="qrisBox">
    <h3>SCAN QRIS</h3>
    <p>Lakukan pembayaran</p>
    <img src="{{ asset('images_checkout1/QRIS.png') }}">
    <br>
    <a href="{{ route('checkout.success') }}" class="confirm-btn">
        Saya Sudah Bayar
    </a>
</div>

<div class="payment-option" onclick="tunai()">
    <div class="bullet"></div>
    <img src="{{ asset('images_checkout1/Tunai.png') }}">
    <strong>TUNAI CEK DULU</strong>
</div>

<a href="{{ url()->previous() }}" class="back-btn">
← Kembali ke halaman sebelumnya
</a>

</div>

<!-- RIGHT -->
<div class="right">
<h3>Detail Faktur</h3>

<div class="product">
    <img src="{{ asset('images_checkout1/Melon.png') }}">
    <div>
        <strong>Melon Golden Aroma®</strong><br>
        x1  
    </div>
</div>

<div class="summary-row">
    <span>Jumlah</span>
    <span>Rp 35.000</span>
</div>

<div class="summary-row">
    <span>Pengiriman</span>
    <span id="ongkir">Gratis</span>
</div>

<div class="summary-row total">
    <span>Total Bayar</span>
    <span id="total">Rp 35.000</span>
</div>
</div>

</div>

<script>
function pickup(){
    document.querySelectorAll('.shipping-option')[0].classList.add('active');
    document.querySelectorAll('.shipping-option')[1].classList.remove('active');
    document.getElementById('ongkir').innerText='Gratis';
    document.getElementById('total').innerText='Rp 35.000';
}
function delivery(){
    document.querySelectorAll('.shipping-option')[1].classList.add('active');
    document.querySelectorAll('.shipping-option')[0].classList.remove('active');
    document.getElementById('ongkir').innerText='Rp 7.000';
    document.getElementById('total').innerText='Rp 42.000';
}
function qris(){
    document.querySelectorAll('.payment-option')[0].classList.add('active');
    document.querySelectorAll('.payment-option')[1].classList.remove('active');
    document.getElementById('qrisBox').style.display='block';
}
function tunai(){
    document.querySelectorAll('.payment-option')[1].classList.add('active');
    document.querySelectorAll('.payment-option')[0].classList.remove('active');
    document.getElementById('qrisBox').style.display='none';
}
document.querySelectorAll('.time').forEach(t=>{
    t.onclick=()=>{
        document.querySelectorAll('.time').forEach(x=>x.classList.remove('active'));
        t.classList.add('active');
    }
});
</script>

</body>
</html>
