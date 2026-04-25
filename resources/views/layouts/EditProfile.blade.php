<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>

    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{
            font-family:'Segoe UI',Arial,sans-serif;
            background:#F2F8D8;
            color:#2F4F2F;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .back{
            position:absolute;
            top:30px;
            left:40px;
            width:42px;
            height:42px;
            border-radius:50%;
            background:#EAF4C7;
            display:flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            color:#2F4F2F;
            font-size:18px;
            box-shadow:0 4px 10px rgba(0,0,0,.12);
        }
        .card{
            width:420px;
            background:#F7FBDF;
            padding:40px;
            border-radius:22px;
            box-shadow:0 15px 30px rgba(0,0,0,.15);
            text-align:center;
        }
        .logo img{width:180px;}
        h3{margin:20px 0 10px;}
        .desc{font-size:14px;margin-bottom:25px;}
        .group{text-align:left;margin-bottom:18px;}
        label{font-weight:600;font-size:14px;}
        input{
            width:100%;
            margin-top:6px;
            padding:12px;
            border-radius:10px;
            border:1.5px solid #C7D8A5;
        }
        button{
            margin-top:10px;
            width:100%;
            background:#9FC97A;
            border:none;
            color:white;
            padding:12px;
            border-radius:30px;
            font-weight:bold;
            cursor:pointer;
        }
        button:hover{background:#7DBB4A;}
        .note{font-size:12px;margin-top:15px;color:#6B8E23;}
        .error{color:red;font-size:13px;margin-bottom:10px;}
    </style>
</head>

<body>

<a href="{{ route('profile') }}" class="back">←</a>

<div class="card">
    <h3>Edit Profil</h3>

    <div class="logo">
        <img src="{{ asset('images_login/LogoRadenFarm.png') }}">
    </div>

    <p class="desc">Perbarui nama dan foto profil Anda</p>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
@csrf

<div class="group">
    <label>Nama Lengkap</label>
    <input type="text" name="nama_pelanggan"
           value="{{ Auth::user()->nama_pelanggan }}" required>
</div>

<div class="group">
    <label>Foto Profil</label>
    <input type="file" name="foto" accept="image/*">
</div>

<button type="submit">Simpan Profil</button>
</form>


    <div class="note">
        Format foto: JPG, PNG, JPEG (maks 2MB)
    </div>
</div>

</body>
</html>
