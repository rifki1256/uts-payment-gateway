<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raden Farm - Hubungi Kami</title>
    <style>
        /* RESET & BASE STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F6F9E9;
            color: #2F4F2F;
            line-height: 1.6;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR (Tetap sama) */
        .navbar {
            height: 64px;
            background-color: #C5E08C;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 60px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
        }

        .navbar-left, .navbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-menu {
            display: flex;
            gap: 32px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .navbar-menu a {
            text-decoration: none;
            color: #2F4F2F;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 0;
            transition: all 0.3s;
        }

        .navbar-menu a:hover {
            color: #7DBB4A;
        }

        .navbar-menu a.active {
            font-weight: bold;
            border-bottom: 2px solid #2F4F2F;
        }

        .logo-img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            border-radius: 10px;
        }
        
        .logo-navbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo-footer {
            width: 28px;
            height: 28px;
            object-fit: contain;
            border-radius: 6px;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #7DBB4A;
        }

        .cart-icon {
            font-size: 20px;
            margin-right: 8px;
            position: relative;
            cursor: pointer;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #FF6B6B;
            color: white;
            font-size: 11px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            padding: 40px 60px;
        }

        /* CHAT CONTAINER */
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* CHAT HEADER */
        .chat-header {
            background: linear-gradient(135deg, #C5E08C, #A8D16C);
            padding: 25px 30px;
            color: #2F4F2F;
        }

        .chat-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .chat-header p {
            color: #2F4F2F;
            opacity: 0.9;
            font-size: 15px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(47, 79, 47, 0.2);
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .admin-status {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background-color: #4CAF50;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        /* CHAT BODY */
        .chat-body {
            padding: 30px;
            max-height: 500px;
            overflow-y: auto;
        }

        /* FAQ QUESTIONS */
        .faq-section {
            margin-bottom: 30px;
        }

        .faq-title {
            font-size: 18px;
            color: #2F4F2F;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .faq-question {
            background: #F0F7D4;
            border: none;
            padding: 15px 20px;
            border-radius: 12px;
            width: 100%;
            text-align: left;
            font-size: 15px;
            color: #2F4F2F;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question:hover {
            background: #E1EEB8;
            transform: translateX(5px);
        }

        .faq-question .arrow {
            font-size: 12px;
            transition: transform 0.3s;
        }

        /* CHAT MESSAGES */
        .message {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        .message.user {
            align-items: flex-end;
        }

        .message.admin {
            align-items: flex-start;
        }

        .message-content {
            max-width: 70%;
            padding: 12px 18px;
            border-radius: 18px;
            position: relative;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .user .message-content {
            background: #C5E08C;
            color: #2F4F2F;
            border-bottom-right-radius: 5px;
        }

        .admin .message-content {
            background: #E8F4D3;
            color: #2F4F2F;
            border-bottom-left-radius: 5px;
        }

        .message-time {
            font-size: 11px;
            color: #888;
            margin-top: 5px;
            text-align: right;
        }

        .admin .message-time {
            text-align: left;
        }

        /* TYPING INDICATOR */
        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 10px 15px;
            background: #E8F4D3;
            border-radius: 18px;
            width: fit-content;
            margin-top: 10px;
            display: none;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background-color: #7DBB4A;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-8px); }
        }

        /* CUSTOM MESSAGE INPUT */
        .custom-message-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #E0E0E0;
        }

        .custom-message-title {
            font-size: 18px;
            color: #2F4F2F;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .message-input-group {
            display: flex;
            gap: 10px;
        }

        .message-input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #C5E08C;
            border-radius: 12px;
            font-size: 15px;
            color: #2F4F2F;
            background: #F9FDF0;
            resize: none;
            min-height: 60px;
            font-family: 'Arial', sans-serif;
        }

        .message-input:focus {
            outline: none;
            border-color: #7DBB4A;
            background: white;
        }

        .send-button {
            background: #7DBB4A;
            color: white;
            border: none;
            padding: 0 25px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 80px;
        }

        .send-button:hover {
            background: #6BA83A;
        }

        /* FOOTER (Tetap sama) */
        .footer {
            background-color: #EEF6DD;
            padding: 50px 60px 20px;
            border-top: 3px solid #C5E08C;
            margin-top: auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1.3fr;
            gap: 50px;
            margin-bottom: 30px;
        }

        .footer-column h4 {
            margin-bottom: 20px;
            font-size: 17px;
            color: #2F4F2F;
            position: relative;
            padding-bottom: 8px;
        }

        .footer-column h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: #7DBB4A;
        }

        .footer-column p {
            margin-bottom: 12px;
            font-size: 14.5px;
            color: #555;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }

        .footer-logo img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .footer-tagline {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-top: 10px;
        }

        .footer-bottom {
            border-top: 1px solid #C5D9A5;
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #666;
        }

        /* PROFILE LINK */
        .profile-link {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #2F4F2F;
            transition: color 0.3s;
        }

        .profile-link:hover {
            color: #7DBB4A;
        }

        .profile-name {
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar, .main-content, .footer {
                padding: 20px;
            }
            
            .navbar-menu {
                position: static;
                transform: none;
                margin: 15px 0;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .chat-body {
                padding: 20px;
                max-height: 400px;
            }
            
            .message-content {
                max-width: 85%;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="navbar-left">
            <div class="logo-navbar">
                <img src="images_afterlogin/Logo.png" alt="Logo Raden Farm" class="logo-img">
            </div>
        </div>

        <nav class="navbar-menu">
            <a href="{{ route('afterlogin') }}">Halaman Utama</a>
            <a href="{{ route('afterlogin.tentang') }}">Tentang Kami</a>
            <a href="">Hubungi Kami</a>
            <a href="{{ route('riwayat.pesanan1') }}">Riwayat Pesanan</a>
        </nav>

        <div class="navbar-right">
            <div class="index" onclick="location.href='keranjang.html'">
                <div class="cart-icon">
                    🛒
                </div>
            </div>
            <a href="profile.html" class="profile-link">
                <img src="images_afterlogin/Profile.png" class="avatar" alt="Avatar">
                <span class="profile-name">Balakurawa</span>
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="chat-container">
            <!-- CHAT HEADER -->
            <div class="chat-header">
                <h1>Hubungi Kami</h1>
                <p>Punya pertanyaan? Silakan pilih pertanyaan di bawah atau tulis pesan Anda</p>
                
                <div class="admin-info">
                    <img src="https://ui-avatars.com/api/?name=Kamil&background=C5E08C&color=2F4F2F" alt="Admin Kamil" class="admin-avatar">
                    <div>
                        <div style="font-weight: 600;">Kamil</div>
                        <div class="admin-status">
                            <span class="status-dot"></span>
                            <span>Online</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CHAT BODY -->
            <div class="chat-body" id="chatBody">
                <!-- Admin Welcome Message -->
                <div class="message admin">
                    <div class="message-content">
                        Hallo! Apakah kamu mempunyai pertanyaan?
                    </div>
                    <div class="message-time">10:00</div>
                </div>

                <!-- FAQ SECTION -->
                <div class="faq-section">
                    <div class="faq-title">Pertanyaan yang sering diajukan:</div>
                    
                    <button class="faq-question" onclick="askQuestion('Apakah ini ready stock?', 'stock')">
                        <span>Apakah ini ready stock?</span>
                        <span class="arrow">▼</span>
                    </button>
                    
                    <button class="faq-question" onclick="askQuestion('Kapan pesanan saya akan dikirim?', 'pengiriman')">
                        <span>Kapan pesanan saya akan dikirim?</span>
                        <span class="arrow">▼</span>
                    </button>
                    
                    <button class="faq-question" onclick="askQuestion('Berapa lama pengiriman pesanan saya?', 'lama_pengiriman')">
                        <span>Berapa lama pengiriman pesanan saya?</span>
                        <span class="arrow">▼</span>
                    </button>
                    
                    <button class="faq-question" onclick="askQuestion('Di mana posisi pesanan saya?', 'posisi')">
                        <span>Di mana posisi pesanan saya?</span>
                        <span class="arrow">▼</span>
                    </button>
                    
                    <button class="faq-question" onclick="askQuestion('Dari mana produk ini dikirim?', 'asal_pengiriman')">
                        <span>Dari mana produk ini dikirim?</span>
                        <span class="arrow">▼</span>
                    </button>
                </div>

                <!-- TYPING INDICATOR -->
                <div class="typing-indicator" id="typingIndicator">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>

            <!-- CUSTOM MESSAGE INPUT -->
            <div class="custom-message-section">
                <div class="custom-message-title">Tulis pesan Anda untuk Kamil</div>
                <div class="message-input-group">
                    <textarea 
                        class="message-input" 
                        id="customMessage"
                        placeholder="Ketik pesan Anda di sini..."
                    ></textarea>
                    <button class="send-button" onclick="sendCustomMessage()">
                        Kirim
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <!-- LOGO FOOTER -->
                <div class="footer-logo">
                    <img src="images_afterlogin/Logo.png" alt="Logo Raden Farm" class="logo-footer">
                </div>
                <p class="footer-tagline">Rasakan sensasi melon yang bikin hidup lebih bahagia.</p>
            </div>
            
            <div class="footer-column">
                <h4>Layanan</h4>
                <p>Tiket Satuan</p>
                <p>Pengemasan Premium</p>
                <p>Konsultasi Kualitas</p>
                <p>Kemitraan Toko Buah & Supermarket</p>
            </div>
            
            <div class="footer-column">
                <h4>Kontak</h4>
                <p>WhatsApp: 0815 6259 3277</p>
                <p>Telepon: (0281) 654321</p>
                <p>Email: info@radenfarm.com</p>
                <p>Instagram: @radenfarm_official</p>
            </div>
            
            <div class="footer-column">
                <h4>Alamat</h4>
                <p>Kelompok Tani Raden</p>
                <p>Jl. Raya Nasional No. 123</p>
                <p>Banyumas, Jawa Tengah</p>
                <p>Kode Pos: 53152</p>
            </div>
        </div>

        <div class="footer-bottom">
            ©RadenFarm Seluruh Hak Cipta Dilindungi Undang-Undang
        </div>
    </footer>

    <script>
        // Data jawaban untuk setiap pertanyaan
        const answers = {
            'stock': '✅ Ready stock semua produk tersedia.',
            'pengiriman': '📦 Pesanan masih dalam proses, mungkin 1-3 jam akan mulai dalam proses pengiriman.',
            'lama_pengiriman': '⏱️ Estimasi pengiriman: 1-2 hari kerja untuk area Jawa, 3-5 hari untuk luar Jawa.',
            'posisi': '📍 Untuk daerah Banyumas estimasi 1 hari.',
            'asal_pengiriman': '🚚 Produk dikirim dari gudang utama kami di Banyumas, Jawa Tengah.'
        };

        // Format waktu saat ini
        function getCurrentTime() {
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            return `${hours}:${minutes}`;
        }

        // Fungsi untuk mengirim pertanyaan FAQ
        function askQuestion(question, answerKey) {
            const chatBody = document.getElementById('chatBody');
            const typingIndicator = document.getElementById('typingIndicator');
            
            // Tambah pesan user
            const userMessage = document.createElement('div');
            userMessage.className = 'message user';
            userMessage.innerHTML = `
                <div class="message-content">${question}</div>
                <div class="message-time">${getCurrentTime()}</div>
            `;
            chatBody.appendChild(userMessage);
            
            // Tampilkan typing indicator
            typingIndicator.style.display = 'flex';
            
            // Scroll ke bawah
            chatBody.scrollTop = chatBody.scrollHeight;
            
            // Setelah 1.5 detik, tampilkan jawaban
            setTimeout(() => {
                typingIndicator.style.display = 'none';
                
                // Tambah pesan admin
                const adminMessage = document.createElement('div');
                adminMessage.className = 'message admin';
                adminMessage.innerHTML = `
                    <div class="message-content">${answers[answerKey]}</div>
                    <div class="message-time">${getCurrentTime()}</div>
                `;
                chatBody.appendChild(adminMessage);
                
                // Scroll ke bawah
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 1500);
        }

        // Fungsi untuk mengirim pesan custom
        function sendCustomMessage() {
            const messageInput = document.getElementById('customMessage');
            const message = messageInput.value.trim();
            
            if (!message) {
                alert('Silakan tulis pesan terlebih dahulu!');
                return;
            }
            
            const chatBody = document.getElementById('chatBody');
            const typingIndicator = document.getElementById('typingIndicator');
            
            // Tambah pesan user
            const userMessage = document.createElement('div');
            userMessage.className = 'message user';
            userMessage.innerHTML = `
                <div class="message-content">${message}</div>
                <div class="message-time">${getCurrentTime()}</div>
            `;
            chatBody.appendChild(userMessage);
            
            // Kosongkan input
            messageInput.value = '';
            
            // Tampilkan typing indicator
            typingIndicator.style.display = 'flex';
            
            // Scroll ke bawah
            chatBody.scrollTop = chatBody.scrollHeight;
            
            // Setelah 2 detik, tampilkan jawaban default
            setTimeout(() => {
                typingIndicator.style.display = 'none';
                
                // Tambah pesan admin
                const adminMessage = document.createElement('div');
                adminMessage.className = 'message admin';
                adminMessage.innerHTML = `
                    <div class="message-content">Terima kasih atas pesan Anda. Admin kami akan membalas segera via WhatsApp atau email. Biasanya dalam 1 jam kerja.</div>
                    <div class="message-time">${getCurrentTime()}</div>
                `;
                chatBody.appendChild(adminMessage);
                
                // Scroll ke bawah
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 2000);
        }

        // Enter untuk kirim pesan
        document.getElementById('customMessage').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendCustomMessage();
            }
        });

        // Animasi untuk tombol FAQ
        document.addEventListener('DOMContentLoaded', function() {
            const faqButtons = document.querySelectorAll('.faq-question');
            faqButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const arrow = this.querySelector('.arrow');
                    arrow.style.transform = arrow.style.transform === 'rotate(180deg)' ? 'rotate(0deg)' : 'rotate(180deg)';
                    
                    // Reset arrow di tombol lain
                    faqButtons.forEach(otherButton => {
                        if (otherButton !== button) {
                            otherButton.querySelector('.arrow').style.transform = 'rotate(0deg)';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>