<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keunggulan Melon Golden Aroma</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #EEF6DD;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2F4F2F;
        }

        /* Back Button */
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 2px solid #2F4F2F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            background-color: transparent;
        }

        /* Card */
        .card {
            width: 80%;
            max-width: 720px;
            background-color: #F4F9E8;
            padding: 40px 45px;
            border-radius: 30px;
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.18);
        }

        .card h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
            font-weight: 600;
        }

        ul {
            padding-left: 22px;
            margin: 0;
        }

        li {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 16px;
        }

        @media (max-width: 600px) {
            .card {
                width: 90%;
                padding: 30px 25px;
            }

            .card h2 {
                font-size: 22px;
            }

            li {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

<div class="back-btn" onclick="history.back()">←</div>

<div class="card">
    <h2>Keunggulan Melon Golden Aroma :</h2>
    <ul>
        <li>
            Aroma khas yang kuat dan manis, memberikan pengalaman makan yang lebih
            menggugah selera dibandingkan melon biasa.
        </li>
        <li>
            Tekstur daging halus dan lembut, mudah dinikmati oleh semua usia.
        </li>
        <li>
            Warna kulit emas yang menarik, memberikan kesan premium dan mudah dikenali.
        </li>
        <li>
            Tahan simpan lebih lama, sehingga tidak cepat rusak dan ideal untuk
            distribusi jarak jauh.
        </li>
        <li>
            Ukuran seragam, memudahkan penanganan, pengemasan, serta tampilan yang
            lebih profesional di rak penjualan.
        </li>
    </ul>
</div>

</body>
</html>