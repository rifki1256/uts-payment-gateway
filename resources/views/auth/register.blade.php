<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | RADEN FARM</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background-color: #EEF6DD;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 380px;
            text-align: center;
        }

        .back {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 24px;
            cursor: pointer;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 5px;
            color: #2F4F2F;
        }

        p {
            font-size: 13px;
            color: #6B8E6B;
            margin-bottom: 30px;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            width: 90px;
        }

        .card {
            background: #fff;
            padding: 45px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            text-align: left;
        }

        label {
            font-size: 13px;
            color: #2F4F2F;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .terms {
            display: flex;
            align-items: center;
            font-size: 13px;
            margin-bottom: 20px;
            color: #556B55;
        }

        .terms input {
            margin-right: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #BFC7B0;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            color: #fff;
            cursor: not-allowed;
        }

        button.active {
            background: #5F7C5F;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="back" onclick="history.back()">←</div>

<div class="container">
    <h1>SELAMAT DATANG</h1>
    <p>SILAHKAN MENDAFTAR JIKA TIDAK MEMPUNYAI AKUN</p>

    <div class="logo">
        <img src="{{ asset('images_register/LogoRadenFarm.png') }}" alt="RADEN FARM">
    </div>

    <form class="card" method="POST" action="{{ route('register') }}">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name" placeholder="Masukkan Nama lengkap Anda" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan Email" required>

        <label>Kata Sandi</label>
        <input type="password" name="password" placeholder="Masukkan Kata Sandi" required>

        <div class="terms">
            <input type="checkbox" id="terms" name="terms" onchange="toggleBtn()">
            <label for="terms">saya membaca dan setuju dengan syarat & ketentuan</label>
        </div>

        <button id="btn" type="submit" disabled>Daftar</button>
    </form>
</div>

<script>
    function toggleBtn() {
        const btn = document.getElementById('btn');
        const terms = document.getElementById('terms');

        if (terms.checked) {
            btn.classList.add('active');
            btn.disabled = false;
        } else {
            btn.classList.remove('active');
            btn.disabled = true;
        }
    }

    toggleBtn();
</script>

</body>
</html>