<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | RADEN FARM</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef7d8;
        }

        .back {
            position: absolute;
            top: 30px;
            left: 30px;
        }

        .container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #4b6b4b;
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 14px;
            color: #6b7d6b;
            margin-bottom: 40px;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            width: 120px;
        }

        .logo h2 {
            margin: 10px 0 5px;
            color: #6a8f6a;
        }

        .logo p {
            font-size: 13px;
            color: #7f9b7f;
        }

        .card {
            background: white;
            padding: 45px;
            width: 325px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        label {
            font-size: 14px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .forgot {
            font-size: 13px;
            color: #3b82f6;
            text-decoration: none;
        }

        .check {
            font-size: 13px;
            color: #555;
            margin: 15px 0;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #9fb89f;
            border: none;
            color: white;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
        }

        .register {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }

        .register a {
            color: #3b82f6;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="back" onclick="history.back()">←</div>

<div class="container">
    <div class="title">SELAMAT DATANG</div>
    <div class="subtitle">
        SILAHKAN MEMASUKKAN NAMA PENGGUNA DAN KATA SANDI ANDA
    </div>

    <div class="logo">
        <img src="{{ asset('images_login/LogoRadenFarm.png') }}">
    </div>

    <div class="card">
    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan Email Anda" required>

        <label>Kata Sandi</label>
        <input type="password" name="password" placeholder="Masukkan Kata Sandi" required>

        @if(session('error'))
            <p style="color:red; font-size:13px; margin-bottom:10px;">
                {{ session('error') }}
            </p>
        @endif

        <div class="check">
            <input type="checkbox" required>
            saya membaca dan setuju dengan syarat & ketentuan
        </div>

        <button type="submit">Masuk</button>
    </form>


        <div class="register">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a> 
        </div>
    </div>
</div>

</body>
</html>
