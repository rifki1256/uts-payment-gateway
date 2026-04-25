<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Raden Farm</title>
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
            min-height: 100vh;
            padding: 20px;
        }

        /* BACK BUTTON */
        .back-button {
            margin-bottom: 20px;
        }

        .back-button a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #2F4F2F;
            font-weight: 500;
            padding: 8px 16px;
            background-color: #E8F4D3;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .back-button a:hover {
            background-color: #D4E8A8;
        }

        /* MAIN CONTENT */
        .main-content {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        /* PAGE TITLE */
        .page-title {
            font-size: 24px;
            margin-bottom: 30px;
            color: #2F4F2F;
            text-align: center;
            font-weight: bold;
        }

        /* STATUS MENU */
        .status-menu {
            display: flex;
            justify-content: space-between;
            background-color: #F0F7E1;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 30px;
            overflow-x: auto;
        }

        .status-item {
            flex: 1;
            text-align: center;
            padding: 12px 10px;
            color: #666;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border-radius: 8px;
            white-space: nowrap;
            margin: 0 5px;
        }

        .status-item.active {
            background-color: #7DBB4A;
            color: white;
            font-weight: bold;
        }

        .status-item.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background-color: #F0F0F0;
        }

        .status-item:hover:not(.active):not(.disabled) {
            background-color: #E8F4D3;
        }

        /* STATUS BADGE */
        .status-badge {
            text-align: center;
            font-size: 20px;
            margin: 30px 0;
            font-weight: bold;
            color: #2F4F2F;
        }

        /* ORDER TABLE */
        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }

        .order-table th {
            padding: 15px;
            text-align: left;
            font-weight: bold;
            color: #2F4F2F;
            font-size: 14px;
            border-bottom: 2px solid #C5E08C;
            background-color: #F9FFF0;
        }

        .order-table td {
            padding: 15px;
            font-size: 14px;
            color: #444;
            border-bottom: 1px solid #E8F4D3;
        }

        .order-table tr:last-child td {
            border-bottom: none;
        }

        /* PRODUCT CELL WITH IMAGE */
        .product-cell {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .product-image-link {
            display: block;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .product-image-link:hover {
            transform: scale(1.05);
        }

        .product-thumbnail {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #C5E08C;
            cursor: pointer;
        }

        .product-info {
            flex: 1;
        }

        .product-name {
            font-weight: bold;
            color: #2F4F2F;
            font-size: 15px;
            margin-bottom: 5px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .product-name:hover {
            color: #7DBB4A;
        }

        .product-variant {
            font-size: 12px;
            color: #666;
            background-color: #F0F7E1;
            padding: 3px 10px;
            border-radius: 15px;
            display: inline-block;
        }

        .price {
            font-weight: bold;
            color: #2F4F2F;
            font-size: 15px;
        }

        .quantity {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background-color: #E8F4D3;
            border-radius: 8px;
            font-weight: bold;
            color: #2F4F2F;
            font-size: 14px;
        }

        .delivery-method {
            background-color: #E3F2FD;
            padding: 6px 12px;
            border-radius: 15px;
            color: #1565C0;
            font-weight: 500;
            display: inline-block;
            font-size: 13px;
        }

        .time-slot {
            background-color: #F3E5F5;
            padding: 6px 12px;
            border-radius: 15px;
            color: #7B1FA2;
            font-weight: 500;
            display: inline-block;
            font-size: 13px;
        }

        .status-text {
            background-color: #FFF3E0;
            padding: 6px 12px;
            border-radius: 15px;
            color: #FF9800;
            font-weight: 500;
            display: inline-block;
            font-size: 13px;
            max-width: 200px;
            line-height: 1.4;
        }

        .total-price {
            font-size: 16px;
            font-weight: bold;
            color: #2F4F2F;
        }

        /* INSTRUCTION TEXT */
        .instruction-text {
            font-size: 14px;
            color: #555;
            margin: 25px 0;
            line-height: 1.5;
            text-align: center;
        }

        /* HORIZONTAL LINE */
        .horizontal-line {
            height: 1px;
            background-color: #C5E08C;
            margin: 30px 0;
            border: none;
        }

        /* ACTION BUTTONS */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-secondary {
            padding: 12px 24px;
            background-color: #FFE0B2;
            border: none;
            color: #E65100;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
            min-width: 160px;
        }

        .btn-secondary:hover {
            background-color: #FFCC80;
        }

        .btn-primary {
            padding: 12px 24px;
            background-color: #7DBB4A;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
            min-width: 160px;
        }

        .btn-primary:hover {
            background-color: #6AA83D;
        }

        /* UPLOAD PROOF MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-content {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        .modal-title {
            font-size: 22px;
            color: #2F4F2F;
            margin-bottom: 15px;
        }

        .modal-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .modal-tagline {
            font-size: 12px;
            color: #888;
            margin-top: 15px;
            font-style: italic;
        }

        /* UPLOAD AREA */
        .upload-area {
            border: 2px dashed #7DBB4A;
            border-radius: 10px;
            padding: 30px 15px;
            margin: 15px 0;
            background-color: #F9FFF0;
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-area:hover {
            background-color: #F0F7E1;
            border-color: #6AA83D;
        }

        .upload-icon {
            font-size: 36px;
            color: #7DBB4A;
            margin-bottom: 10px;
        }

        .upload-text {
            font-size: 14px;
            color: #2F4F2F;
            margin-bottom: 8px;
        }

        .upload-hint {
            font-size: 12px;
            color: #666;
        }

        #fileInput {
            display: none;
        }

        .preview-container {
            margin-top: 15px;
            display: none;
        }

        .preview-image {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid #7DBB4A;
        }

        /* COMPLETION MESSAGE */
        .completion-message {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
            text-align: center;
            display: none;
        }

        .completion-title {
            font-size: 22px;
            color: #2F4F2F;
            margin-bottom: 15px;
        }

        .completion-text {
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            color: #888;
            font-style: italic;
            padding: 20px;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .status-menu {
                overflow-x: auto;
                padding: 8px;
            }
            
            .status-item {
                font-size: 12px;
                padding: 8px 6px;
                min-width: 120px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn-secondary, .btn-primary {
                width: 100%;
                min-width: auto;
            }
            
            .order-table {
                display: block;
                overflow-x: auto;
            }
            
            .order-table th, .order-table td {
                padding: 10px 8px;
                font-size: 13px;
            }
            
            .status-text {
                font-size: 12px;
                padding: 4px 8px;
            }
            
            .product-thumbnail {
                width: 50px;
                height: 50px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }
            
            .status-badge {
                font-size: 18px;
            }
            
            .modal-content {
                padding: 20px 15px;
            }
            
            .modal-title {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

<!-- BACK BUTTON -->
<div class="back-button">
    <a href="{{ route('afterlogin1') }}">
        ← Kembali ke Halaman Utama
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <h1 class="page-title">Riwayat Pesanan</h1>
    
    <!-- STATUS MENU -->
    <div class="status-menu">
        <div class="status-item active" id="diprosesItem">Pesanan diproses</div>
        <div class="status-item" id="dikirimItem">Pesanan dikirim</div>
        <div class="status-item disabled" id="selesaiItem" title="Harap unggah bukti pengambilan terlebih dahulu">Pesanan selesai</div>
        <div class="status-item disabled" id="dibatalkanItem" title="Harap batalkan pesanan terlebih dahulu">Pesanan dibatalkan</div>
    </div>
    
    <!-- STATUS BADGE -->
    <div class="status-badge">Pesanan diproses</div>
    
    <!-- ORDER TABLE -->
    <table class="order-table" id="orderTable">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Metode Pengiriman</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <!-- Default row for "diproses" status -->
            <tr id="diprosesRow">
                <td>
                    <div class="product-cell">
                        <!-- Foto Melon yang bisa diklik -->
                        <a href="{{ route('rincian.pesanan') }}" class="product-image-link" title="Lihat rincian pesanan">
                            <img src="{{ asset('images_afterlogin/MelonProduk.png') }}" 
                                 alt="Melon Golden Aroma" 
                                 class="product-thumbnail">
                        </a>
                        <div class="product-info">
                            <a href="{{ route('rincian.pesanan') }}" class="product-name" title="Lihat rincian pesanan">
                                Melon Golden Aroma
                            </a>
                            <span class="product-variant">Premium Grade A</span>
                        </div>
                    </div>
                </td>
                <td class="price">Rp 35.000</td>
                <td>
                    <span class="quantity">1</span>
                </td>
                <td>
                    <span class="delivery-method">Pengambilan</span>
                </td>
                <td>
                    <span class="time-slot">09.00-10.00</span>
                </td>
                <td>
                    <span class="status-text">Pesanan sedang diproses dan menunggu pengambilan.</span>
                </td>
                <td class="total-price">Rp 35.000</td>
            </tr>
            
            <!-- Row for "dikirim" status (initially hidden) -->
            <tr id="dikirimRow" style="display: none;">
                <td colspan="7" class="empty-state">
                    Tidak ada informasi pesanan dikirim
                </td>
            </tr>
            
            <!-- Row for "selesai" status (initially hidden) -->
            <tr id="selesaiRow" style="display: none;">
                <td>
                    <div class="product-cell">
                        <!-- Foto Melon yang bisa diklik -->
                        <a href="{{ route('rincian.pesanan') }}" class="product-image-link" title="Lihat rincian pesanan">
                            <img src="{{ asset('images_afterlogin/MelonProduk.png') }}" 
                                 alt="Melon Golden Aroma" 
                                 class="product-thumbnail">
                        </a>
                        <div class="product-info">
                            <a href="{{ route('rincian.pesanan') }}" class="product-name" title="Lihat rincian pesanan">
                                Melon Golden Aroma
                            </a>
                            <span class="product-variant">Premium Grade A</span>
                        </div>
                    </div>
                </td>
                <td class="price">Rp 35.000</td>
                <td>
                    <span class="quantity">1</span>
                </td>
                <td>
                    <span class="delivery-method">Pengambilan</span>
                </td>
                <td>
                    <span class="time-slot">09.00-10.00</span>
                </td>
                <td>
                    <span class="status-text" style="background-color: #C8E6C9; color: #2E7D32;">Pesanan telah selesai dan diterima.</span>
                </td>
                <td class="total-price">Rp 35.000</td>
            </tr>
            
            <!-- Row for "dibatalkan" status (initially hidden) -->
            <tr id="dibatalkanRow" style="display: none;">
                <td>
                    <div class="product-cell">
                        <!-- Foto Melon yang bisa diklik -->
                        <a href="{{ route('rincian.pesanan') }}" class="product-image-link" title="Lihat rincian pesanan">
                            <img src="{{ asset('images_afterlogin/MelonProduk.png') }}"  
                                 class="product-thumbnail">
                        </a>
                        <div class="product-info">
                            <a href="{{ route('rincian.pesanan') }}" class="product-name" title="Lihat rincian pesanan">
                                Melon Golden Aroma
                            </a>
                        </div>
                    </div>
                </td>
                <td class="price">Rp 35.000</td>
                <td>
                    <span class="quantity">1</span>
                </td>
                <td>
                    <span class="delivery-method">Pengambilan</span>
                </td>
                <td>
                    <span class="time-slot">09.00-10.00</span>
                </td>
                <td>
                    <span class="status-text" style="background-color: #FFCDD2; color: #C62828;">Pesanan telah dibatalkan.</span>
                </td>
                <td class="total-price">Rp 35.000</td>
            </tr>
        </tbody>
    </table>
    
    <!-- INSTRUCTION TEXT -->
    <div class="instruction-text" id="instructionText">
        Pesanan dapat dibatalkan dengan melakukan pembatalan pesanan sebelum tanggal 18-12-2025. 
        Mohon kirimkan bukti pengambilan apabila melon sudah diambil.
    </div>
    
    <!-- HORIZONTAL LINE -->
    <hr class="horizontal-line" id="horizontalLine">
    
    <!-- ACTION BUTTONS -->
    <div class="action-buttons" id="actionButtons">
        <button class="btn-secondary" onclick="cancelOrder()">
            Batalkan Pesanan
        </button>
        <button class="btn-primary" onclick="showUploadModal()">
            Upload Bukti Pengambilan
        </button>
    </div>
    
    <!-- COMPLETION MESSAGE (HIDDEN BY DEFAULT) -->
    <div class="completion-message" id="completionMessage">
        <h2 class="completion-title">Pengambilan selesai</h2>
        <p class="completion-text">
            Terima kasih (Balakurawa) telah membeli Melon Golden Aroma.<br>
            Pengambilan pesanan Anda telah selesai dan kami telah menerima konfirmasi pengambilan. 
            Terima kasih atas kerja samanya. Silakan hubungi kami jika membutuhkan informasi lebih lanjut.
        </p>
        <hr class="horizontal-line">
        <a href="{{ route('afterlogin1') }}" class="btn-primary">
            Kembali ke Halaman Utama
        </a>
    </div>
</div>

<!-- UPLOAD PROOF MODAL -->
<div class="modal-overlay" id="uploadModal">
    <div class="modal-content">
        <h2 class="modal-title">RADEN FARM</h2>
        <p class="modal-subtitle">Fresh Medicine Sustainable</p>
        
        <h2 class="modal-title">Unggah bukti pengambilan</h2>
        <p class="modal-subtitle">
            Silakan unggah bukti pengambilan produk sebagai konfirmasi bahwa pesanan telah diambil.
        </p>
        
        <!-- UPLOAD AREA -->
        <div class="upload-area" onclick="document.getElementById('fileInput').click()">
            <div class="upload-icon">📤</div>
            <div class="upload-text">Klik untuk memilih file</div>
            <div class="upload-hint">Format: JPG, PNG (Maks. 2MB)</div>
        </div>
        
        <!-- FILE PREVIEW -->
        <div class="preview-container" id="previewContainer">
            <img id="previewImage" class="preview-image" src="" alt="Preview">
        </div>
        
        <input type="file" id="fileInput" accept="image/*" onchange="previewImage(event)">
        
        <p class="modal-tagline">Fresh Medicine Sustainable</p>
        
        <div class="action-buttons">
            <button class="btn-secondary" onclick="closeModal()">
                Batal
            </button>
            <button class="btn-primary" onclick="submitProof()" id="submitBtn" disabled>
                Unggah
            </button>
        </div>
    </div>
</div>

<script>
    // Status saat ini
    let currentStatus = 'diproses';
    let sudahUploadBukti = false;
    let sudahDibatalkan = false;
    
    // Fungsi untuk update seluruh tampilan berdasarkan status
    function updateUIByStatus(status) {
        currentStatus = status;
        
        // Update status menu
        updateStatusMenu();
        
        // Update badge
        updateStatusBadge();
        
        // Update tabel pesanan
        updateOrderTable();
        
        // Update instruksi dan tombol aksi
        updateInstructionAndButtons();
    }
    
    // Fungsi untuk update status menu
    function updateStatusMenu() {
        // Reset semua item
        document.querySelectorAll('.status-item').forEach(item => {
            item.classList.remove('active');
            if (!item.classList.contains('disabled')) {
                item.classList.remove('disabled');
            }
        });
        
        // Aktifkan item sesuai status
        if (currentStatus === 'diproses') {
            document.getElementById('diprosesItem').classList.add('active');
        } else if (currentStatus === 'dikirim') {
            document.getElementById('dikirimItem').classList.add('active');
        } else if (currentStatus === 'selesai') {
            document.getElementById('selesaiItem').classList.add('active');
        } else if (currentStatus === 'dibatalkan') {
            document.getElementById('dibatalkanItem').classList.add('active');
        }
        
        // Nonaktifkan item yang belum bisa diakses
        if (currentStatus !== 'selesai') {
            document.getElementById('selesaiItem').classList.add('disabled');
            document.getElementById('selesaiItem').setAttribute('title', 'Harap unggah bukti pengambilan terlebih dahulu');
        } else {
            document.getElementById('selesaiItem').removeAttribute('title');
        }
        
        if (currentStatus !== 'dibatalkan') {
            document.getElementById('dibatalkanItem').classList.add('disabled');
            document.getElementById('dibatalkanItem').setAttribute('title', 'Harap batalkan pesanan terlebih dahulu');
        } else {
            document.getElementById('dibatalkanItem').removeAttribute('title');
        }
    }
    
    // Fungsi untuk update badge
    function updateStatusBadge() {
        const statusTextMap = {
            'diproses': 'Pesanan diproses',
            'dikirim': 'Pesanan dikirim',
            'selesai': 'Pesanan selesai',
            'dibatalkan': 'Pesanan dibatalkan'
        };
        document.querySelector('.status-badge').textContent = statusTextMap[currentStatus];
    }
    
    // Fungsi untuk update tabel pesanan
    function updateOrderTable() {
        // Sembunyikan semua row
        document.getElementById('diprosesRow').style.display = 'none';
        document.getElementById('dikirimRow').style.display = 'none';
        document.getElementById('selesaiRow').style.display = 'none';
        document.getElementById('dibatalkanRow').style.display = 'none';
        
        // Tampilkan row sesuai status
        if (currentStatus === 'diproses') {
            document.getElementById('diprosesRow').style.display = 'table-row';
        } else if (currentStatus === 'dikirim') {
            document.getElementById('dikirimRow').style.display = 'table-row';
        } else if (currentStatus === 'selesai') {
            document.getElementById('selesaiRow').style.display = 'table-row';
        } else if (currentStatus === 'dibatalkan') {
            document.getElementById('dibatalkanRow').style.display = 'table-row';
        }
    }
    
    // Fungsi untuk update instruksi dan tombol
    function updateInstructionAndButtons() {
        const instructionText = document.getElementById('instructionText');
        const actionButtons = document.getElementById('actionButtons');
        const horizontalLine = document.getElementById('horizontalLine');
        const completionMessage = document.getElementById('completionMessage');
        
        if (currentStatus === 'selesai') {
            // Selesai: sembunyikan semua, tampilkan pesan selesai
            instructionText.style.display = 'none';
            actionButtons.style.display = 'none';
            horizontalLine.style.display = 'none';
            completionMessage.style.display = 'block';
        } else if (currentStatus === 'dibatalkan') {
            // Dibatalkan: sembunyikan tombol, ubah instruksi
            actionButtons.style.display = 'none';
            instructionText.innerHTML = 
                'Pesanan telah dibatalkan pada ' + new Date().toLocaleDateString('id-ID') + '.';
        } else if (currentStatus === 'dikirim') {
            // Dikirim: tampilkan info kosong
            instructionText.innerHTML = 
                'Belum ada proses pengiriman. Informasi pengiriman akan tersedia segera.';
            actionButtons.style.display = 'none';
        } else {
            // Diproses: tampilkan normal
            instructionText.innerHTML = 
                'Pesanan dapat dibatalkan dengan melakukan pembatalan pesanan sebelum tanggal 18-12-2025. ' +
                'Mohon kirimkan bukti pengambilan apabila melon sudah diambil.';
            instructionText.style.display = 'block';
            actionButtons.style.display = 'flex';
            horizontalLine.style.display = 'block';
            completionMessage.style.display = 'none';
        }
    }
    
    // Fungsi untuk menu status - hanya item yang bisa diklik
    document.querySelectorAll('.status-item').forEach(item => {
        item.addEventListener('click', function() {
            if (this.classList.contains('disabled')) {
                const title = this.getAttribute('title');
                if (title) {
                    alert(title);
                }
                return;
            }
            
            const statusText = this.textContent;
            let newStatus = '';
            
            if (statusText === 'Pesanan diproses') {
                newStatus = 'diproses';
            } else if (statusText === 'Pesanan dikirim') {
                newStatus = 'dikirim';
            } else if (statusText === 'Pesanan selesai' && sudahUploadBukti) {
                newStatus = 'selesai';
            } else if (statusText === 'Pesanan dibatalkan' && sudahDibatalkan) {
                newStatus = 'dibatalkan';
            }
            
            if (newStatus) {
                updateUIByStatus(newStatus);
            }
        });
    });
    
    // Fungsi untuk membatalkan pesanan
    function cancelOrder() {
        if (confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
            // Set flag sudah dibatalkan
            sudahDibatalkan = true;
            
            // Update status
            updateUIByStatus('dibatalkan');
            
            alert('Pesanan berhasil dibatalkan.');
        }
    }
    
    // Fungsi untuk menampilkan modal upload
    function showUploadModal() {
        if (currentStatus === 'dibatalkan') {
            alert('Pesanan telah dibatalkan, tidak dapat mengupload bukti.');
            return;
        }
        document.getElementById('uploadModal').style.display = 'flex';
    }
    
    // Fungsi untuk menutup modal
    function closeModal() {
        document.getElementById('uploadModal').style.display = 'none';
        document.getElementById('previewContainer').style.display = 'none';
        document.getElementById('fileInput').value = '';
        document.getElementById('submitBtn').disabled = true;
    }
    
    // Fungsi untuk preview gambar
    function previewImage(event) {
        const file = event.target.files[0];
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const submitBtn = document.getElementById('submitBtn');
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
                submitBtn.disabled = false;
            }
            
            reader.readAsDataURL(file);
        }
    }
    
    // Fungsi untuk submit bukti pengambilan
    function submitProof() {
        const fileInput = document.getElementById('fileInput');
        
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            
            // Validasi ukuran file
            if (file.size > 2 * 1024 * 1024) {
                alert('File terlalu besar. Maksimal ukuran file adalah 2MB.');
                return;
            }
            
            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Format file tidak didukung. Gunakan JPG atau PNG.');
                return;
            }
            
            // Tutup modal
            closeModal();
            
            // Set flag sudah upload bukti
            sudahUploadBukti = true;
            
            // Update status menjadi selesai
            updateUIByStatus('selesai');
            
            alert('Bukti pengambilan berhasil diupload!');
        } else {
            alert('Silakan pilih file terlebih dahulu.');
        }
    }
    
    // Timer untuk countdown batas waktu pembatalan
    function startCancellationTimer() {
        const cancellationDate = new Date('2025-12-18');
        const now = new Date();
        
        if (now < cancellationDate) {
            const diffTime = cancellationDate - now;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays <= 3 && currentStatus === 'diproses') {
                const instructionText = document.getElementById('instructionText');
                if (instructionText) {
                    const warning = document.createElement('div');
                    warning.innerHTML = `<strong style="color: #D32F2F;">⚠️ Waktu tersisa untuk pembatalan: ${diffDays} hari</strong>`;
                    warning.style.marginTop = '10px';
                    instructionText.appendChild(warning);
                }
            }
        }
    }
    
    // Inisialisasi
    function initialize() {
        updateUIByStatus('diproses');
        startCancellationTimer();
    }
    
    // Tutup modal jika klik di luar konten modal
    document.getElementById('uploadModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    // Jalankan fungsi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', initialize);
</script>

</body>
</html>