<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout {{ ucfirst($template->type) }} - {{ $template->name }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-color: #f0f4f8;
            --card-bg: rgba(255, 255, 255, 0.85);
            --text-main: #1e293b;
            --text-muted: #64748b;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --success: #10b981;
            --success-bg: #d1fae5;
            --success-text: #065f46;
            --border: #e2e8f0;
            --radius: 20px;
            --shadow: 0 20px 40px -15px rgba(0,0,0,0.05);
            --gradient: linear-gradient(135deg, #e0e7ff 0%, #f0fdfa 100%);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            line-height: 1.6;
        }

        /* Abstract shapes in background */
        .bg-shape {
            position: absolute;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.6;
        }
        .shape-1 {
            top: -10%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: #a5b4fc;
            border-radius: 50%;
        }
        .shape-2 {
            bottom: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: #99f6e4;
            border-radius: 50%;
        }

        .checkout-container {
            width: 100%;
            max-width: 480px;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-image-wrapper {
            position: relative;
            width: 100%;
            padding-top: 56.25%; /* 16:9 Aspect Ratio */
            background: #e2e8f0;
            overflow: hidden;
        }

        .product-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .checkout-container:hover .product-image {
            transform: scale(1.05);
        }

        .badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .content {
            padding: 2.5rem 2rem;
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 0.25rem;
            line-height: 1.2;
        }

        .subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .price-breakdown {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price-label {
            font-weight: 600;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .price-value-container {
            text-align: right;
        }

        .price-original {
            text-decoration: line-through;
            color: #94a3b8;
            font-size: 0.85rem;
            margin-bottom: 0.2rem;
        }

        .price-final {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .domain-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 10px;
            margin-bottom: 2rem;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .domain-info i {
            color: var(--primary);
        }

        .domain-info strong {
            color: var(--text-main);
            font-weight: 600;
            word-break: break-all;
        }

        /* Buttons & Alerts */
        .btn-pay {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            width: 100%;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            border: none;
            cursor: pointer;
        }

        .btn-pay:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }
        
        .btn-pay:active {
            transform: translateY(0);
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid #a7f3d0;
            color: var(--success-text);
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            animation: fadeIn 0.5s ease forwards;
        }

        .alert-success i {
            color: var(--success);
            margin-bottom: 0.5rem;
        }

        .alert-success h4 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .alert-success p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Footer */
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            color: #94a3b8;
            font-size: 0.75rem;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .content {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- Background Shapes -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>

    <div class="checkout-container">
        <!-- Thumbnail -->
        <div class="product-image-wrapper">
            <img src="{{ $template->thumbnail_url }}" alt="{{ $template->name }}" class="product-image">
            <span class="badge">{{ ucfirst($template->type) }} Premium</span>
        </div>

        <div class="content">
            <!-- Header -->
            <h1>{{ $template->name }}</h1>
            <div class="subtitle">Selesaikan pembelian untuk mengunduh lisensi.</div>

            <!-- Price Breakdown -->
            <div class="price-breakdown">
                <div class="price-row">
                    <div class="price-label">Total Tagihan</div>
                    <div class="price-value-container">
                        @if($template->discount_price > 0)
                            <div class="price-original">Rp {{ number_format($template->price, 0, ',', '.') }}</div>
                            <div class="price-final">Rp {{ number_format($template->discount_price, 0, ',', '.') }}</div>
                        @else
                            <div class="price-final">Rp {{ number_format($template->price, 0, ',', '.') }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- License Info -->
            <div class="domain-info">
                <i data-lucide="globe" width="18" height="18"></i>
                <div>
                    Lisensi terikat pada domain:<br>
                    <strong>{{ $client->domain }}</strong>
                </div>
            </div>

            <!-- Call to Action -->
            @if($purchase->status === 'paid')
                <div class="alert-success">
                    <i data-lucide="check-circle" width="48" height="48" style="display:inline-block"></i>
                    <h4>Pembayaran Berhasil!</h4>
                    <p>Silakan kembali ke panel CMS Anda dan klik tombol <strong>Install Template</strong>.</p>
                </div>
            @else
                <a href="https://payment.aulaa.co/pay/{{ $purchase->snap_token }}" class="btn-pay">
                    <i data-lucide="credit-card" width="20" height="20"></i>
                    Lanjutkan Pembayaran
                </a>
                
                <div class="secure-badge">
                    <i data-lucide="lock" width="14" height="14"></i>
                    Pembayaran aman didukung oleh Aulaa
                </div>
            @endif
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>