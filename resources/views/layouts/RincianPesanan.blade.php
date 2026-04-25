<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rincian Pesanan - Raden Farm</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        /* BACK BUTTON */
        .back-button {
            align-self: flex-start;
            margin-bottom: 15px;
            width: 100%;
            max-width: 900px;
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
            transform: translateX(-3px);
        }

        /* MAIN CONTENT - LANDSCAPE */
        .main-content {
            width: 100%;
            max-width: 900px;
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            height: auto;
            max-height: 85vh;
        }

        /* PAGE HEADER - COMPACT */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #C5E08C;
        }

        .page-title {
            font-size: 22px;
            color: #2F4F2F;
            font-weight: bold;
        }

        .order-id {
            font-size: 13px;
            color: #666;
            background-color: #F0F7E1;
            padding: 5px 12px;
            border-radius: 15px;
        }

        /* MAIN CONTENT GRID - LANDSCAPE LAYOUT */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 25px;
            flex: 1;
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* LEFT COLUMN - PRODUCT */
        .left-column {
            display: flex;
            flex-direction: column;
        }

        .product-card {
            flex: 1;
            background: linear-gradient(135deg, #F9FFF0, #F0F7E1);
            border-radius: 12px;
            padding: 20px;
            border: 2px solid #C5E08C;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .product-image {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }

        .product-name {
            font-size: 18px;
            font-weight: bold;
            color: #2F4F2F;
            margin-bottom: 5px;
            text-align: center;
        }

        .product-price {
            font-size: 17px;
            font-weight: bold;
            color: #2F4F2F;
            margin-bottom: 10px;
        }

        .product-quantity {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: #7DBB4A;
            color: white;
            border-radius: 10px;
            font-weight: bold;
            font-size: 15px;
        }

        /* RIGHT COLUMN - DETAILS */
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 15px;
            overflow-y: auto;
            padding-right: 5px;
        }

        /* SCROLLBAR STYLING */
        .right-column::-webkit-scrollbar {
            width: 6px;
        }

        .right-column::-webkit-scrollbar-track {
            background: #F0F7E1;
            border-radius: 3px;
        }

        .right-column::-webkit-scrollbar-thumb {
            background: #C5E08C;
            border-radius: 3px;
        }

        /* COMPACT CARDS */
        .detail-card {
            background-color: white;
            border-radius: 10px;
            padding: 18px;
            border: 1px solid #E8F4D3;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: transform 0.2s;
        }

        .detail-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        /* CARD HEADERS */
        .card-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #E8F4D3;
        }

        .card-icon {
            font-size: 18px;
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            color: #2F4F2F;
        }

        /* PAYMENT SUMMARY - COMPACT */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .summary-item {
            padding: 8px;
            border-radius: 8px;
            background-color: #F9FFF0;
        }

        .summary-item.total {
            grid-column: span 2;
            background-color: #E8F4D3;
            font-weight: bold;
        }

        .summary-label {
            font-size: 13px;
            color: #666;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #2F4F2F;
        }

        /* PAYMENT METHOD - COMPACT */
        .payment-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .payment-type {
            font-size: 15px;
            font-weight: bold;
            color: #2F4F2F;
        }

        .payment-note {
            font-size: 12px;
            color: #666;
            font-style: italic;
            background-color: #F0F7FF;
            padding: 6px 10px;
            border-radius: 6px;
            border-left: 3px solid #2196F3;
        }

        /* TIMELINE - COMPACT */
        .timeline-compact {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .timeline-item {
            text-align: center;
            padding: 12px 8px;
            background-color: #FFF8E1;
            border-radius: 8px;
            border: 1px solid #FFE0B2;
        }

        .timeline-label {
            font-size: 11px;
            color: #666;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .timeline-value {
            font-size: 13px;
            font-weight: bold;
            color: #2F4F2F;
        }

        /* ORDER STATUS - COMPACT */
        .status-container {
            text-align: center;
            padding: 15px;
            background: linear-gradient(135deg, #E8F5E9, #C8E6C9);
            border-radius: 10px;
            border: 2px solid #4CAF50;
        }

        .status-label {
            font-size: 14px;
            color: #2F4F2F;
            margin-bottom: 8px;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, #4CAF50, #66BB6A);
            color: white;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            box-shadow: 0 3px 8px rgba(76, 175, 80, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* ACTION BUTTONS - COMPACT */
        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-action {
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-back {
            background-color: #E8F4D3;
            color: #2F4F2F;
        }

        .btn-back:hover {
            background-color: #D4E8A8;
            transform: translateY(-2px);
        }

        .btn-home {
            background-color: #7DBB4A;
            color: white;
        }

        .btn-home:hover {
            background-color: #6AA83D;
            transform: translateY(-2px);
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .main-content {
                padding: 20px;
                max-height: 90vh;
            }
            
            .page-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .timeline-compact {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .product-image {
                width: 120px;
                height: 120px;
            }
            
            .timeline-compact {
                grid-template-columns: 1fr;
            }
            
            .summary-grid {
                grid-template-columns: 1fr;
            }
            
            .summary-item.total {
                grid-column: span 1;
            }
            
            .card-title {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<!-- BACK BUTTON -->
<div class="back-button">
    <a href="{{ route('riwayat.pesanan1') }}">
        ← Kembali ke Riwayat Pesanan
    </a>
</div>

<!-- MAIN CONTENT - LANDSCAPE -->
<div class="main-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <h1 class="page-title">Rincian Pesanan</h1>
        <span class="order-id">No. Pesanan: RF-20251215-01</span>
    </div>

    <!-- CONTENT GRID -->
    <div class="content-grid">
        <!-- LEFT COLUMN - PRODUCT -->
        <div class="left-column">
            <div class="product-card">
                <img src="{{ asset('images_afterlogin/MelonProduk.png') }}" 
                     alt="Melon Golden Aroma" 
                     class="product-image">
                
                <div class="product-name">Melon Golden Aroma</div>
                <div class="product-price">Rp 35.000</div>
                <div class="product-quantity">×1</div>
            </div>
        </div>

        <!-- RIGHT COLUMN - DETAILS -->
        <div class="right-column">
            <!-- PAYMENT SUMMARY -->
            <div class="detail-card">
                <div class="card-header">
                    <span class="card-icon">💰</span>
                    <h3 class="card-title">Informasi Pembayaran</h3>
                </div>
                
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Subtotal Produk</div>
                        <div class="summary-value">Rp 35.000</div>
                    </div>
                    
                    <div class="summary-item">
                        <div class="summary-label">Biaya Pengiriman</div>
                        <div class="summary-value">Rp 0</div>
                    </div>
                    
                    <div class="summary-item total">
                        <div class="summary-label">Total Pesanan</div>
                        <div class="summary-value">Rp 35.000</div>
                    </div>
                </div>
            </div>

            <!-- PAYMENT METHOD -->
            <div class="detail-card">
                <div class="card-header">
                    <span class="card-icon">💳</span>
                    <h3 class="card-title">Metode Pembayaran</h3>
                </div>
                
                <div class="payment-info">
                    <div class="payment-type">Tunai - Cek Dulu</div>
                    <div class="payment-note">Bayar saat pengambilan</div>
                </div>
            </div>

            <!-- TIMELINE -->
            <div class="detail-card">
                <div class="card-header">
                    <span class="card-icon">📅</span>
                    <h3 class="card-title">Waktu Pesanan</h3>
                </div>
                
                <div class="timeline-compact">
                    <div class="timeline-item">
                        <div class="timeline-label">📋 No. Pesanan</div>
                        <div class="timeline-value">01</div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-label">📅 Pemesanan</div>
                        <div class="timeline-value">15-12-2025</div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-label">💵 Pembayaran</div>
                        <div class="timeline-value">15-12-2025</div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-label">🚚 Pengiriman</div>
                        <div class="timeline-value">16-12-2025</div>
                    </div>
                </div>
            </div>

            <!-- ORDER STATUS -->
            <div class="detail-card">
                <div class="card-header">
                    <span class="card-icon">✅</span>
                    <h3 class="card-title">Status Pesanan</h3>
                </div>
                
                <div class="status-container">
                    <div class="status-badge">Pesanan Diterima</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="action-buttons">
        <a href="{{ route('riwayat.pesanan1') }}" class="btn-action btn-back">
            <span>←</span> Riwayat Pesanan
        </a>
        <a href="{{ route('afterlogin1') }}" class="btn-action btn-home">
            <span>🏠</span> Halaman Utama
        </a>
    </div>
</div>

<script>
    // Inisialisasi animasi
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi untuk timeline items
        const timelineItems = document.querySelectorAll('.timeline-item');
        
        timelineItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(10px)';
            
            setTimeout(() => {
                item.style.transition = 'all 0.4s ease';
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 100);
        });
        
        // Animasi untuk status badge
        const statusBadge = document.querySelector('.status-badge');
        if (statusBadge) {
            setTimeout(() => {
                statusBadge.style.transition = 'all 0.3s ease';
                statusBadge.style.transform = 'scale(1.1)';
                
                setTimeout(() => {
                    statusBadge.style.transform = 'scale(1)';
                }, 300);
            }, 600);
        }
        
        // Efek hover untuk semua card
        const detailCards = document.querySelectorAll('.detail-card');
        detailCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-3px)';
                card.style.boxShadow = '0 6px 16px rgba(0,0,0,0.1)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = '0 2px 8px rgba(0,0,0,0.04)';
            });
        });
    });
    
    // Fungsi untuk print invoice
    function printInvoice() {
        window.print();
    }
    
    // Fungsi untuk copy order number
    function copyOrderNumber() {
        const orderNumber = 'RF-20251215-01';
        navigator.clipboard.writeText(orderNumber)
            .then(() => {
                alert('Nomor pesanan berhasil disalin: ' + orderNumber);
            })
            .catch(err => {
                console.error('Gagal menyalin: ', err);
            });
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(event) {
        // Ctrl + P untuk print
        if (event.ctrlKey && event.key === 'p') {
            event.preventDefault();
            printInvoice();
        }
        
        // Escape untuk kembali
        if (event.key === 'Escape') {
            window.history.back();
        }
    });
</script>

</body>
</html>