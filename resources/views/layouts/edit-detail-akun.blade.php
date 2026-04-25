<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Detail Akun</title>

<style>
body{
    font-family:'Segoe UI',Arial;
    background:#F2F8D8;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}
.card{
    width:420px;
    background:#F7FBDF;
    padding:35px;
    border-radius:22px;
    box-shadow:0 15px 30px rgba(0,0,0,.15);
}
.group{margin-bottom:16px;}
label{font-weight:600;}
input,select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1.5px solid #C7D8A5;
}
button{
    width:100%;
    background:#9FC97A;
    border:none;
    padding:12px;
    border-radius:30px;
    font-weight:bold;
    color:white;
}
</style>
</head>

<body>

<div class="card">
<h3>Edit Detail Akun</h3>

@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

<form method="POST" action="{{ route('detail.update') }}">
@csrf

<div class="group">
    <label>Nama Depan</label>
    <input type="text" name="nama_depan"
           value="{{ Auth::user()->nama_depan }}" required>
</div>

<div class="group">
    <label>Nama Belakang</label>
    <input type="text" name="nama_belakang"
           value="{{ Auth::user()->nama_belakang }}" required>
</div>

<div class="group">
    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir"
           value="{{ Auth::user()->tanggal_lahir }}">
</div>

<div class="group">
    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin">
        <option value="">-- Pilih --</option>
        <option value="Laki Laki"
            {{ Auth::user()->jenis_kelamin=='Laki Laki'?'selected':'' }}>
            Laki-Laki
        </option>
        <option value="Perempuan"
            {{ Auth::user()->jenis_kelamin=='Perempuan'?'selected':'' }}>
            Perempuan
        </option>
    </select>
</div>

<button type="submit">Simpan</button>
</form>
</div>

</body>
</html>
