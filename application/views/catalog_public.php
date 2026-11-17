<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vendor->store_name ?? 'Product Catalog') ?> — Filter Book Catalog</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

    <style>
        :root {
            --brand: #0a9bf5;
            --brand-dark: #0284c7;
            --brand-glow: rgba(10, 155, 245, 0.25);
            --brand-gradient: linear-gradient(135deg, #0a9bf5 0%, #1a7fe0 100%);
            --tint: #f0f8ff;
            --success: #10b981;
            
            --bg-body: #f4f7fb;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-secondary: #475569;
            --text-muted: #8392a5;
            --border: #e2e8f0;
            --line: #edf2f7;
            
            --shadow-sm: 0 2px 6px rgba(0, 0, 0, 0.03);
            --shadow-md: 0 10px 30px -8px rgba(10, 155, 245, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.04);
            --shadow-hover: 0 16px 36px -10px rgba(10, 155, 245, 0.18), 0 6px 16px -3px rgba(0, 0, 0, 0.06);
            --radius-md: 14px;
            --radius-lg: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .catalog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 60px;
        }

        /* ===== STORE HEADER ===== */
        .store-header {
            text-align: center;
            padding: 44px 20px 32px;
            position: relative;
        }

        .store-logo-wrap {
            display: inline-block;
            margin-bottom: 14px;
            position: relative;
        }

        .store-logo {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 8px 24px var(--brand-glow);
            background: #ffffff;
            display: block;
        }

        .store-logo-initials {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 8px 24px var(--brand-glow);
            background: var(--brand-gradient);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .store-name {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .store-owner {
            font-size: 13.5px;
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .store-verified-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            background: var(--tint);
            color: var(--brand);
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid rgba(10, 155, 245, 0.2);
        }

        .store-social {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .social-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 100px;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-sm);
        }

        .social-chip:hover {
            border-color: var(--brand);
            color: var(--brand);
            transform: translateY(-1px);
        }

        .social-chip i {
            font-size: 13px;
        }

        .social-chip .addr-icon { color: #f59e0b; }
        .social-chip .phone-icon { color: var(--brand); }
        .social-chip .wa-icon { color: #10b981; }
        .social-chip .ig-icon { color: #e11d48; }
        .social-chip .fb-icon { color: #1877f2; }
        .social-chip .web-icon { color: var(--brand); }

        .store-divider {
            width: 50px;
            height: 3px;
            background: var(--brand-gradient);
            border-radius: 10px;
            margin: 22px auto 0;
        }

        /* ===== TOOLBAR ===== */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 12px;
            background: #ffffff;
            padding: 14px 20px;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toolbar-left h3 {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-main);
        }

        .item-count {
            padding: 3px 10px;
            background: var(--tint);
            color: var(--brand);
            border-radius: 100px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(10, 155, 245, 0.2);
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            width: 220px;
            padding: 9px 14px 9px 38px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 13px;
            font-family: inherit;
            font-weight: 500;
            color: var(--text-main);
            background: var(--bg-body);
            outline: none;
            transition: all 0.25s ease;
        }

        .search-box input::placeholder {
            color: var(--text-muted);
        }

        .search-box input:focus {
            border-color: var(--brand);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(10, 155, 245, 0.12);
            width: 260px;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 13px;
            pointer-events: none;
        }

        .view-toggle {
            display: flex;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
        }

        .view-toggle button {
            width: 38px;
            height: 36px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .view-toggle button.active {
            background: var(--brand);
            color: #ffffff;
        }

        .view-toggle button:hover:not(.active) {
            color: var(--brand);
            background: var(--tint);
        }

        .view-toggle button:not(:last-child) {
            border-right: 1px solid var(--border);
        }

        /* ===== PRODUCT GRID ===== */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 20px;
        }

        /* ===== PRODUCT CARD ===== */
        .product-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            position: relative;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(10, 155, 245, 0.3);
        }

        .product-img-wrap {
            position: relative;
            overflow: hidden;
            height: 220px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            color: var(--text-muted);
        }

        .product-img-placeholder i {
            font-size: 38px;
            color: var(--brand);
            opacity: 0.7;
        }

        .product-img-placeholder span {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-card:hover .product-img-wrap img {
            transform: scale(1.05);
        }

        /* Quick view overlay */
        .img-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.25s ease;
            backdrop-filter: blur(2px);
        }

        .product-card:hover .img-overlay {
            opacity: 1;
        }

        .quick-view-btn {
            padding: 9px 18px;
            background: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: inherit;
            color: var(--text-main);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transform: translateY(10px);
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }

        .product-card:hover .quick-view-btn {
            transform: translateY(0);
        }

        .quick-view-btn:hover {
            background: var(--brand);
            color: #ffffff;
        }

        /* Card Info */
        .product-info {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-name {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 5px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-desc {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 16px;
            flex: 1;
        }

        .product-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            margin-top: auto;
        }

        .product-price {
            font-size: 19px;
            font-weight: 800;
            color: var(--brand);
            letter-spacing: -0.3px;
        }

        .product-price .currency {
            font-size: 14px;
            font-weight: 700;
            margin-right: 2px;
        }

        .inquiry-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: var(--tint);
            border: 1px solid rgba(10, 155, 245, 0.2);
            border-radius: 10px;
            color: var(--brand);
            cursor: pointer;
            font-size: 12.5px;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .inquiry-btn:hover {
            background: var(--brand);
            color: #ffffff !important;
            border-color: var(--brand);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(10, 155, 245, 0.3);
        }

        /* ===== LIST VIEW ===== */
        .product-grid.list-view {
            grid-template-columns: 1fr;
        }

        .product-grid.list-view .product-card {
            display: grid;
            grid-template-columns: 240px 1fr;
            flex-direction: row;
        }

        .product-grid.list-view .product-img-wrap {
            height: 100%;
            min-height: 180px;
        }

        .product-grid.list-view .product-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 20px 24px;
        }

        .product-grid.list-view .product-desc {
            -webkit-line-clamp: 3;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            grid-column: 1 / -1;
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px dashed var(--border);
        }

        .empty-icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 18px;
            background: var(--tint);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--brand);
            font-size: 32px;
            box-shadow: 0 4px 16px rgba(10, 155, 245, 0.12);
        }

        .empty-state h3 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 6px;
            color: var(--text-main);
        }

        .empty-state p {
            font-size: 13.5px;
            color: var(--text-muted);
            max-width: 440px;
            margin: 0 auto 20px;
            line-height: 1.5;
        }

        .empty-wa-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            background: #10b981;
            color: #ffffff !important;
            text-decoration: none !important;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
            transition: all 0.2s ease;
        }

        .empty-wa-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.38);
        }

        /* ===== PAGINATION ===== */
        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 36px;
            gap: 6px;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            color: var(--text-secondary);
            background: #ffffff;
            border: 1px solid var(--border);
        }

        .pagination-wrapper a:hover {
            border-color: var(--brand);
            color: var(--brand);
            background: var(--tint);
        }

        .pagination-wrapper .active {
            background: var(--brand);
            color: #ffffff;
            border-color: var(--brand);
            box-shadow: 0 4px 12px var(--brand-glow);
        }

        .pagination-wrapper .disabled {
            color: #cbd5e1;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ===== SCROLL TOP ===== */
        .scroll-top {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 44px;
            height: 44px;
            background: var(--brand-gradient);
            color: #ffffff;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px var(--brand-glow);
            opacity: 0;
            transform: translateY(16px);
            transition: all 0.25s ease;
            z-index: 99;
        }

        .scroll-top.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-top:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(10, 155, 245, 0.38);
        }

        /* ===== PRODUCT MODAL ===== */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-backdrop.show {
            display: flex;
            animation: fadeIn 0.2s ease;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
            position: relative;
            animation: modalIn 0.25s ease;
        }

        .modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.6);
            color: #ffffff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            font-size: 14px;
            transition: background 0.15s ease;
        }

        .modal-close:hover {
            background: rgba(15, 23, 42, 0.9);
        }

        .modal-img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            background: #f1f5f9;
        }

        .modal-body {
            padding: 22px 24px 26px;
        }

        .modal-body h3 {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .modal-desc {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .modal-price {
            font-size: 24px;
            font-weight: 800;
            color: var(--brand);
            margin-bottom: 20px;
        }

        .modal-contact-btn {
            width: 100%;
            padding: 13px;
            background: #10b981;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
            transition: all 0.2s ease;
        }

        .modal-contact-btn:hover {
            background: #059669;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.38);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(10px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* ===== FOOTER ===== */
        .catalog-footer {
            text-align: center;
            margin-top: 48px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: var(--text-muted);
        }

        .catalog-footer a {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
        }

        /* ===== MOBILE RESPONSIVE ===== */
        @media (max-width: 768px) {
            .catalog-container {
                padding: 0 12px 40px;
            }

            .store-header {
                padding: 28px 12px 24px;
            }

            .store-logo,
            .store-logo-initials {
                width: 76px;
                height: 76px;
                font-size: 26px;
            }

            .store-name {
                font-size: 22px;
            }

            .toolbar {
                flex-direction: column;
                align-items: stretch;
                padding: 12px 14px;
                gap: 12px;
            }

            .toolbar-right {
                width: 100%;
                justify-content: space-between;
            }

            .search-box {
                flex: 1;
            }

            .search-box input {
                width: 100% !important;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 14px;
            }

            .product-img-wrap {
                height: 160px;
            }

            .product-info {
                padding: 12px;
            }

            .product-name {
                font-size: 14px;
            }

            .product-desc {
                display: none;
            }

            .product-bottom {
                padding-top: 10px;
            }

            .product-price {
                font-size: 16px;
            }

            .inquiry-btn span {
                display: none;
            }

            .inquiry-btn {
                padding: 7px 10px;
                border-radius: 8px;
            }

            .product-grid.list-view .product-card {
                grid-template-columns: 120px 1fr;
            }

            .product-grid.list-view .product-img-wrap {
                min-height: 130px;
            }

            .product-grid.list-view .product-info {
                padding: 12px 14px;
            }

            .product-grid.list-view .product-desc {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                font-size: 11.5px;
                margin-bottom: 8px;
            }

            .product-grid.list-view .inquiry-btn span {
                display: inline;
            }
        }
    </style>
</head>

<body>

    <div class="catalog-container">

        <!-- ===== STORE HEADER ===== -->
        <?php if (!empty($vendor)): ?>
            <div class="store-header">
                <?php
                $storeName = !empty($vendor->store_name) ? $vendor->store_name : ($vendor->name ?? 'Store');
                $hasValidImg = !empty($vendor->profile_image) && file_exists(FCPATH . $vendor->profile_image);
                
                // Initials fallback
                $cleanWords = array_values(array_filter(explode(' ', trim($storeName))));
                $initials = '';
                if (!empty($cleanWords[0])) $initials .= strtoupper($cleanWords[0][0]);
                if (!empty($cleanWords[1])) $initials .= strtoupper($cleanWords[1][0]);
                if (empty($initials)) $initials = 'FB';
                ?>

                <div class="store-logo-wrap">
                    <?php if ($hasValidImg): ?>
                        <img src="<?= base_url($vendor->profile_image) ?>" alt="<?= htmlspecialchars($storeName) ?>" class="store-logo">
                    <?php else: ?>
                        <div class="store-logo-initials">
                            <?= $initials ?>
                        </div>
                    <?php endif; ?>
                </div>

                <h1 class="store-name"><?= htmlspecialchars($storeName) ?></h1>

                <div class="store-owner">
                    <span><?= htmlspecialchars($vendor->name) ?></span>
                    <span class="store-verified-pill"><i class="fa-solid fa-circle-check"></i> Verified Store</span>
                </div>

                <div class="store-social">
                    <?php if (!empty($vendor->address)): ?>
                        <span class="social-chip">
                            <i class="fas fa-map-marker-alt addr-icon"></i>
                            <?= htmlspecialchars($vendor->address) ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($vendor->mobile)): ?>
                        <a href="tel:<?= htmlspecialchars($vendor->mobile) ?>" class="social-chip">
                            <i class="fas fa-phone phone-icon"></i>
                            <?= htmlspecialchars($vendor->mobile) ?>
                        </a>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $vendor->mobile) ?>?text=Hi%2C%20I%20saw%20your%20Filter%20Book%20catalog" target="_blank" class="social-chip">
                            <i class="fab fa-whatsapp wa-icon"></i>
                            WhatsApp
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($vendor->instagram)): ?>
                        <a href="<?= htmlspecialchars($vendor->instagram) ?>" target="_blank" class="social-chip">
                            <i class="fab fa-instagram ig-icon"></i>
                            <?= htmlspecialchars(str_replace(['https://instagram.com/', 'https://www.instagram.com/', 'http://instagram.com/'], '@', $vendor->instagram)) ?>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($vendor->facebook)): ?>
                        <a href="<?= htmlspecialchars($vendor->facebook) ?>" target="_blank" class="social-chip">
                            <i class="fab fa-facebook-f fb-icon"></i>
                            Facebook
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($vendor->website)): ?>
                        <a href="<?= htmlspecialchars($vendor->website) ?>" target="_blank" class="social-chip">
                            <i class="fas fa-globe web-icon"></i>
                            <?= htmlspecialchars(str_replace(['https://', 'http://', 'www.'], '', $vendor->website)) ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="store-divider"></div>
            </div>
        <?php endif; ?>

        <!-- ===== TOOLBAR ===== -->
        <div class="toolbar">
            <div class="toolbar-left">
                <h3>Products</h3>
                <span class="item-count"><?= !empty($products) ? count($products) : 0 ?></span>
            </div>
            <div class="toolbar-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search products..." id="searchInput">
                </div>
                <div class="view-toggle">
                    <button class="active" id="gridViewBtn" title="Grid View">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button id="listViewBtn" title="List View">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== PRODUCT GRID ===== -->
        <div class="product-grid" id="productGrid">

            <?php if (!empty($products)): ?>
                <?php foreach ($products as $i => $p): ?>
                    <?php 
                    $imgUrl = !empty($p->image) ? base_url('uploads/catalog/' . $p->image) : '';
                    ?>
                    <div class="product-card"
                        data-name="<?= htmlspecialchars($p->name) ?>"
                        data-desc="<?= htmlspecialchars($p->description) ?>"
                        data-price="<?= number_format($p->price, 2) ?>"
                        data-img="<?= $imgUrl ?>">

                        <div class="product-img-wrap">
                            <?php if (!empty($p->image)): ?>
                                <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($p->name) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="product-img-placeholder">
                                    <i class="fa-solid fa-box-open"></i>
                                    <span><?= htmlspecialchars($p->name) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="img-overlay">
                                <button class="quick-view-btn" onclick="openModal(this.closest('.product-card'))">
                                    <i class="fas fa-eye"></i> Quick View
                                </button>
                            </div>
                        </div>

                        <div class="product-info">
                            <h4 class="product-name"><?= htmlspecialchars($p->name) ?></h4>
                            <p class="product-desc"><?= htmlspecialchars($p->description) ?></p>
                            <div class="product-bottom">
                                <div class="product-price">
                                    <span class="currency">₹</span><?= number_format($p->price, 2) ?>
                                </div>
                                <a href="<?= base_url('index.php/publiccatalog/product_detail/' . $p->id) ?>" class="inquiry-btn">
                                    <i class="fas fa-eye"></i> <span>View Details</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <!-- Clean Filter Book Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h3>No Products in Catalog Yet</h3>
                    <p>This store hasn't published products to their online catalog right now. Contact them directly for current inventory and pricing.</p>
                    <?php if (!empty($vendor->mobile)): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $vendor->mobile) ?>?text=Hi%2C%20I%20visited%20your%20online%20catalog%20and%20would%20like%20to%20inquire%20about%20your%20products."
                            target="_blank" class="empty-wa-btn">
                            <i class="fab fa-whatsapp"></i> Inquire via WhatsApp
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ===== PAGINATION ===== -->
        <?php if (!empty($pagination)): ?>
            <div class="pagination-wrapper">
                <?= $pagination ?>
            </div>
        <?php endif; ?>

        <!-- ===== FOOTER ===== -->
        <div class="catalog-footer">
            Powered by <a href="<?= base_url() ?>">Filter Book</a> &bull; Catalog &amp; Invoicing System
        </div>

    </div>

    <!-- ===== PRODUCT MODAL ===== -->
    <div class="modal-backdrop" id="productModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
            <img src="" alt="" class="modal-img" id="modalImg">
            <div class="modal-body">
                <h3 id="modalName"></h3>
                <p class="modal-desc" id="modalDesc"></p>
                <div class="modal-price">
                    <span class="currency">₹</span><span id="modalPrice"></span>
                </div>
                <?php if (!empty($vendor->mobile)): ?>
                    <a id="modalWhatsAppLink" href="#" target="_blank" style="text-decoration: none;">
                        <button class="modal-contact-btn">
                            <i class="fab fa-whatsapp"></i> Inquire on WhatsApp
                        </button>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Scroll Top -->
    <button class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script>
        // ===== VIEW TOGGLE =====
        const grid = document.getElementById('productGrid');
        const gridBtn = document.getElementById('gridViewBtn');
        const listBtn = document.getElementById('listViewBtn');

        gridBtn.addEventListener('click', () => {
            grid.classList.remove('list-view');
            gridBtn.classList.add('active');
            listBtn.classList.remove('active');
        });

        listBtn.addEventListener('click', () => {
            grid.classList.add('list-view');
            listBtn.classList.add('active');
            gridBtn.classList.remove('active');
        });

        // ===== SEARCH =====
        document.getElementById('searchInput').addEventListener('input', function() {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.product-card').forEach(card => {
                const name = (card.getAttribute('data-name') || '').toLowerCase();
                const desc = (card.getAttribute('data-desc') || '').toLowerCase();
                card.style.display = (name.includes(q) || desc.includes(q)) ? '' : 'none';
            });
        });

        // ===== MODAL =====
        const vendorMobile = '<?= !empty($vendor->mobile) ? preg_replace('/[^0-9]/', '', $vendor->mobile) : '' ?>';

        function openModal(card) {
            const modal = document.getElementById('productModal');
            const img = card.getAttribute('data-img');
            const name = card.getAttribute('data-name');
            const desc = card.getAttribute('data-desc');
            const price = card.getAttribute('data-price');

            const modalImg = document.getElementById('modalImg');
            if (img) {
                modalImg.src = img;
                modalImg.style.display = 'block';
            } else {
                modalImg.style.display = 'none';
            }

            document.getElementById('modalName').textContent = name;
            document.getElementById('modalDesc').textContent = desc || 'No detailed description available.';
            document.getElementById('modalPrice').textContent = price;

            const waLink = document.getElementById('modalWhatsAppLink');
            if (waLink && vendorMobile) {
                const msg = encodeURIComponent("Hi, I saw *" + name + "* (₹" + price + ") on your catalog and would like to know more about it.");
                waLink.href = "https://wa.me/" + vendorMobile + "?text=" + msg;
            }

            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('productModal').classList.remove('show');
            document.body.style.overflow = '';
        }

        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        // ===== SCROLL TO TOP =====
        const scrollBtn = document.getElementById('scrollTop');
        window.addEventListener('scroll', () => {
            scrollBtn.classList.toggle('visible', window.scrollY > 300);
        });
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>

</body>

</html>
