<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Alamat Pengiriman</title>
<style>
body{
    background:#F2F8D8;
    font-family:Segoe UI, sans-serif;
}
.card{
    width:420px;
    margin:60px auto;
    background:#F7FBDF;
    padding:30px;
    border-radius:18px;
}
.group{margin-bottom:14px;}
label{font-weight:600;font-size:14px;}
input,textarea{
    width:100%;
    padding:10px;
    margin-top:6px;
    border-radius:8px;
    border:1px solid #cbd5a7;
}
button{
    width:100%;
    background:#7DBB4A;
    color:white;
    padding:12px;
    border:none;
    border-radius:25px;
    font-weight:bold;
    cursor:pointer;
}
button:hover{background:#6aa83d;}
.error{color:red;font-size:13px;margin-bottom:10px;}
</style>
</head>

<body>

<div class="card">
<h3>Edit Alamat Pengiriman</h3>

@if ($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('alamat.update') }}">
@csrf

<div class="group">
    <label>Alamat</label>
    <input type="text" name="alamat" value="{{ Auth::user()->alamat }}">
</div>

<div class="group">
    <label>No. HP</label>
    <input type="text" name="no_hp" value="{{ Auth::user()->no_hp }}">
</div>

<div class="group">
    <label>Provinsi / Kota</label>
    <input type="text" name="provinsi_kota" value="{{ Auth::user()->provinsi_kota }}">
</div>

<div class="group">
    <label>Jalan</label>
    <input type="text" name="jalan" value="{{ Auth::user()->jalan }}">
</div>

<div class="group">
    <label>Detail</label>
    <textarea name="detail_alamat">{{ Auth::user()->detail_alamat }}</textarea>
</div>

<button type="submit">Simpan Alamat</button>
</form>

</div>
</body>
</html>
