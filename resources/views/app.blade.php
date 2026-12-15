<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NURMART - Sistem Manajemen Toko Kelontong & Kasir POS</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Canvas Confetti for Checkout celebrations -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>

    <!-- TinyMCE Rich Text Editor -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>

    <style>
        :root {
            --primary: #059669;
            --primary-light: #10b981;
            --primary-dark: #047857;
            --primary-bg: #ecfdf5;
            --accent: #f59e0b;
            --accent-light: #fef3c7;
            --danger: #ef4444;
            --danger-bg: #fee2e2;
            --dark-bg: #0f172a;
            --dark-card: #1e293b;
            --dark-border: #334155;
            --light-bg: #f8fafc;
            --light-card: #ffffff;
            --light-border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --radius-lg: 16px;
            --radius-md: 10px;
            --radius-sm: 6px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.08), 0 2px 4px -2px rgba(0,0,0,0.04);
            --shadow-lg: 0 10px 25px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.05);
            --shadow-glow: 0 0 20px rgba(16, 185, 129, 0.25);
        }

        /* Marketplace Badges & Themes */
        .mp-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }
        .mp-shopee { background: #fff1ee; color: #ee4d2d; border: 1px solid #fedcd5; }
        .mp-tokopedia { background: #f0fdf4; color: #03ac0e; border: 1px solid #bbf7d0; }
        .mp-tiktok { background: #f8fafc; color: #0f172a; border: 1px solid #cbd5e1; }
        .mp-lazada { background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; }
        .mp-blibli { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
        .mp-lainnya { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        /* Catatan Card Styling */
        .catatan-card {
            background: white;
            border: 1px solid var(--light-border);
            border-radius: var(--radius-lg);
            padding: 18px;
            box-shadow: var(--shadow-sm);
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .catatan-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: #cbd5e1;
        }
        .catatan-card.border-shopee { border-left: 4px solid #ee4d2d; }
        .catatan-card.border-tokopedia { border-left: 4px solid #03ac0e; }
        .catatan-card.border-tiktok { border-left: 4px solid #0f172a; }
        .catatan-card.border-lazada { border-left: 4px solid #4338ca; }
        .catatan-card.border-blibli { border-left: 4px solid #0284c7; }
        .catatan-card.border-lainnya { border-left: 4px solid #64748b; }

        .catatan-preview-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin: 12px 0;
            font-size: 13px;
            line-height: 1.5;
            color: #334155;
            max-height: 140px;
            overflow-y: auto;
        }
        .catatan-preview-box table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin: 6px 0;
        }
        .catatan-preview-box th, .catatan-preview-box td {
            border: 1px solid #cbd5e1;
            padding: 4px 6px;
        }
        .catatan-preview-box ul, .catatan-preview-box ol {
            padding-left: 18px;
            margin: 4px 0;
        }

        .btn-template-pill {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s;
        }
        .btn-template-pill:hover {
            background: #e2e8f0;
            color: var(--text-main);
            border-color: #cbd5e1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--light-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Top Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--light-border);
            padding: 12px 24px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-sm);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-main);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), #0284c7);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.3);
        }

        .brand-text h1 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(90deg, #047857, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand-text p {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .nav-center {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: var(--radius-lg);
        }

        .nav-btn {
            background: transparent;
            border: none;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn:hover {
            color: var(--text-main);
        }

        .nav-btn.active {
            background: white;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .user-status {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .role-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .role-pemilik {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .role-kasir {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .btn-switch-role {
            background: #f1f5f9;
            border: 1px solid var(--light-border);
            padding: 6px 12px;
            border-radius: var(--radius-md);
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-switch-role:hover {
            background: #e2e8f0;
            color: var(--text-main);
        }

        /* Main Container */
        .container {
            max-width: 1380px;
            margin: 0 auto;
            padding: 24px;
            width: 100%;
            flex: 1;
        }

        /* Tab Content Control */
        .tab-panel {
            display: none;
            animation: fadeIn 0.25s ease-out;
        }

        .tab-panel.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Metric Cards */
        .grid-metrics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .metric-card {
            background: white;
            padding: 20px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--light-border);
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .metric-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .metric-card.green::before { background: var(--primary); }
        .metric-card.blue::before { background: #0284c7; }
        .metric-card.cyan::before { background: #0891b2; }
        .metric-card.amber::before { background: var(--accent); }
        .metric-card.purple::before { background: #8b5cf6; }
        .metric-card.red::before { background: var(--danger); }

        .metric-info h4 {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .metric-info .value {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
        }

        .metric-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .metric-card.green .metric-icon { background: var(--primary-bg); color: var(--primary); }
        .metric-card.blue .metric-icon { background: #e0f2fe; color: #0284c7; }
        .metric-card.cyan .metric-icon { background: #ecfeff; color: #0891b2; }
        .metric-card.amber .metric-icon { background: var(--accent-light); color: var(--accent); }
        .metric-card.purple .metric-icon { background: #f3e8ff; color: #8b5cf6; }
        .metric-card.red .metric-icon { background: var(--danger-bg); color: var(--danger); }

        /* Quick Warning Banner */
        .warning-banner {
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border: 1px solid #fde68a;
            border-radius: var(--radius-lg);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            color: #92400e;
        }

        .warning-banner .content {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .warning-banner i {
            font-size: 24px;
            color: #d97706;
        }

        /* POS Layout */
        .pos-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 992px) {
            .pos-grid {
                grid-template-columns: 1fr;
            }
        }

        .pos-products-panel {
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid var(--light-border);
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }

        .pos-cart-panel {
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid var(--light-border);
            padding: 20px;
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 85px;
        }

        .search-bar-wrapper {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }

        .search-input-box {
            position: relative;
            flex: 1;
        }

        .search-input-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .search-input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border-radius: var(--radius-md);
            border: 1px solid var(--light-border);
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
        }

        /* Category Chips */
        .category-chips {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .cat-chip {
            padding: 7px 16px;
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }

        .cat-chip:hover {
            background: #e2e8f0;
            color: var(--text-main);
        }

        .cat-chip.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.3);
        }

        /* Product Cards Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
            max-height: 580px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .pos-item-card {
            background: #ffffff;
            border: 1px solid var(--light-border);
            border-radius: var(--radius-md);
            padding: 0;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .pos-item-card:hover {
            border-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .pos-item-image-box {
            position: relative;
            width: 100%;
            height: 120px;
            border-radius: 8px 8px 0 0;
            overflow: hidden;
            background: #f8fafc;
            margin-bottom: 0;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pos-item-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }

        .pos-item-card:hover .pos-item-img {
            transform: scale(1.06);
        }

        .pos-item-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            color: #94a3b8;
            font-size: 32px;
        }

        .pos-item-stock-floating {
            position: absolute;
            top: 6px;
            right: 6px;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
            z-index: 2;
        }

        .pos-item-sku {
            font-size: 10px;
            font-family: monospace;
            color: var(--text-muted);
            margin-bottom: 3px;
        }

        .pos-item-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.3;
            margin-bottom: 6px;
            min-height: 34px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .pos-item-price {
            font-size: 15px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 2px;
        }

        .pos-item-stock {
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
        }

        .stock-safe { background: var(--primary-bg); color: var(--primary-dark); }
        .stock-low { background: var(--accent-light); color: #b45309; }
        .stock-empty { background: var(--danger-bg); color: var(--danger); }

        /* Cart Styles */
        .cart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--light-border);
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .cart-header h3 {
            font-size: 17px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cart-items-container {
            max-height: 320px;
            overflow-y: auto;
            margin-bottom: 16px;
        }

        .cart-empty-state {
            text-align: center;
            padding: 36px 12px;
            color: var(--text-muted);
        }

        .cart-empty-state i {
            font-size: 40px;
            color: #cbd5e1;
            margin-bottom: 8px;
        }

        .cart-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed var(--light-border);
        }

        .cart-row-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 2px;
        }

        .cart-row-price {
            font-size: 12px;
            color: var(--text-muted);
        }

        .cart-qty-ctrl {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-qty {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            border: 1px solid var(--light-border);
            background: #f8fafc;
            color: var(--text-main);
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-qty:hover {
            background: #e2e8f0;
        }

        .cart-subtotal-section {
            background: #f8fafc;
            padding: 14px;
            border-radius: var(--radius-md);
            margin-bottom: 16px;
        }

        .cart-summary-line {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .cart-total-line {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 800;
            color: var(--text-main);
            border-top: 1px dashed var(--light-border);
            padding-top: 8px;
            margin-top: 6px;
        }

        .btn-checkout {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            border-radius: var(--radius-md);
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s;
        }

        .btn-checkout:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.4);
        }

        .btn-checkout:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* Generic Table Card */
        .table-card {
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid var(--light-border);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .table-header h3 {
            font-size: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: var(--radius-md);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .app-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .app-table th {
            text-align: left;
            padding: 12px 14px;
            background: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            border-bottom: 1px solid var(--light-border);
            text-transform: uppercase;
            font-size: 11.5px;
            letter-spacing: 0.5px;
        }

        .app-table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--light-border);
            color: var(--text-main);
            vertical-align: middle;
        }

        .app-table tr:hover td {
            background: #fbfcfe;
        }

        .btn-sm-action {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 6px;
            border: 1px solid var(--light-border);
            background: white;
            cursor: pointer;
            color: var(--text-main);
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s;
        }

        .btn-sm-action:hover {
            background: #f1f5f9;
        }

        .btn-sm-action.danger:hover {
            background: var(--danger-bg);
            color: var(--danger);
            border-color: #fca5a5;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 540px;
            box-shadow: var(--shadow-lg);
            animation: modalPop 0.2s ease-out;
            overflow: hidden;
        }

        @keyframes modalPop {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--light-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-header h3 {
            font-size: 18px;
            font-weight: 700;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 18px;
            color: var(--text-muted);
            cursor: pointer;
        }

        .modal-body {
            padding: 24px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--light-border);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--light-border);
            border-radius: var(--radius-md);
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
        }

        /* Quick cash shortcut chips in checkout */
        .quick-cash-chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .cash-chip {
            padding: 6px 12px;
            background: #f1f5f9;
            border: 1px solid var(--light-border);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .cash-chip:hover {
            background: #e2e8f0;
        }

        /* Toast notification */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 2000;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            background: #1e293b;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-lg);
            animation: slideUp 0.3s ease;
        }

        .toast.success { background: #065f46; border-left: 4px solid #10b981; }
        .toast.error { background: #881337; border-left: 4px solid #f43f5e; }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* ========================================== */
        /* LOGIN SCREEN STYLES                        */
        /* ========================================== */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: radial-gradient(circle at 10% 20%, rgba(5, 150, 105, 0.08) 0%, rgba(2, 132, 199, 0.05) 50%, #f8fafc 100%);
            position: relative;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 24px;
            box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(0, 0, 0, 0.02);
            width: 100%;
            max-width: 440px;
            padding: 40px 36px;
            animation: fadeIn 0.3s ease-out;
        }

        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-logo {
            width: 62px;
            height: 62px;
            background: linear-gradient(135deg, var(--primary), #0284c7);
            color: white;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.28);
        }

        .login-header h2 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 13.5px;
            margin-top: 6px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i.prefix-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
        }

        .input-with-icon .form-control {
            padding-left: 42px;
            padding-right: 42px;
            height: 46px;
            font-size: 14px;
        }

        .toggle-password-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 15px;
            padding: 6px;
            border-radius: 4px;
            transition: color 0.2s;
        }

        .toggle-password-btn:hover {
            color: var(--text-main);
        }

        .quick-accounts-box {
            background: #f8fafc;
            border: 1px dashed var(--light-border);
            border-radius: var(--radius-md);
            padding: 14px;
            margin-top: 24px;
        }

        .quick-accounts-box span {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 10px;
        }

        .quick-acc-btns {
            display: flex;
            gap: 10px;
        }

        .btn-quick-acc {
            flex: 1;
            padding: 9px 12px;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: var(--radius-sm);
            border: 1px solid var(--light-border);
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-quick-acc:hover {
            border-color: var(--primary);
            background: var(--primary-bg);
            color: var(--primary-dark);
            transform: translateY(-1px);
        }

        .login-alert {
            display: none;
            background: #fef2f2;
            border-left: 4px solid var(--danger);
            color: #991b1b;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            margin-bottom: 20px;
            align-items: center;
            gap: 10px;
            animation: fadeIn 0.2s ease-out;
        }

        .btn-logout {
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid #fee2e2;
            background: #fef2f2;
            color: #b91c1c;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
            transform: translateY(-1px);
        }

        /* ========================================================
           PENGATURAN (SETTINGS) & RECEIPT PREVIEW STYLES
           ======================================================== */
        .settings-header {
            margin-bottom: 24px;
        }

        .settings-subnav {
            display: flex;
            gap: 8px;
            background: #f1f5f9;
            padding: 6px;
            border-radius: var(--radius-lg);
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .settings-subnav-btn {
            background: transparent;
            border: none;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .settings-subnav-btn:hover {
            color: var(--text-main);
            background: rgba(255,255,255,0.6);
        }

        .settings-subnav-btn.active {
            background: white;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .settings-panel {
            display: none;
            animation: fadeIn 0.2s ease-out;
        }

        .settings-panel.active {
            display: block;
        }

        .settings-grid-split {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 992px) {
            .settings-grid-split {
                grid-template-columns: 1fr;
            }
        }

        .profile-avatar-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #059669, #0284c7);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
            margin-bottom: 12px;
        }

        /* Thermal Receipt Paper Simulator */
        .thermal-paper {
            background: #ffffff;
            color: #111;
            font-family: 'Courier New', Courier, monospace;
            padding: 18px 14px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1), 0 2px 6px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
            font-size: 11px;
            line-height: 1.4;
            position: relative;
        }

        .thermal-paper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: repeating-linear-gradient(45deg, #cbd5e1, #cbd5e1 5px, transparent 5px, transparent 10px);
            border-radius: 8px 8px 0 0;
        }

        .thermal-divider {
            border: none;
            border-top: 1px dashed #64748b;
            margin: 8px 0;
        }

        .thermal-double-divider {
            border: none;
            border-top: 2px solid #334155;
            margin: 8px 0;
        }

        .badge-role-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        /* Native Dialog for Detail Produk & Bundling */
        dialog.detail-dialog {
            border: none;
            border-radius: 16px;
            padding: 0;
            width: min(640px, 94vw);
            max-height: 90vh;
            margin: auto;
            background: #ffffff;
            color: var(--text-main);
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
        }
        dialog.detail-dialog[open] {
            display: flex;
            flex-direction: column;
        }
        dialog.detail-dialog:modal {
            overscroll-behavior: contain;
        }
        dialog.detail-dialog::backdrop {
            overflow: hidden;
            overscroll-behavior: contain;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
        }
        .bundle-badge-mini {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .bundle-row-form {
            display: grid;
            grid-template-columns: 90px 1fr 1fr auto;
            gap: 8px;
            align-items: center;
            margin-bottom: 8px;
        }
        .bundle-card-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
            border-radius: 10px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- SCREEN 1: LOGIN VIEW                       -->
    <!-- ========================================== -->
    <div id="screen-login" class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fa-solid fa-store"></i>
                </div>
                <h2>NURMART</h2>
                <p>Sistem Kasir POS & Pengelola Toko Modern</p>
            </div>

            <div id="login-alert-box" class="login-alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span id="login-alert-msg">Email atau password salah.</span>
            </div>

            <form id="form-login" onsubmit="handleFormLogin(event)">
                <div class="form-group">
                    <label for="login-email">Alamat Email</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-envelope prefix-icon"></i>
                        <input type="email" id="login-email" class="form-control" placeholder="nama@nurmart.com" value="" required autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="login-password">Password</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-lock prefix-icon"></i>
                        <input type="password" id="login-password" class="form-control" placeholder="Masukkan password" value="" required autocomplete="current-password">
                        <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility()" title="Lihat password">
                            <i id="toggle-password-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" id="btn-submit-login" class="btn-primary" style="width: 100%; height: 46px; justify-content: center; font-size: 14.5px; font-weight: 700; margin-top: 10px;">
                    <i class="fa-solid fa-right-to-bracket"></i> <span id="login-btn-text">Masuk ke Sistem</span>
                </button>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- SCREEN 2: MAIN DASHBOARD & POS             -->
    <!-- ========================================== -->
    <div id="screen-main" style="display: none; flex-direction: column; min-height: 100vh;">

        <!-- Top Navbar -->
        <header class="navbar">
            <a href="#" class="brand-logo">
                <div class="brand-icon">
                    <i class="fa-solid fa-store"></i>
                </div>
                <div class="brand-text">
                    <h1>NURMART</h1>
                    <p>Aplikasi Kasir & Pengelola Toko Kelontong Modern</p>
                </div>
            </a>

            <!-- Navigation Tabs -->
            <nav class="nav-center" id="main-nav">
                <button id="nav-btn-dasbor" class="nav-btn active" onclick="switchTab('dasbor')">
                    <i class="fa-solid fa-chart-pie"></i> Dasbor
                </button>
                <button id="nav-btn-pesanan" class="nav-btn" onclick="switchTab('pesanan')">
                    <i class="fa-solid fa-bell-concierge"></i> Pesanan Online
                    <span id="badge-pesanan-menunggu" style="display:none; background:#ef4444; color:white; font-size:10px; font-weight:800; padding:1px 6px; border-radius:999px; margin-left:4px;">0</span>
                </button>
                <button id="nav-btn-pos" class="nav-btn" onclick="switchTab('pos')">
                    <i class="fa-solid fa-cash-register"></i> Kasir POS
                </button>
                <button id="nav-btn-barang" class="nav-btn" onclick="switchTab('barang')">
                    <i class="fa-solid fa-boxes-stacked"></i> Produk
                </button>
                <button id="nav-btn-belanja" class="nav-btn" onclick="switchTab('belanja')">
                    <i class="fa-solid fa-truck-ramp-box"></i> Belanja Stok
                </button>
                <button id="nav-btn-catatan" class="nav-btn" onclick="switchTab('catatan')" title="Catatan Pesanan Online Marketplace (Shopee, Tokopedia, dll) yang belum datang">
                    <i class="fa-solid fa-clipboard-list"></i> Catatan Marketplace
                    <span id="badge-catatan-belum-datang" style="display:none; background:#ea580c; color:white; font-size:10px; font-weight:800; padding:1px 6px; border-radius:999px; margin-left:4px;">0</span>
                </button>
                <button id="nav-btn-laporan" class="nav-btn" onclick="switchTab('laporan')">
                    <i class="fa-solid fa-file-invoice-dollar"></i> Laba Rugi
                </button>
                <button id="nav-btn-pengaturan" class="nav-btn" onclick="switchTab('pengaturan')">
                    <i class="fa-solid fa-gear"></i> Pengaturan
                </button>
                <a href="/pesan" target="_blank" class="nav-btn" style="color: #059669; background: #ecfdf5; border: 1px solid #10b981;" title="Buka Halaman Pemesanan Publik (Pelanggan)">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Web Pemesanan
                </a>
            </nav>

            <!-- Current User Role & Switcher -->
            <div class="user-status">
                <div style="text-align: right;">
                    <div id="user-display-name" style="font-weight: 700; font-size: 13px;">Haji Mansyur</div>
                    <span id="user-display-role" class="role-badge role-pemilik">👑 Pemilik Toko</span>
                </div>
                <button id="btn-switch-role" class="btn-switch-role" onclick="toggleRole()" title="Klik untuk beralih mode Kasir / Pemilik" style="display:none;">
                    <i class="fa-solid fa-arrows-rotate"></i> Ganti Role
                </button>
                <button class="btn-logout" onclick="logoutUser()" title="Logout dari sistem">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </div>
        </header>

        <!-- Main Workspace Container -->
        <main class="container">

        <!-- ========================================== -->
        <!-- TAB 1: DASBOR RINGKASAN                    -->
        <!-- ========================================== -->
        <section id="tab-dasbor" class="tab-panel active">
            <!-- Warning Banner for Low Stock -->
            <div id="banner-stok-menipis" class="warning-banner" style="display: none;">
                <div class="content">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>
                        <strong>Peringatan Stok Menipis!</strong>
                        <p id="text-stok-menipis" style="font-size: 13px; margin-top: 2px;">Terdapat beberapa produk yang stoknya hampir habis.</p>
                    </div>
                </div>
                <button class="btn-primary" style="background: #d97706;" onclick="switchTab('belanja')">
                    <i class="fa-solid fa-cart-flatbed"></i> Kulakan Sekarang
                </button>
            </div>

            <!-- Metrics Grid -->
            <div class="grid-metrics">
                <div class="metric-card green">
                    <div class="metric-info">
                        <h4>Omset Hari Ini</h4>
                        <div class="value" id="val-omset-hari">Rp 0</div>
                        <small id="val-transaksi-hari" style="color: var(--text-muted); font-size: 12px;">0 Transaksi</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                </div>

                <div class="metric-card blue">
                    <div class="metric-info">
                        <h4>Omset Bulan Ini</h4>
                        <div class="value" id="val-omset-bulan">Rp 0</div>
                        <small id="val-transaksi-bulan" style="color: var(--text-muted); font-size: 12px;">Bulan Berjalan</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>

                <div class="metric-card cyan" onclick="switchTab('pesanan'); setTimeout(() => filterPesananStatus('diproses'), 100);" style="cursor: pointer;" title="Klik untuk lihat pesanan yang sedang diproses">
                    <div class="metric-info">
                        <h4>Pesanan Diproses</h4>
                        <div class="value" id="val-pesanan-diproses-uang">Rp 0</div>
                        <small id="val-pesanan-diproses-count" style="color: var(--text-muted); font-size: 12px;">0 Pesanan berjalan</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-boxes-packing"></i>
                    </div>
                </div>

                <div class="metric-card amber">
                    <div class="metric-info">
                        <h4>Margin Laba Kotor</h4>
                        <div class="value" id="val-margin-bulan">Rp 0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Keuntungan Penjualan</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                </div>

                <div class="metric-card purple">
                    <div class="metric-info">
                        <h4>Modal / Nilai Stok Barang</h4>
                        <div class="value" id="val-modal-barang">Rp 0</div>
                        <small id="val-total-stok-fisik" style="color: var(--text-muted); font-size: 12px;">Uang dalam 0 unit barang</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                </div>

                <div class="metric-card red">
                    <div class="metric-info">
                        <h4>Stok Menipis (&le; 10)</h4>
                        <div class="value" id="val-total-menipis">0</div>
                        <small id="val-total-produk" style="color: var(--text-muted); font-size: 12px;">Dari total 0 produk</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                </div>
            </div>

            <!-- Quick Action Cards & Low Stock Table -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fa-solid fa-bell" style="color: var(--accent);"></i> Daftar Barang yang Perlu Segera Dibelanjakan</h3>
                        <button class="btn-sm-action" onclick="loadDashboard()"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
                    </div>
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Sisa Stok</th>
                                <th>Harga Beli Terakhir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-low-stock-body">
                            <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Memuat data stok...</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="table-header">
                            <h3><i class="fa-solid fa-bolt" style="color: var(--primary);"></i> Aksi Cepat</h3>
                        </div>
                        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
                            Jalankan proses operasional Toko Kelontong langsung dari panel cepat di bawah ini.
                        </p>
                        
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <button class="btn-primary" style="justify-content: flex-start; padding: 14px;" onclick="switchTab('pos')">
                                <i class="fa-solid fa-cash-register" style="font-size: 18px; width: 28px;"></i>
                                <div style="text-align: left;">
                                    <div style="font-weight: 700;">Buka Kasir POS</div>
                                    <small style="opacity: 0.9;">Layani transaksi penjualan pelanggan</small>
                                </div>
                            </button>

                            <button class="btn-primary" style="justify-content: flex-start; padding: 14px; background: #0284c7;" onclick="switchTab('belanja')">
                                <i class="fa-solid fa-dolly" style="font-size: 18px; width: 28px;"></i>
                                <div style="text-align: left;">
                                    <div style="font-weight: 700;">Input Belanja Kulakan</div>
                                    <small style="opacity: 0.9;">Tambah stok barang dari supplier</small>
                                </div>
                            </button>

                            <button class="btn-primary" style="justify-content: flex-start; padding: 14px; background: #64748b;" onclick="openTambahBarangModal()">
                                <i class="fa-solid fa-plus" style="font-size: 18px; width: 28px;"></i>
                                <div style="text-align: left;">
                                    <div style="font-weight: 700;">Tambah Produk Baru</div>
                                    <small style="opacity: 0.9;">Daftarkan barang dagangan baru</small>
                                </div>
                            </button>
                        </div>
                    </div>

                    <div style="background: #f1f5f9; padding: 14px; border-radius: var(--radius-md); margin-top: 20px; font-size: 12px; color: var(--text-muted);">
                        <i class="fa-solid fa-circle-info" style="color: var(--primary);"></i>
                        <strong>Terhubung ke API Laravel 12:</strong> Server aktif pada port <code>8000</code>. Siap diakses oleh mobile Flutter.
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 2: KASIR / POS (POINT OF SALE)         -->
        <!-- ========================================== -->
        <section id="tab-pos" class="tab-panel">
            <div class="pos-grid">
                <!-- Left Panel: Products Browser -->
                <div class="pos-products-panel">
                    <div class="search-bar-wrapper">
                        <div class="search-input-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="pos-search-input" class="search-input" placeholder="Ketik nama barang, scan barcode, atau SKU..." oninput="handlePosSearch()">
                        </div>
                    </div>

                    <!-- Category Chips Filter -->
                    <div id="pos-category-chips" class="category-chips">
                        <button class="cat-chip active" onclick="filterPosCategory(null, this)">Semua Kategori</button>
                    </div>

                    <!-- Product Grid -->
                    <div id="pos-product-grid" class="product-grid">
                        <!-- Loaded dynamically -->
                    </div>
                </div>

                <!-- Right Panel: Shopping Cart -->
                <div class="pos-cart-panel">
                    <div class="cart-header">
                        <h3><i class="fa-solid fa-basket-shopping" style="color: var(--primary);"></i> Keranjang Belanja</h3>
                        <button class="btn-sm-action danger" onclick="clearCart()"><i class="fa-solid fa-trash-can"></i> Kosongkan</button>
                    </div>

                    <div id="pos-cart-items" class="cart-items-container">
                        <div class="cart-empty-state">
                            <i class="fa-solid fa-cart-plus"></i>
                            <p>Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambahkan.</p>
                        </div>
                    </div>

                    <div class="cart-subtotal-section">
                        <div class="cart-summary-line">
                            <span>Total Item</span>
                            <span id="pos-cart-total-qty">0 pcs</span>
                        </div>
                        <div class="cart-total-line">
                            <span>TOTAL BAYAR</span>
                            <span id="pos-cart-total-rp" style="color: var(--primary);">Rp 0</span>
                        </div>
                    </div>

                    <button id="btn-open-payment" class="btn-checkout" onclick="openPaymentModal()" disabled>
                        <i class="fa-solid fa-money-bill-wave"></i> Bayar Sekarang (F8)
                    </button>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 3: MANAJEMEN MASTER PRODUK / BARANG    -->
        <!-- ========================================== -->
        <section id="tab-barang" class="tab-panel">
            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fa-solid fa-boxes-stacked" style="color: var(--primary);"></i> Katalog Produk Toko Kelontong</h3>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" id="barang-search-input" class="form-control" style="width: 250px; padding: 8px 12px;" placeholder="Cari nama / barcode..." oninput="loadMasterBarang()">
                        <button class="btn-primary" onclick="openTambahBarangModal()">
                            <i class="fa-solid fa-plus"></i> Tambah Produk
                        </button>
                    </div>
                </div>

                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>SKU</th>
                            <th>Barcode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="master-barang-tbody">
                        <!-- Loaded dynamically -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 4: BELANJA BARANG / PURCHASING         -->
        <!-- ========================================== -->
        <section id="tab-belanja" class="tab-panel">
            <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 24px;">
                <!-- Form Input Belanja -->
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fa-solid fa-cart-flatbed" style="color: var(--primary);"></i> Input Belanja Kulakan (Tambah Stok)</h3>
                    </div>

                    <form id="form-belanja" onsubmit="handleSimpanBelanja(event)">
                        <div class="form-group">
                            <label>Pilih Supplier *</label>
                            <select id="belanja-supplier-select" class="form-control" required>
                                <option value="">-- Pilih Supplier --</option>
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div class="form-group">
                                <label>Tanggal Belanja *</label>
                                <input type="date" id="belanja-tanggal" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>No. Faktur (Opsional)</label>
                                <input type="text" id="belanja-no-faktur" class="form-control" placeholder="Otomatis jika kosong">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Catatan Pembelian</label>
                            <input type="text" id="belanja-catatan" class="form-control" placeholder="Contoh: Kulakan beras dan minyak">
                        </div>

                        <hr style="border-top: 1px dashed var(--light-border); margin: 16px 0;">

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <label style="font-weight: 700; font-size: 13px; text-transform: uppercase;">Daftar Item yang Dibelanjakan</label>
                            <button type="button" class="btn-sm-action" onclick="addBelanjaRow()">
                                <i class="fa-solid fa-plus"></i> Tambah Item
                            </button>
                        </div>

                        <div id="belanja-items-list" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px;">
                            <!-- Dynamic Belanja Rows -->
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-size: 15px; justify-content: center;">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Transaksi Belanja & Tambah Stok
                        </button>
                    </form>
                </div>

                <!-- Riwayat Belanja Terbaru -->
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fa-solid fa-clock-rotate-left" style="color: #0284c7;"></i> Riwayat Belanja Masuk</h3>
                        <button class="btn-sm-action" onclick="loadRiwayatBelanja()"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
                    </div>

                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>No. Faktur</th>
                                <th>Supplier</th>
                                <th>Tanggal</th>
                                <th>Total Belanja</th>
                                <th>Items</th>
                            </tr>
                        </thead>
                        <tbody id="riwayat-belanja-tbody">
                            <!-- Loaded dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 5: LAPORAN LABA RUGI & RIWAYAT NOTA    -->
        <!-- ========================================== -->
        <section id="tab-laporan" class="tab-panel">
            <!-- Filter Bar -->
            <div class="table-card" style="margin-bottom: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                    <div>
                        <h3 style="font-size: 17px; font-weight: 700;"><i class="fa-solid fa-filter" style="color: var(--primary);"></i> Filter Periode Laporan Laba Rugi</h3>
                        <p style="font-size: 12px; color: var(--text-muted);">Hitung omset penjualan, modal HPP produk, dan laba kotor toko.</p>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="date" id="laporan-start-date" class="form-control" style="width: auto;">
                        <span>s/d</span>
                        <input type="date" id="laporan-end-date" class="form-control" style="width: auto;">
                        <button class="btn-primary" onclick="loadLabaRugiReport()">
                            <i class="fa-solid fa-chart-column"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Financial Summary Cards -->
            <div class="grid-metrics">
                <div class="metric-card green">
                    <div class="metric-info">
                        <h4>Total Omset Penjualan</h4>
                        <div class="value" id="lap-val-penjualan">Rp 0</div>
                        <small id="lap-val-breakdown" style="color: var(--text-muted); font-size: 12px;">Tunai / QRIS</small>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-cash-register"></i></div>
                </div>

                <div class="metric-card amber">
                    <div class="metric-info">
                        <h4>HPP Barang Terjual</h4>
                        <div class="value" id="lap-val-hpp">Rp 0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Modal Pokok Barang</small>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-tags"></i></div>
                </div>

                <div class="metric-card blue">
                    <div class="metric-info">
                        <h4>Laba Kotor Toko</h4>
                        <div class="value" id="lap-val-laba">Rp 0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Omset - HPP Terjual</small>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-wallet"></i></div>
                </div>

                <div class="metric-card red">
                    <div class="metric-info">
                        <h4>Total Belanja Kulakan</h4>
                        <div class="value" id="lap-val-belanja">Rp 0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Pengeluaran ke Supplier</small>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-truck-moving"></i></div>
                </div>
            </div>

            <!-- Riwayat Penjualan / Nota -->
            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fa-solid fa-receipt" style="color: var(--primary);"></i> Riwayat Transaksi Penjualan & Cetak Struk PDF</h3>
                    <button class="btn-sm-action" onclick="loadRiwayatPenjualan()"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
                </div>

                <table class="app-table">
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal & Waktu</th>
                            <th>Kasir</th>
                            <th>Metode Bayar</th>
                            <th>Total Belanja</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Struk PDF</th>
                        </tr>
                    </thead>
                    <tbody id="riwayat-penjualan-tbody">
                        <!-- Loaded dynamically -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 6: PENGATURAN USER, TOKO, ALAMAT & TELP-->
        <!-- ========================================== -->
        <section id="tab-pengaturan" class="tab-panel">
            <div class="settings-header">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 8px;">
                    <div>
                        <h2 style="font-size: 22px; font-weight: 800; color: var(--text-main);">
                            <i class="fa-solid fa-sliders" style="color: var(--primary);"></i> Pengaturan Sistem & Akun
                        </h2>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 2px;">
                            Kelola profil pribadi, nomor telepon, alamat, informasi toko untuk cetak struk, serta manajemen akun kasir.
                        </p>
                    </div>
                    <div id="settings-role-indicator">
                        <!-- Role indicator will be rendered here -->
                    </div>
                </div>

                <!-- Sub-Navigation Pills -->
                <div class="settings-subnav">
                    <button class="settings-subnav-btn active" onclick="switchSettingsSubTab('profile')">
                        <i class="fa-solid fa-id-card"></i> Profil & Kontak Saya
                    </button>
                    <button class="settings-subnav-btn" onclick="switchSettingsSubTab('store')">
                        <i class="fa-solid fa-shop"></i> Pengaturan Toko & Kontak Struk
                    </button>
                    <button class="settings-subnav-btn" id="btn-subnav-users" onclick="switchSettingsSubTab('users')">
                        <i class="fa-solid fa-users-gear"></i> Kelola Kasir & Pengguna
                    </button>
                </div>
            </div>

            <!-- SUB-TAB 1: PROFIL & KONTAK PENGGUNA -->
            <div id="subtab-profile" class="settings-panel active">
                <div class="table-card" style="max-width: 850px; margin: 0 auto 24px auto;">
                    <div style="display: flex; align-items: center; gap: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--light-border); margin-bottom: 24px;">
                        <div class="profile-avatar-circle" id="profile-avatar-char">U</div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <h3 id="profile-card-name" style="font-size: 18px; font-weight: 800;">Memuat Nama...</h3>
                                <span id="profile-card-role" class="badge-role-pill role-pemilik">Pemilik</span>
                            </div>
                            <p id="profile-card-email" style="font-size: 13px; color: var(--text-muted); margin-top: 2px;">user@nurmart.com</p>
                            <div style="margin-top: 6px; font-size: 12px; color: var(--text-muted);">
                                <i class="fa-solid fa-calendar-days"></i> Terdaftar sejak: <span id="profile-card-created">-</span>
                            </div>
                        </div>
                    </div>

                    <form id="form-profile-settings" onsubmit="saveProfileSettings(event)">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                            <div class="form-group">
                                <label><i class="fa-solid fa-user"></i> Nama Lengkap <span style="color: var(--danger);">*</span></label>
                                <input type="text" id="setting-user-name" class="form-control" required placeholder="Contoh: Haji Mansyur">
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-envelope"></i> Alamat Email <span style="color: var(--danger);">*</span></label>
                                <input type="email" id="setting-user-email" class="form-control" required placeholder="user@nurmart.com">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                            <div class="form-group">
                                <label><i class="fa-solid fa-phone"></i> Nomor Telepon / WhatsApp</label>
                                <input type="tel" id="setting-user-telepon" class="form-control" placeholder="Contoh: 0812-3456-7890">
                                <small style="font-size: 11px; color: var(--text-muted);">Digunakan untuk kontak konfirmasi dan koordinasi toko.</small>
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-map-location-dot"></i> Alamat Tempat Tinggal</label>
                                <textarea id="setting-user-alamat" class="form-control" rows="3" placeholder="Contoh: Dusun Krajan RT 02 RW 01, Sumber, Majalengka"></textarea>
                            </div>
                        </div>

                        <!-- Ganti Password Box -->
                        <div style="background: #f8fafc; border: 1px solid var(--light-border); border-radius: var(--radius-md); padding: 18px; margin-top: 16px; margin-bottom: 24px;">
                            <h4 style="font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 12px;">
                                <i class="fa-solid fa-key" style="color: var(--accent);"></i> Ganti Kata Sandi (Opsional)
                            </h4>
                            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 14px;">
                                Kosongkan jika Anda tidak ingin mengubah password akun saat ini.
                            </p>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Password Saat Ini (Lama)</label>
                                    <input type="password" id="setting-user-old-password" class="form-control" placeholder="Masukkan password saat ini">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Password Baru (Minimal 6 karakter)</label>
                                    <input type="password" id="setting-user-new-password" class="form-control" placeholder="Masukkan password baru">
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: flex-end; gap: 12px;">
                            <button type="button" class="btn-sm-action" onclick="loadProfileSettings()">
                                <i class="fa-solid fa-arrows-rotate"></i> Reset
                            </button>
                            <button type="submit" id="btn-save-profile" class="btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Profil Saya
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- SUB-TAB 2: PENGATURAN INFORMASI TOKO & STRUK (ALAMAT & NO TELP TOKO) -->
            <div id="subtab-store" class="settings-panel">
                <div class="settings-grid-split">
                    <!-- Kolom Kiri: Form Pengaturan Toko -->
                    <div class="table-card">
                        <div class="table-header" style="margin-bottom: 18px;">
                            <div>
                                <h3 style="font-size: 16px; font-weight: 800;">
                                    <i class="fa-solid fa-store" style="color: var(--primary);"></i> Identitas & Kontak Toko
                                </h3>
                                <p style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                    Data ini akan otomatis muncul pada struk belanja PDF dan identitas toko.
                                </p>
                            </div>
                        </div>

                        <div id="alert-store-kasir-readonly" style="display: none; background: #fef3c7; border: 1px solid #fde68a; color: #92400e; padding: 12px; border-radius: var(--radius-md); font-size: 12px; margin-bottom: 16px;">
                            <i class="fa-solid fa-circle-info"></i> <strong>Mode Hanya Baca:</strong> Hanya akun dengan hak akses <strong>Pemilik</strong> yang dapat mengubah informasi toko dan nota.
                        </div>

                        <form id="form-store-settings" onsubmit="saveStoreSettings(event)">
                            <div class="form-group">
                                <label><i class="fa-solid fa-building"></i> Nama Toko <span style="color: var(--danger);">*</span></label>
                                <input type="text" id="setting-store-name" class="form-control" required placeholder="Contoh: TOKO KELONTONG NURMART" oninput="updateLiveReceiptPreview()">
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-tag"></i> Slogan / Tagline Toko</label>
                                <input type="text" id="setting-store-slogan" class="form-control" placeholder="Contoh: Sedia Sembako & Kebutuhan Rumah Tangga Terlengkap" oninput="updateLiveReceiptPreview()">
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-phone-volume"></i> Nomor Telepon / Layanan Pelanggan Toko <span style="color: var(--danger);">*</span></label>
                                <input type="tel" id="setting-store-phone" class="form-control" required placeholder="Contoh: 0812-3456-7890" oninput="updateLiveReceiptPreview()">
                                <small style="font-size: 11px; color: var(--text-muted);">Dicetak di bagian header dan footer nota struk.</small>
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-location-dot"></i> Alamat Lengkap Toko <span style="color: var(--danger);">*</span></label>
                                <textarea id="setting-store-address" class="form-control" rows="3" required placeholder="Contoh: Jogodayoh RT 02 RW 01, Sedia Sembako & Kebutuhan Rumah Tangga" oninput="updateLiveReceiptPreview()"></textarea>
                                <small style="font-size: 11px; color: var(--text-muted);">Alamat toko yang tercetak di kertas thermal struk kasir.</small>
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-receipt"></i> Pesan Kaki Struk (Footer Nota)</label>
                                <textarea id="setting-store-footer" class="form-control" rows="2" placeholder="Contoh: Barang yang sudah dibeli tidak dapat ditukar/dikembalikan. Terima kasih atas kunjungan Anda!" oninput="updateLiveReceiptPreview()"></textarea>
                            </div>

                            <div id="btn-save-store-container" style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px;">
                                <button type="button" class="btn-sm-action" onclick="loadStoreSettings()">
                                    <i class="fa-solid fa-arrows-rotate"></i> Muat Ulang
                                </button>
                                <button type="submit" id="btn-save-store" class="btn-primary">
                                    <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan Toko
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Kolom Kanan: Pratinjau Realtime Thermal Receipt -->
                    <div>
                        <div style="font-size: 13px; font-weight: 700; margin-bottom: 8px; color: var(--text-muted); display: flex; align-items: center; justify-content: space-between;">
                            <span><i class="fa-solid fa-receipt"></i> Pratinjau Struk Thermal (80mm)</span>
                            <span style="font-size: 11px; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 12px; font-weight: 600;">Live Update</span>
                        </div>

                        <div class="thermal-paper">
                            <div style="text-align: center; margin-bottom: 6px;">
                                <div id="preview-store-name" style="font-size: 13px; font-weight: bold; margin-bottom: 2px;">TOKO KELONTONG NURMART</div>
                                <div id="preview-store-slogan" style="font-size: 9px; color: #444; margin-bottom: 2px;">Sedia Sembako & Kebutuhan Rumah Tangga</div>
                                <div id="preview-store-address" style="font-size: 9px; line-height: 1.3;">Jogodayoh RT 02, Sedia Sembako</div>
                                <div id="preview-store-phone" style="font-size: 9px; font-weight: bold; margin-top: 2px;">Telp / WA: 0812-3456-7890</div>
                            </div>

                            <hr class="thermal-divider">

                            <div style="display: flex; justify-content: space-between; font-size: 9.5px;">
                                <span>No. Nota</span>
                                <span style="font-weight: bold;">NOTA-202609-0012</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 9.5px;">
                                <span>Tanggal</span>
                                <span>24/09/2026 14:30</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 9.5px;">
                                <span>Kasir</span>
                                <span>Siti Aminah</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 9.5px;">
                                <span>Metode</span>
                                <span style="font-weight: bold;">TUNAI</span>
                            </div>

                            <hr class="thermal-divider">

                            <!-- Contoh Item Belanja -->
                            <div style="font-size: 9.5px;">
                                <div style="font-weight: bold;">Beras Pandan Wangi 5kg</div>
                                <div style="display: flex; justify-content: space-between; color: #555;">
                                    <span>1 x Rp 76.000</span>
                                    <span style="font-weight: bold; color: #111;">Rp 76.000</span>
                                </div>
                            </div>
                            <div style="font-size: 9.5px; margin-top: 4px;">
                                <div style="font-weight: bold;">Minyak Goreng 2L</div>
                                <div style="display: flex; justify-content: space-between; color: #555;">
                                    <span>2 x Rp 34.000</span>
                                    <span style="font-weight: bold; color: #111;">Rp 68.000</span>
                                </div>
                            </div>

                            <hr class="thermal-divider">

                            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 11px;">
                                <span>TOTAL</span>
                                <span>Rp 144.000</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 9.5px;">
                                <span>Bayar (TUNAI)</span>
                                <span>Rp 150.000</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 9.5px;">
                                <span>Kembalian</span>
                                <span>Rp 6.000</span>
                            </div>

                            <hr class="thermal-double-divider">

                            <div style="text-align: center; font-size: 8.5px; color: #333; line-height: 1.4;">
                                *** TERIMA KASIH ATAS KUNJUNGAN ANDA ***<br>
                                <span id="preview-store-footer">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</span><br>
                                <span id="preview-store-footer-phone">Layanan Pelanggan: 0812-3456-7890</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUB-TAB 3: MANAJEMEN KASIR & PENGGUNA (ROLE: PEMILIK) -->
            <div id="subtab-users" class="settings-panel">
                <div class="table-card">
                    <div class="table-header">
                        <div>
                            <h3 style="font-size: 16px; font-weight: 800;">
                                <i class="fa-solid fa-users" style="color: var(--primary);"></i> Daftar Akun Kasir & Pengguna
                            </h3>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                Kelola staf kasir dan pemilik yang memiliki akses ke aplikasi POS & server backend.
                            </p>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <input type="text" id="search-users-input" class="form-control" placeholder="Cari nama/email/telepon..." style="width: 220px;" oninput="filterUsersList()">
                            <button class="btn-primary" onclick="openModalAddUser()">
                                <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
                            </button>
                        </div>
                    </div>

                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Nomor Telepon</th>
                                <th>Alamat</th>
                                <th>Tgl Dibuat</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="users-tbody">
                            <!-- Loaded dynamically via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 7: MANAJEMEN PESANAN ONLINE PELANGGAN  -->
        <!-- ========================================== -->
        <section id="tab-pesanan" class="tab-panel">
            <!-- Metrics & Filter Summary -->
            <div class="grid-metrics" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 20px;">
                <div class="metric-card amber" onclick="filterPesananStatus('menunggu')" style="cursor: pointer;">
                    <div class="metric-info">
                        <h4>Menunggu Konfirmasi</h4>
                        <div class="value" id="val-pesanan-menunggu">0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Perlu segera dicek</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>

                <div class="metric-card blue" onclick="filterPesananStatus('diproses')" style="cursor: pointer;">
                    <div class="metric-info">
                        <h4>Sedang Diproses</h4>
                        <div class="value" id="val-pesanan-diproses">0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Disiapkan/Diantar</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-boxes-packing"></i>
                    </div>
                </div>

                <div class="metric-card green" onclick="filterPesananStatus('selesai')" style="cursor: pointer;">
                    <div class="metric-info">
                        <h4>Pesanan Selesai</h4>
                        <div class="value" id="val-pesanan-selesai">0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Transaksi Berhasil</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>

                <div class="metric-card red" onclick="filterPesananStatus('dibatalkan')" style="cursor: pointer;">
                    <div class="metric-info">
                        <h4>Pesanan Dibatalkan</h4>
                        <div class="value" id="val-pesanan-dibatalkan">0</div>
                        <small style="color: var(--text-muted); font-size: 12px;">Stok otomatis kembali</small>
                    </div>
                    <div class="metric-icon">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                </div>
            </div>

            <!-- Orders Card Grid -->
            <div class="table-card">
                <div class="table-header" style="flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
                    <div>
                        <h3 style="font-size: 17px; font-weight: 800;">
                            <i class="fa-solid fa-bell-concierge" style="color: var(--primary);"></i> Cek Pesanan Masuk (Online)
                        </h3>
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                            Kelola pesanan dari halaman publik. Stok produk otomatis dipotong saat dipesan dan bertambah kembali bila dibatalkan.
                        </p>
                    </div>

                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <div style="position: relative;">
                            <input type="text" id="search-pesanan-input" class="form-control" placeholder="Cari pemesan / no order..." style="width: 220px; padding-left: 32px;" oninput="filterPesananList()">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px;"></i>
                        </div>

                        <select id="filter-pesanan-status-select" class="form-control" style="width: 170px;" onchange="filterPesananStatus(this.value)">
                            <option value="semua">Semua Status</option>
                            <option value="menunggu">Menunggu Konfirmasi</option>
                            <option value="diproses">Sedang Diproses</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>

                        <button class="btn-sm-action" onclick="loadPesananTab()" title="Muat ulang data pesanan">
                            <i class="fa-solid fa-arrows-rotate"></i> Refresh
                        </button>
                    </div>
                </div>

                <!-- Cards Grid -->
                <div id="pesanan-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 16px;">
                    <!-- Loaded via JS -->
                </div>

                <!-- Fallback empty/loading state -->
                <div id="pesanan-empty-state" style="display: none; text-align: center; padding: 48px 20px; color: var(--text-muted);">
                    <i class="fa-solid fa-bell-slash" style="font-size: 42px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                    <p style="font-size: 15px; font-weight: 600;">Tidak ada pesanan</p>
                    <p style="font-size: 13px;">Belum ada data pesanan yang sesuai filter.</p>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 8: CATATAN PESANAN MARKETPLACE (TINYMCE) -->
        <!-- ========================================== -->
        <section id="tab-catatan" class="tab-panel">
            <!-- Metric Cards -->
            <div class="grid-metrics">
                <div class="metric-card amber">
                    <div class="metric-info">
                        <h4>Total Catatan Belanja</h4>
                        <div class="value" id="catatan-metric-total">0</div>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                </div>
                <div class="metric-card red">
                    <div class="metric-info">
                        <h4>Belum Datang / Disiapkan</h4>
                        <div class="value" id="catatan-metric-belum-datang">0</div>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-box-archive"></i></div>
                </div>
                <div class="metric-card blue">
                    <div class="metric-info">
                        <h4>Sedang Dalam Perjalanan</h4>
                        <div class="value" id="catatan-metric-dalam-perjalanan">0</div>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-truck-fast"></i></div>
                </div>
                <div class="metric-card green">
                    <div class="metric-info">
                        <h4>Selesai / Diterima Toko</h4>
                        <div class="value" id="catatan-metric-selesai">0</div>
                    </div>
                    <div class="metric-icon"><i class="fa-solid fa-circle-check"></i></div>
                </div>
            </div>

            <!-- Banner Marketplace Reminder -->
            <div style="background: linear-gradient(135deg, #fff7ed, #ffedd5); border: 1px solid #fed7aa; border-radius: var(--radius-lg); padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; color: #9a3412;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #ea580c; color: white; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 4px 10px rgba(234, 88, 12, 0.25);">
                        <i class="fa-solid fa-cart-flatbed"></i>
                    </div>
                    <div>
                        <strong style="font-size: 15px; display: block; margin-bottom: 2px;">Pantau Pesanan Masuk Shopee, Tokopedia &amp; Marketplace Lain</strong>
                        <p style="font-size: 12.5px; margin: 0; color: #c2410c;">Gunakan TinyMCE Rich Text Editor untuk mencatat daftar barang pesanan restok online, nomor resi kurir, tabel rincian item, dan checklist penerimaan barang saat kurir tiba.</p>
                    </div>
                </div>
                <button type="button" class="btn-primary" style="background: #ea580c; white-space: nowrap;" onclick="openModalCatatan()">
                    <i class="fa-solid fa-plus"></i> Tulis Catatan Baru
                </button>
            </div>

            <!-- Table Card / Grid Container -->
            <div class="table-card">
                <div class="table-header">
                    <h3>
                        <i class="fa-solid fa-clipboard-check" style="color: #ea580c;"></i>
                        <span>Daftar Catatan Pesanan Belanja Online</span>
                    </h3>

                    <!-- Filter Controls -->
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <div style="position: relative;">
                            <input type="text" id="search-catatan-input" class="form-control" placeholder="Cari judul, resi, toko..." style="width: 220px; padding-left: 32px;" oninput="filterCatatanList()">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px;"></i>
                        </div>

                        <select id="filter-catatan-marketplace-select" class="form-control" style="width: 160px;" onchange="filterCatatanMarketplace(this.value)">
                            <option value="semua">Semua Marketplace</option>
                            <option value="Shopee">🟠 Shopee</option>
                            <option value="Tokopedia">🟢 Tokopedia</option>
                            <option value="TikTok Shop">⚫ TikTok Shop</option>
                            <option value="Lazada">🔵 Lazada</option>
                            <option value="Blibli">🔷 Blibli</option>
                            <option value="Lainnya">📦 Lainnya / Grosir</option>
                        </select>

                        <select id="filter-catatan-status-select" class="form-control" style="width: 170px;" onchange="filterCatatanStatus(this.value)">
                            <option value="semua">Semua Status</option>
                            <option value="belum_datang">⏳ Belum Datang</option>
                            <option value="dalam_perjalanan">🚚 Dalam Perjalanan</option>
                            <option value="sebagian_datang">📦 Sebagian Datang</option>
                            <option value="selesai">✅ Selesai / Diterima</option>
                            <option value="dibatalkan">❌ Dibatalkan</option>
                        </select>

                        <button class="btn-sm-action" onclick="loadCatatanTab()" title="Muat ulang data catatan">
                            <i class="fa-solid fa-arrows-rotate"></i> Refresh
                        </button>
                    </div>
                </div>

                <!-- Cards Grid -->
                <div id="catatan-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 18px;">
                    <!-- Loaded via JS -->
                </div>

                <!-- Fallback empty/loading state -->
                <div id="catatan-empty-state" style="display: none; text-align: center; padding: 50px 20px; color: var(--text-muted);">
                    <div style="width: 70px; height: 70px; background: #fff7ed; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; color: #ea580c; margin-bottom: 14px;">
                        <i class="fa-solid fa-clipboard"></i>
                    </div>
                    <p style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 4px;">Belum Ada Catatan Pesanan</p>
                    <p style="font-size: 13px; max-width: 420px; margin: 0 auto 16px;">Tulis catatan pesanan online dari Shopee, Tokopedia, TikTok Shop, dll. yang sedang menunggu pengiriman kurir.</p>
                    <button type="button" class="btn-primary" style="background: #ea580c;" onclick="openModalCatatan()">
                        <i class="fa-solid fa-plus"></i> Buat Catatan Pertama
                    </button>
                </div>
            </div>
        </section>

    </main>

    <!-- ========================================== -->
    <!-- MODAL 1: PEMBAYARAN KASIR POS             -->
    <!-- ========================================== -->
    <div id="modal-payment" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-wallet" style="color: var(--primary);"></i> Konfirmasi Pembayaran POS</h3>
                <button class="modal-close" onclick="closeModal('modal-payment')">&times;</button>
            </div>
            <div class="modal-body">
                <div style="background: var(--primary-bg); padding: 16px; border-radius: var(--radius-md); text-align: center; margin-bottom: 20px;">
                    <span style="font-size: 13px; color: var(--primary-dark); font-weight: 600;">TOTAL HARUS DIBAYAR</span>
                    <div id="modal-payment-total" style="font-size: 28px; font-weight: 800; color: var(--primary-dark); margin-top: 4px;">Rp 0</div>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <div style="display: flex; gap: 10px;">
                        <button type="button" id="pay-mode-tunai" class="btn-primary" style="flex: 1; justify-content: center;" onclick="setPaymentMode('tunai')">
                            <i class="fa-solid fa-money-bill-1-wave"></i> TUNAI
                        </button>
                        <button type="button" id="pay-mode-qris" class="btn-sm-action" style="flex: 1; justify-content: center; font-weight: 700;" onclick="setPaymentMode('qris')">
                            <i class="fa-solid fa-qrcode"></i> QRIS
                        </button>
                    </div>
                </div>

                <!-- Cash input section -->
                <div id="section-pay-tunai">
                    <div class="form-group">
                        <label>Jumlah Uang Diterima (Rp)</label>
                        <input type="number" id="input-jumlah-bayar" class="form-control" style="font-size: 18px; font-weight: 700;" placeholder="0" oninput="calculateKembalian()">
                        
                        <!-- Quick Cash Shortcut Chips -->
                        <div class="quick-cash-chips">
                            <button type="button" class="cash-chip" onclick="setCashExact()">Uang Pas</button>
                            <button type="button" class="cash-chip" onclick="addCash(10000)">+10.000</button>
                            <button type="button" class="cash-chip" onclick="addCash(20000)">+20.000</button>
                            <button type="button" class="cash-chip" onclick="addCash(50000)">+50.000</button>
                            <button type="button" class="cash-chip" onclick="addCash(100000)">+100.000</button>
                        </div>
                    </div>

                    <div style="background: #f8fafc; border: 1px dashed var(--light-border); padding: 14px; border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 600; font-size: 14px;">KEMBALIAN:</span>
                        <span id="display-kembalian" style="font-size: 20px; font-weight: 800; color: var(--primary);">Rp 0</span>
                    </div>
                </div>

                <!-- QRIS Section -->
                <div id="section-pay-qris" style="display: none; text-align: center; padding: 14px; background: #f8fafc; border-radius: var(--radius-md);">
                    <i class="fa-solid fa-qrcode" style="font-size: 80px; color: var(--text-main); margin-bottom: 8px;"></i>
                    <p style="font-size: 13px; font-weight: 600;">Scan QRIS Toko Kelontong NURMART</p>
                    <small style="color: var(--text-muted);">Mendukung GoPay, OVO, Dana, ShopeePay, BCA, dll.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-sm-action" onclick="closeModal('modal-payment')">Batal</button>
                <button type="button" id="btn-submit-penjualan" class="btn-primary" onclick="submitPenjualan()">
                    <i class="fa-solid fa-check"></i> Selesaikan Transaksi
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 2: NOTA SELESAI & CETAK STRUK PDF   -->
    <!-- ========================================== -->
    <div id="modal-success-nota" class="modal-overlay">
        <div class="modal-box" style="text-align: center;">
            <div class="modal-body" style="padding: 36px 24px;">
                <div style="width: 72px; height: 72px; background: var(--primary-bg); color: var(--primary); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; margin-bottom: 16px;">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h3 style="font-size: 22px; font-weight: 800; margin-bottom: 4px;">Transaksi Berhasil Disimpan!</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px;">
                    Stok barang otomatis berkurang dan transaksi tercatat di database.
                </p>

                <div style="background: #f8fafc; border: 1px solid var(--light-border); border-radius: var(--radius-md); padding: 16px; margin-bottom: 24px; text-align: left;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 13px;">
                        <span style="color: var(--text-muted);">No. Nota:</span>
                        <strong id="success-no-nota">PJ-XXXXXXXX-XXXX</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 13px;">
                        <span style="color: var(--text-muted);">Total Belanja:</span>
                        <strong id="success-total">Rp 0</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px;">
                        <span style="color: var(--text-muted);">Kembalian:</span>
                        <strong id="success-kembalian" style="color: var(--primary);">Rp 0</strong>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a id="btn-download-pdf-receipt" href="#" target="_blank" class="btn-primary" style="justify-content: center; padding: 13px; font-size: 14px;">
                        <i class="fa-solid fa-file-pdf"></i> Unduh / Cetak Struk PDF
                    </a>
                    <button class="btn-sm-action" style="justify-content: center; padding: 11px;" onclick="closeModal('modal-success-nota')">
                        Kembali ke Kasir (Transaksi Baru)
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 3: TAMBAH / EDIT BARANG             -->
    <!-- ========================================== -->
    <div id="modal-barang" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modal-barang-title"><i class="fa-solid fa-box-open" style="color: var(--primary);"></i> Tambah Produk Baru</h3>
                <button class="modal-close" onclick="closeModal('modal-barang')">&times;</button>
            </div>
            <form id="form-barang" onsubmit="handleSaveBarang(event)">
                <input type="hidden" id="barang-id">
                <div class="modal-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group">
                            <label>Kode SKU *</label>
                            <input type="text" id="input-barang-sku" class="form-control" required placeholder="Contoh: BRG-0006">
                        </div>
                        <div class="form-group">
                            <label>Barcode Scanner</label>
                            <input type="text" id="input-barang-barcode" class="form-control" placeholder="Contoh: 89912345678">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Produk / Barang *</label>
                        <input type="text" id="input-barang-nama" class="form-control" required placeholder="Contoh: Kopi Kapal Api 65g">
                    </div>

                    <div class="form-group">
                        <label>Kategori Produk *</label>
                        <select id="input-barang-kategori" class="form-control" required>
                            <!-- Dynamic Categories -->
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group">
                            <label>Harga Beli (Modal) *</label>
                            <input type="number" id="input-barang-beli" class="form-control" required placeholder="0">
                        </div>
                        <div class="form-group">
                            <label>Harga Jual *</label>
                            <input type="number" id="input-barang-jual" class="form-control" required placeholder="0">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group">
                            <label>Stok Awal</label>
                            <input type="number" id="input-barang-stok" class="form-control" value="0">
                        </div>
                        <div class="form-group">
                            <label>Satuan *</label>
                            <input type="text" id="input-barang-satuan" class="form-control" required value="pcs" placeholder="pcs, kg, dus, botol">
                        </div>
                    </div>

                    <!-- Aturan Harga Bundling -->
                    <div class="form-group" style="background: #f8fafc; border: 1px solid var(--light-border); border-radius: 10px; padding: 12px; margin-bottom: 14px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <label style="margin: 0; font-weight: 700; color: var(--text-main);">
                                <i class="fa-solid fa-tags" style="color: var(--primary);"></i> Harga Bundling (Opsional)
                            </label>
                            <button type="button" class="btn-sm-action" onclick="addBundleFormRow()" style="font-size: 12px; padding: 4px 10px;">
                                <i class="fa-solid fa-plus"></i> Tambah Paket
                            </button>
                        </div>
                        <p style="font-size: 11px; color: var(--text-muted); margin: 0 0 10px;">Contoh: Ecer 3.000, jika beli 5 pcs menjadi 14.000.</p>
                        <div id="barang-bundles-container"></div>
                    </div>

                    <!-- Upload / Edit Gambar Produk -->
                    <div class="form-group" style="margin-top: 4px;">
                        <label>Foto Produk</label>

                        <!-- [EDIT MODE] Gambar Lama yang sudah tersimpan -->
                        <div id="gambar-existing-wrap" style="display:none; background:#f0fdf4; border:1.5px solid #86efac; border-radius:var(--radius-md); padding:14px; margin-bottom:10px;">
                            <div style="font-size:12px; font-weight:700; color:#15803d; margin-bottom:10px; display:flex; align-items:center; gap:6px;">
                                <i class="fa-solid fa-circle-check"></i> Gambar Produk Saat Ini
                            </div>
                            <div style="display:flex; align-items:center; gap:14px;">
                                <img id="gambar-existing-img" src="" alt="Gambar saat ini" style="width:80px; height:80px; object-fit:cover; border-radius:10px; border:1px solid #86efac; flex-shrink:0;">
                                <div style="flex:1;">
                                    <p style="font-size:12px; color:#15803d; margin-bottom:10px;">Gambar ini tersimpan di server. Upload gambar baru untuk menggantinya, atau hapus gambar ini.</p>
                                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <button type="button" onclick="triggerGantiGambar()" style="display:inline-flex;align-items:center;gap:6px;background:#0284c7;color:white;border:none;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:700;cursor:pointer;">
                                            <i class="fa-solid fa-image"></i> Ganti Gambar
                                        </button>
                                        <button type="button" id="btn-hapus-gambar-existing" onclick="hapusGambarProduk()" style="display:inline-flex;align-items:center;gap:6px;background:#ef4444;color:white;border:none;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:700;cursor:pointer;">
                                            <i class="fa-solid fa-trash"></i> Hapus Gambar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Area Upload (selalu tampil di mode tambah; di mode edit tampil setelah klik Ganti) -->
                        <div id="gambar-upload-area" style="border: 2px dashed var(--light-border); border-radius: var(--radius-md); padding: 16px; text-align: center; cursor: pointer; transition: border-color 0.2s;" onclick="document.getElementById('input-barang-gambar').click()" ondragover="event.preventDefault(); this.style.borderColor='var(--primary)'" ondragleave="this.style.borderColor='var(--light-border)'" ondrop="handleGambarDrop(event)">
                            <div id="gambar-preview-wrap" style="display:none; position:relative; display:inline-block;">
                                <img id="gambar-preview-img" src="" alt="Preview" style="max-height:120px; max-width:100%; border-radius:8px; object-fit:cover;">
                                <button type="button" onclick="clearGambarInput(event)" style="position:absolute;top:-8px;right:-8px;background:var(--danger);color:white;border:none;border-radius:50%;width:22px;height:22px;cursor:pointer;font-size:12px;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <div id="gambar-upload-placeholder">
                                <i class="fa-solid fa-cloud-arrow-up" style="font-size:28px; color:var(--text-muted); margin-bottom:8px;"></i>
                                <p style="color:var(--text-muted); font-size:13px; margin:0;">Klik atau drag &amp; drop gambar di sini</p>
                                <p style="color:var(--text-muted); font-size:11px; margin:4px 0 0;">JPG, PNG, WebP — maks. 2MB</p>
                            </div>
                        </div>
                        <input type="file" id="input-barang-gambar" accept="image/jpeg,image/png,image/jpg,image/webp" style="display:none;" onchange="handleGambarChange(event)">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-sm-action" onclick="closeModal('modal-barang')">Batal</button>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-save"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL DETAIL PRODUK & BUNDLING             -->
    <!-- ========================================== -->
    <dialog id="modal-detail-barang" class="detail-dialog" closedby="any" aria-labelledby="detail-barang-title">
        <div class="modal-header">
            <h3 id="detail-barang-title"><i class="fa-solid fa-box-open" style="color: var(--primary);"></i> Detail Produk</h3>
            <form method="dialog" style="margin:0;">
                <button type="submit" class="modal-close" aria-label="Tutup">&times;</button>
            </form>
        </div>
        <div class="modal-body" id="detail-barang-body" style="overflow-y: auto;">
            <!-- Loaded dynamically -->
        </div>
        <div class="modal-footer">
            <form method="dialog" style="margin:0;">
                <button type="submit" class="btn-sm-action" autofocus>Tutup</button>
            </form>
        </div>
    </dialog>

    <!-- ========================================== -->
    <!-- MODAL 4: TAMBAH / EDIT PENGGUNA & KASIR    -->
    <!-- ========================================== -->
    <div id="modal-user" class="modal-overlay">
        <div class="modal-box" style="max-width: 540px;">
            <div class="modal-header">
                <h3 id="modal-user-title"><i class="fa-solid fa-user-plus" style="color: var(--primary);"></i> Tambah Pengguna Baru</h3>
                <button class="modal-close" onclick="closeModal('modal-user')">&times;</button>
            </div>
            <form id="form-user-modal" onsubmit="saveUserModal(event)">
                <input type="hidden" id="modal-user-id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Lengkap <span style="color: var(--danger);">*</span></label>
                        <input type="text" id="modal-user-name" class="form-control" required placeholder="Contoh: Siti Aminah">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label>Alamat Email <span style="color: var(--danger);">*</span></label>
                            <input type="email" id="modal-user-email" class="form-control" required placeholder="kasir@nurmart.com">
                        </div>
                        <div class="form-group">
                            <label>Hak Akses / Role <span style="color: var(--danger);">*</span></label>
                            <select id="modal-user-role" class="form-control" required>
                                <option value="kasir">Kasir (POS & Belanja)</option>
                                <option value="pemilik">Pemilik Toko (Akses Penuh)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-phone"></i> Nomor Telepon / WA</label>
                        <input type="tel" id="modal-user-telepon" class="form-control" placeholder="Contoh: 0812-9876-5432">
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-location-dot"></i> Alamat Tempat Tinggal</label>
                        <textarea id="modal-user-alamat" class="form-control" rows="2" placeholder="Contoh: Dusun Sukasari RT 01"></textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label><i class="fa-solid fa-lock"></i> Password <span id="modal-user-password-required" style="color: var(--danger);">*</span></label>
                        <input type="password" id="modal-user-password" class="form-control" placeholder="Minimal 6 karakter">
                        <small id="modal-user-password-hint" style="font-size: 11px; color: var(--text-muted); display: block; margin-top: 4px;">
                            Password wajib minimal 6 karakter.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-sm-action" onclick="closeModal('modal-user')">Batal</button>
                    <button type="submit" id="btn-save-user-modal" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Data Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 5: DETAIL PESANAN ONLINE             -->
    <!-- ========================================== -->
    <div id="modal-detail-pesanan" class="modal-overlay">
        <div class="modal-box" style="max-width: 680px;">
            <div class="modal-header">
                <div>
                    <h3 style="display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-receipt" style="color: var(--primary);"></i>
                        <span>Detail Pesanan <strong id="modal-pesanan-no">-</strong></span>
                    </h3>
                    <div id="modal-pesanan-status-wrap" style="margin-top: 4px;"></div>
                </div>
                <button class="modal-close" onclick="closeModal('modal-detail-pesanan')">&times;</button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <!-- Info Pemesan -->
                <div style="background: #f8fafc; border: 1px solid var(--light-border); border-radius: var(--radius-md); padding: 14px; margin-bottom: 16px;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; font-size: 13px;">
                        <div>
                            <span style="color: var(--text-muted); display: block; font-size: 11px;">Nama Pemesan:</span>
                            <strong id="modal-pesanan-nama" style="font-size: 14px;">-</strong>
                        </div>
                        <div>
                            <span style="color: var(--text-muted); display: block; font-size: 11px;">No. WhatsApp / HP:</span>
                            <span id="modal-pesanan-telepon">-</span>
                        </div>
                        <div>
                            <span style="color: var(--text-muted); display: block; font-size: 11px;">Waktu Pemesanan:</span>
                            <span id="modal-pesanan-waktu">-</span>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span style="color: var(--text-muted); display: block; font-size: 11px;">Alamat / Catatan Pengiriman:</span>
                            <p id="modal-pesanan-alamat" style="margin-top: 2px; color: var(--text-main);">-</p>
                        </div>
                    </div>
                </div>

                <!-- Banner Informasi Pengembalian Stok (Jika Dibatalkan) -->
                <div id="modal-pesanan-banner-batal" style="display: none; background: #fee2e2; border-left: 4px solid #ef4444; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 12.5px; color: #991b1b;">
                    <i class="fa-solid fa-circle-info"></i> <strong>Pesanan ini telah Dibatalkan.</strong> Stok semua produk dalam rincian pesanan ini telah otomatis dikembalikan ke sistem persediaan.
                </div>

                <!-- Tabel Rincian Barang -->
                <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 8px;">
                    <i class="fa-solid fa-boxes-stacked" style="color: var(--primary);"></i> Rincian Produk yang Dipesan
                </h4>
                <table class="data-table" style="margin-bottom: 14px;">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: center;">Jumlah</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="modal-pesanan-items-tbody">
                        <!-- Loaded dynamically -->
                    </tbody>
                </table>

                <div style="display: flex; justify-content: space-between; align-items: center; background: var(--primary-bg); padding: 12px 16px; border-radius: var(--radius-md); border: 1px solid rgba(16, 185, 129, 0.2);">
                    <span style="font-weight: 700; color: var(--primary-dark); font-size: 14px;">TOTAL BELANJA</span>
                    <span id="modal-pesanan-total" style="font-weight: 800; color: var(--primary-dark); font-size: 18px; font-family: 'Outfit', sans-serif;">Rp 0</span>
                </div>

                <!-- Catatan Admin -->
                <div style="margin-top: 16px;">
                    <label style="font-size: 12px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 4px;">
                        <i class="fa-solid fa-comment-dots"></i> Catatan Internal Admin (Opsional):
                    </label>
                    <input type="text" id="modal-pesanan-catatan-admin" class="form-control" placeholder="Tulis catatan (misal: Sudah dikonfirmasi via WA / Dijadwalkan antar sore)">
                </div>
                <!-- Panel Ubah Status Pesanan -->
                <div style="margin-top: 16px; background: #f8fafc; border: 1px solid var(--light-border); border-radius: var(--radius-md); padding: 14px;">
                    <label style="font-size: 12px; font-weight: 700; color: var(--text-main); display: block; margin-bottom: 8px;">
                        <i class="fa-solid fa-sliders" style="color: var(--primary);"></i> Ubah Status Pesanan:
                    </label>
                    <div id="modal-pesanan-status-buttons" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 8px;">
                        <!-- Status buttons rendered dynamically -->
                    </div>
                </div>
            </div>
            <div class="modal-footer" id="modal-pesanan-footer-actions">
                <!-- Action buttons based on status -->
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 6: KONFIRMASI BATALKAN PESANAN       -->
    <!-- ========================================== -->
    <div id="modal-cancel-pesanan" class="modal-overlay">
        <div class="modal-box" style="max-width: 480px;">
            <div class="modal-header" style="background: #fee2e2; border-bottom: 1px solid #fecaca;">
                <h3 style="color: #991b1b; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> Batalkan Pesanan?
                </h3>
                <button class="modal-close" onclick="closeModal('modal-cancel-pesanan')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 14px; line-height: 1.5; margin-bottom: 12px;">
                    Anda akan membatalkan pesanan <strong id="cancel-order-no-label">-</strong> atas nama <strong id="cancel-order-customer-label">-</strong>.
                </p>
                <div style="background: #fff7ed; border: 1px solid #fed7aa; padding: 12px; border-radius: var(--radius-sm); font-size: 13px; color: #9a3412; margin-bottom: 14px;">
                    <i class="fa-solid fa-boxes-packing"></i> <strong>Sistem Otomatis:</strong> Stok semua produk dalam pesanan ini akan <u>langsung ditambahkan kembali</u> ke stok toko setelah pembatalan.
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-size: 12px; font-weight: 600;">Alasan Pembatalan (Opsional):</label>
                    <input type="text" id="cancel-order-reason-input" class="form-control" placeholder="Contoh: Dibatalkan pelanggan / Stok fisik rusak">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-sm-action" onclick="closeModal('modal-cancel-pesanan')">Batal</button>
                <button type="button" id="btn-confirm-cancel-order" class="btn-primary" style="background: #ef4444;" onclick="executeCancelOrder()">
                    <i class="fa-solid fa-ban"></i> Ya, Batalkan & Kembalikan Stok
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 7: KONFIRMASI HAPUS PESANAN          -->
    <!-- ========================================== -->
    <div id="modal-delete-pesanan" class="modal-overlay">
        <div class="modal-box" style="max-width: 480px;">
            <div class="modal-header" style="background: #fee2e2; border-bottom: 1px solid #fecaca;">
                <h3 style="color: #991b1b; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-trash-can"></i> Hapus Pesanan Permanen?
                </h3>
                <button class="modal-close" onclick="closeModal('modal-delete-pesanan')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 14px; line-height: 1.5; margin-bottom: 12px;">
                    Anda akan menghapus data pesanan <strong id="delete-order-no-label">-</strong> atas nama <strong id="delete-order-customer-label">-</strong>.
                </p>
                <div style="background: #fef2f2; border: 1px solid #fca5a5; padding: 12px; border-radius: var(--radius-sm); font-size: 13px; color: #991b1b;">
                    <i class="fa-solid fa-triangle-exclamation"></i> <strong>Perhatian:</strong> Data pesanan ini akan dihapus secara permanen dari database. Jika pesanan belum dibatalkan, stok barang akan otomatis dikembalikan ke sistem.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-sm-action" onclick="closeModal('modal-delete-pesanan')">Batal</button>
                <button type="button" id="btn-confirm-delete-order" class="btn-primary" style="background: #ef4444;" onclick="executeDeleteOrder()">
                    <i class="fa-solid fa-trash-can"></i> Ya, Hapus Pesanan
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 8: TULIS / EDIT CATATAN MARKETPLACE (TINYMCE) -->
    <!-- ========================================== -->
    <div id="modal-catatan-pesanan" class="modal-overlay">
        <div class="modal-box" style="max-width: 860px; width: 95%;">
            <div class="modal-header">
                <div>
                    <h3 id="modal-catatan-title" style="display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-file-pen" style="color: #ea580c;"></i>
                        <span>Tulis Catatan Pesanan Marketplace</span>
                    </h3>
                    <p style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">Catat pesanan barang dari Shopee, Tokopedia, dll. yang belum tiba dengan TinyMCE editor.</p>
                </div>
                <button class="modal-close" onclick="closeModal('modal-catatan-pesanan')">&times;</button>
            </div>

            <form id="form-catatan-pesanan" onsubmit="saveCatatanModal(event)">
                <input type="hidden" id="modal-catatan-id">

                <div class="modal-body" style="max-height: 75vh; overflow-y: auto; padding: 20px;">
                    <!-- Judul Catatan -->
                    <div class="form-group">
                        <label style="font-weight: 700;">Judul Catatan / Deskripsi Singkat <span style="color: var(--danger);">*</span></label>
                        <input type="text" id="modal-catatan-judul" class="form-control" placeholder="Contoh: Restok Minyak Goreng &amp; Beras - Shopee Mall" required>
                    </div>

                    <!-- Marketplace & Toko & Resi -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 700;">Marketplace / Sumber Belanja <span style="color: var(--danger);">*</span></label>
                            <select id="modal-catatan-marketplace" class="form-control" required>
                                <option value="Shopee">🟠 Shopee</option>
                                <option value="Tokopedia">🟢 Tokopedia</option>
                                <option value="TikTok Shop">⚫ TikTok Shop</option>
                                <option value="Lazada">🔵 Lazada</option>
                                <option value="Blibli">🔷 Blibli</option>
                                <option value="Lainnya">📦 Lainnya / Distributor Grosir</option>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 700;">Status Pesanan <span style="color: var(--danger);">*</span></label>
                            <select id="modal-catatan-status" class="form-control" required>
                                <option value="belum_datang">⏳ Belum Datang (Diproses Penjual)</option>
                                <option value="dalam_perjalanan">🚚 Dalam Perjalanan (Kurir)</option>
                                <option value="sebagian_datang">📦 Sebagian Sudah Datang</option>
                                <option value="selesai">✅ Selesai / Diterima Lengkap</option>
                                <option value="dibatalkan">❌ Dibatalkan / Refund</option>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 600;">Nama Toko / Penjual</label>
                            <input type="text" id="modal-catatan-toko" class="form-control" placeholder="Contoh: Unilever Official Store">
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 600;">No. Resi / ID Pesanan</label>
                            <input type="text" id="modal-catatan-resi" class="form-control" placeholder="Contoh: SPXID0129384729">
                        </div>
                    </div>

                    <!-- Tanggal Pesan, Estimasi Datang, Total Nilai -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 18px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 600;">Tanggal Pesan</label>
                            <input type="date" id="modal-catatan-tgl-pesan" class="form-control">
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 600;">Estimasi Tiba / Datang</label>
                            <input type="date" id="modal-catatan-tgl-estimasi" class="form-control">
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-weight: 600;">Total Biaya / Belanja (Rp)</label>
                            <input type="number" id="modal-catatan-total" class="form-control" placeholder="0" min="0">
                        </div>
                    </div>

                    <!-- Quick Template Buttons for TinyMCE -->
                    <div style="background: #f8fafc; border: 1px dashed var(--light-border); border-radius: var(--radius-md); padding: 10px 14px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                        <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">
                            <i class="fa-solid fa-wand-magic-sparkles" style="color: #ea580c;"></i> Template Cepat:
                        </span>
                        <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                            <button type="button" class="btn-template-pill" onclick="insertCatatanTemplate('shopee')">
                                <i class="fa-solid fa-bag-shopping" style="color:#ee4d2d;"></i> Format Shopee
                            </button>
                            <button type="button" class="btn-template-pill" onclick="insertCatatanTemplate('tokopedia')">
                                <i class="fa-solid fa-store" style="color:#03ac0e;"></i> Format Tokopedia
                            </button>
                            <button type="button" class="btn-template-pill" onclick="insertCatatanTemplate('tabel')">
                                <i class="fa-solid fa-table"></i> Tabel Rincian Barang
                            </button>
                            <button type="button" class="btn-template-pill" onclick="insertCatatanTemplate('checklist')">
                                <i class="fa-solid fa-list-check"></i> Checklist Penerimaan
                            </button>
                        </div>
                    </div>

                    <!-- TinyMCE Rich Text Area -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight: 700; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fa-solid fa-pen-nib" style="color: #ea580c;"></i> Rincian Catatan &amp; Daftar Barang (TinyMCE)</span>
                            <small style="font-size: 11px; color: var(--text-muted); font-weight: normal;">Format teks tebal, tabel, checklist, gambar &amp; tautan didukung</small>
                        </label>
                        <textarea id="catatan-editor-textarea" style="width: 100%; height: 320px;"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-sm-action" onclick="closeModal('modal-catatan-pesanan')">Batal</button>
                    <button type="submit" id="btn-save-catatan-modal" class="btn-primary" style="background: #ea580c;">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Catatan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL 9: KONFIRMASI HAPUS CATATAN          -->
    <!-- ========================================== -->
    <div id="modal-delete-catatan" class="modal-overlay">
        <div class="modal-box" style="max-width: 480px;">
            <div class="modal-header" style="background: #fee2e2; border-bottom: 1px solid #fecaca;">
                <h3 style="color: #991b1b; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-trash-can"></i> Hapus Catatan Pesanan?
                </h3>
                <button class="modal-close" onclick="closeModal('modal-delete-catatan')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 14px; line-height: 1.5; margin-bottom: 12px;">
                    Anda akan menghapus catatan pesanan: <br>
                    <strong id="delete-catatan-judul-label" style="color: #991b1b; display: block; margin-top: 4px;">-</strong>
                </p>
                <div style="background: #fef2f2; border: 1px solid #fca5a5; padding: 12px; border-radius: var(--radius-sm); font-size: 13px; color: #991b1b;">
                    <i class="fa-solid fa-triangle-exclamation"></i> Catatan ini akan dihapus secara permanen dari daftar riwayat pesanan online.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-sm-action" onclick="closeModal('modal-delete-catatan')">Batal</button>
                <button type="button" id="btn-confirm-delete-catatan" class="btn-primary" style="background: #ef4444;" onclick="executeDeleteCatatan()">
                    <i class="fa-solid fa-trash-can"></i> Ya, Hapus Catatan
                </button>
            </div>
        </div>
    </div>

    </div><!-- END screen-main -->
    <!-- END OF SCREEN 2: MAIN DASHBOARD & POS -->

    <!-- Toast Notification Container (global, outside both screens) -->
    <div id="toast-container" class="toast-container"></div>

    <!-- ========================================== -->
    <!-- JAVASCRIPT APPLICATION CORE                -->
    <!-- ========================================== -->
    <script>
        // State Management
        const API_BASE = '/api';
        let currentRole = 'pemilik'; // 'pemilik' or 'kasir'
        let authToken = '';
        let allProducts = [];
        let allCategories = [];
        let allSuppliers = [];
        let currentPosCategory = null;
        let cart = []; // [{barang: {...}, jumlah: 1}]
        let currentPaymentMethod = 'tunai';
        let currentPenjualanId = null;
        let cancelTargetPesanan = null;
        let deleteTargetPesanan = null;
        let allPesanan = [];
        let currentPesananFilterStatus = 'semua';
        let activeDetailPesanan = null;

        // Catatan Marketplace State
        let allCatatan = [];
        let currentCatatanFilterMarketplace = 'semua';
        let currentCatatanFilterStatus = 'semua';
        let deleteTargetCatatan = null;
        let isTinyMceInitialized = false;

        // Login & Authentication Management
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('login-password');
            const icon = document.getElementById('toggle-password-icon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                icon.className = 'fa-solid fa-eye-slash';
            } else {
                pwdInput.type = 'password';
                icon.className = 'fa-solid fa-eye';
            }
        }

        function fillQuickLogin(role) {
            const emailInput = document.getElementById('login-email');
            const pwdInput = document.getElementById('login-password');
            
            if (role === 'pemilik') {
                emailInput.value = 'pemilik@nurmart.com';
                pwdInput.value = 'password123';
            } else {
                emailInput.value = 'kasir@nurmart.com';
                pwdInput.value = 'password123';
            }
            
            submitLogin(emailInput.value, pwdInput.value);
        }

        function handleFormLogin(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;
            submitLogin(email, password);
        }

        async function submitLogin(email, password) {
            const btn = document.getElementById('btn-submit-login');
            const btnText = document.getElementById('login-btn-text');
            const alertBox = document.getElementById('login-alert-box');
            const alertMsg = document.getElementById('login-alert-msg');

            alertBox.style.display = 'none';
            btn.disabled = true;
            btnText.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Memproses...';

            try {
                const res = await fetch(`${API_BASE}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, password, device_name: 'Web Dashboard' })
                });

                const data = await res.json();
                if (data.status) {
                    authToken = data.data.token;
                    currentRole = data.data.user.role;
                    localStorage.setItem('nurmart_token', authToken);
                    localStorage.setItem('nurmart_user', JSON.stringify(data.data.user));

                    updateUserHeader(data.data.user);
                    applyRoleBasedUI();
                    showToast(`Selamat datang, ${data.data.user.name}!`, 'success');

                    // Switch screen to main app
                    document.getElementById('screen-login').style.display = 'none';
                    document.getElementById('screen-main').style.display = 'flex';

                    refreshAllData();
                } else {
                    alertBox.style.display = 'flex';
                    alertMsg.innerText = data.message || 'Email atau password salah.';
                }
            } catch (err) {
                console.error('Auth error:', err);
                alertBox.style.display = 'flex';
                alertMsg.innerText = 'Gagal terhubung ke server backend.';
            } finally {
                btn.disabled = false;
                btnText.innerHTML = 'Masuk ke Sistem';
            }
        }

        async function logoutUser() {
            if (!confirm('Apakah Anda yakin ingin keluar dari sistem NURMART?')) return;

            try {
                await fetch(`${API_BASE}/logout`, {
                    method: 'POST',
                    headers: apiHeaders()
                });
            } catch (e) {
                console.warn('Logout API warning:', e);
            }

            localStorage.removeItem('nurmart_token');
            localStorage.removeItem('nurmart_user');
            authToken = '';

            document.getElementById('screen-main').style.display = 'none';
            document.getElementById('screen-login').style.display = 'flex';
            showToast('Anda telah berhasil keluar dari akun.', 'success');
        }

        function toggleRole() {
            const nextRole = currentRole === 'pemilik' ? 'kasir' : 'pemilik';
            fillQuickLogin(nextRole);
        }

        async function checkAuthSession() {
            const savedToken = localStorage.getItem('nurmart_token');

            if (savedToken) {
                authToken = savedToken;
                try {
                    const res = await fetch(`${API_BASE}/profile`, { headers: apiHeaders() });
                    const json = await res.json();
                    if (json.status) {
                        currentRole = json.data.role;
                        updateUserHeader(json.data);
                        applyRoleBasedUI();
                        document.getElementById('screen-login').style.display = 'none';
                        document.getElementById('screen-main').style.display = 'flex';
                        refreshAllData();
                        return;
                    }
                } catch (e) {
                    console.warn('Session verification failed:', e);
                }
            }

            // If no token or verification failed, show login screen
            localStorage.removeItem('nurmart_token');
            localStorage.removeItem('nurmart_user');
            authToken = '';
            document.getElementById('screen-main').style.display = 'none';
            document.getElementById('screen-login').style.display = 'flex';
        }

        function updateUserHeader(user) {
            const nameEl = document.getElementById('user-display-name');
            const roleEl = document.getElementById('user-display-role');

            nameEl.innerText = user.name;
            if (user.role === 'pemilik') {
                roleEl.className = 'role-badge role-pemilik';
                roleEl.innerHTML = '👑 Pemilik Toko';
            } else {
                roleEl.className = 'role-badge role-kasir';
                roleEl.innerHTML = '⚡ Kasir Toko';
            }
        }

        // ============================================
        // ROLE-BASED UI ACCESS CONTROL
        // ============================================
        const KASIR_ALLOWED_TABS = ['pos', 'pesanan', 'catatan'];
        const PEMILIK_ONLY_TABS = ['dasbor', 'barang', 'belanja', 'catatan', 'laporan', 'pengaturan', 'pesanan'];

        function applyRoleBasedUI() {
            if (currentRole === 'kasir') {
                // Sembunyikan menu pemilik
                ['dasbor', 'barang', 'belanja', 'laporan', 'pengaturan'].forEach(tab => {
                    const btn = document.getElementById(`nav-btn-${tab}`);
                    if (btn) btn.style.display = 'none';
                });
                // Pastikan tab POS, Pesanan, & Catatan terlihat
                const posBtn = document.getElementById('nav-btn-pos');
                if (posBtn) posBtn.style.display = 'inline-flex';
                const pesananBtn = document.getElementById('nav-btn-pesanan');
                if (pesananBtn) pesananBtn.style.display = 'inline-flex';
                const catatanBtn = document.getElementById('nav-btn-catatan');
                if (catatanBtn) catatanBtn.style.display = 'inline-flex';
                
                // Sembunyikan tombol ganti role
                const switchBtn = document.getElementById('btn-switch-role');
                if (switchBtn) switchBtn.style.display = 'none';
            } else {
                // Pemilik: tampilkan semua menu
                PEMILIK_ONLY_TABS.forEach(tab => {
                    const btn = document.getElementById(`nav-btn-${tab}`);
                    if (btn) btn.style.display = '';
                });
                const posBtn = document.getElementById('nav-btn-pos');
                if (posBtn) posBtn.style.display = '';
                const pesananBtn = document.getElementById('nav-btn-pesanan');
                if (pesananBtn) pesananBtn.style.display = '';
                const catatanBtn = document.getElementById('nav-btn-catatan');
                if (catatanBtn) catatanBtn.style.display = '';
                
                // Tampilkan tombol ganti role (hanya untuk dev/demo)
                const switchBtn = document.getElementById('btn-switch-role');
                if (switchBtn) switchBtn.style.display = 'inline-flex';
            }
        }

        // Tab Navigation
        function switchTab(tabId) {
            // Blokir akses tab terlarang untuk kasir
            if (currentRole === 'kasir' && !KASIR_ALLOWED_TABS.includes(tabId)) {
                showToast('Akses ditolak: Kasir hanya dapat mengakses halaman Kasir POS, Pesanan, dan Catatan.', 'error');
                return;
            }

            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));

            const targetPanel = document.getElementById(`tab-${tabId}`);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }

            // Find matching nav button
            const navButtons = document.querySelectorAll('.nav-btn');
            navButtons.forEach(btn => {
                if (btn.getAttribute('onclick')?.includes(tabId)) {
                    btn.classList.add('active');
                }
            });

            // Trigger specific loaders
            if (tabId === 'dasbor') loadDashboard();
            if (tabId === 'pesanan') loadPesananTab();
            if (tabId === 'catatan') loadCatatanTab();
            if (tabId === 'pos') loadPosProducts();
            if (tabId === 'barang') loadMasterBarang();
            if (tabId === 'belanja') loadBelanjaTab();
            if (tabId === 'laporan') loadLabaRugiReport();
            if (tabId === 'pengaturan') loadPengaturanTab();
        }

        // API Helpers
        function apiHeaders() {
            return {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${authToken}`
            };
        }

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            const icon = type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation';
            toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 3500);
        }

        // Modal Helpers
        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // ============================================
        // 1. DATA LOADER & DASHBOARD
        // ============================================
        async function refreshAllData() {
            if (currentRole === 'kasir') {
                // Kasir hanya butuh data untuk POS
                await Promise.all([
                    loadCategories(),
                    loadPosProducts(),
                ]);
                // Langsung arahkan ke tab POS
                switchTab('pos');
            } else {
                // Pemilik load semua data
                await Promise.all([
                    loadDashboard(),
                    loadCategories(),
                    loadSuppliers(),
                    loadPosProducts(),
                    loadMasterBarang()
                ]);
            }
        }

        async function loadCategories() {
            try {
                const res = await fetch(`${API_BASE}/kategori`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    allCategories = json.data;
                    renderCategoryChips();
                    renderCategorySelectOptions();
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function loadSuppliers() {
            try {
                const res = await fetch(`${API_BASE}/supplier`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    allSuppliers = json.data;
                    renderSupplierSelectOptions();
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function loadDashboard() {
            if (currentRole !== 'pemilik') {
                // Kasir doesn't have access to owner dashboard report
                document.getElementById('val-omset-hari').innerText = 'Akses Terproteksi';
                document.getElementById('val-omset-bulan').innerText = 'Khusus Pemilik';
                document.getElementById('val-margin-bulan').innerText = '-';
                const elModal = document.getElementById('val-modal-barang');
                if (elModal) elModal.innerText = '-';
                const elUangDiproses = document.getElementById('val-pesanan-diproses-uang');
                if (elUangDiproses) elUangDiproses.innerText = '-';
                const elCountDiproses = document.getElementById('val-pesanan-diproses-count');
                if (elCountDiproses) elCountDiproses.innerText = '-';
                return;
            }

            try {
                // Sync badge pesanan masuk
                fetch(`${API_BASE}/pesanan?status=menunggu&per_page=1`, { headers: apiHeaders() })
                    .then(r => r.json())
                    .then(j => {
                        if (j.status && j.data && j.data.summary) {
                            const badge = document.getElementById('badge-pesanan-menunggu');
                            if (badge) {
                                const count = j.data.summary.menunggu || 0;
                                if (count > 0) {
                                    badge.textContent = count;
                                    badge.style.display = 'inline-block';
                                } else {
                                    badge.style.display = 'none';
                                }
                            }
                        }
                    }).catch(e => console.warn('Badge sync error', e));

                const res = await fetch(`${API_BASE}/laporan/dasbor`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    const d = json.data;
                    document.getElementById('val-omset-hari').innerText = formatRupiah(d.hari_ini.total_omset);
                    document.getElementById('val-transaksi-hari').innerText = `${d.hari_ini.total_transaksi} Transaksi`;

                    document.getElementById('val-omset-bulan').innerText = formatRupiah(d.bulan_ini.total_omset);
                    document.getElementById('val-transaksi-bulan').innerText = `${d.bulan_ini.total_transaksi} Transaksi`;
                    document.getElementById('val-margin-bulan').innerText = formatRupiah(d.bulan_ini.total_keuntungan_margin);

                    const elUangDiproses = document.getElementById('val-pesanan-diproses-uang');
                    if (elUangDiproses) elUangDiproses.innerText = formatRupiah(d.pesanan_diproses?.total_uang || 0);
                    const elCountDiproses = document.getElementById('val-pesanan-diproses-count');
                    if (elCountDiproses) elCountDiproses.innerText = `${d.pesanan_diproses?.total_pesanan || 0} Pesanan berjalan`;

                    const elModal = document.getElementById('val-modal-barang');
                    if (elModal) elModal.innerText = formatRupiah(d.inventaris.total_modal_barang || 0);
                    const elStokFisik = document.getElementById('val-total-stok-fisik');
                    if (elStokFisik) elStokFisik.innerText = `Uang dalam ${d.inventaris.total_stok_fisik || 0} unit barang`;

                    document.getElementById('val-total-menipis').innerText = d.inventaris.total_stok_menipis;
                    document.getElementById('val-total-produk').innerText = `Dari total ${d.inventaris.total_produk} produk`;

                    // Low stock warning banner
                    const banner = document.getElementById('banner-stok-menipis');
                    if (d.inventaris.total_stok_menipis > 0) {
                        banner.style.display = 'flex';
                        document.getElementById('text-stok-menipis').innerText = 
                            `Ada ${d.inventaris.total_stok_menipis} produk yang stoknya ≤ 10 pcs. Segera lakukan kulakan ke supplier.`;
                    } else {
                        banner.style.display = 'none';
                    }

                    // Render Low Stock Table
                    const tbody = document.getElementById('table-low-stock-body');
                    if (d.inventaris.daftar_stok_menipis.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--primary);">Semua stok produk dalam kondisi aman (&gt; 10 pcs).</td></tr>`;
                    } else {
                        tbody.innerHTML = d.inventaris.daftar_stok_menipis.map(b => `
                            <tr>
                                <td><code>${b.kode_sku}</code></td>
                                <td style="font-weight: 700;">${b.nama_barang}</td>
                                <td><span class="role-badge role-kasir">${b.kategori?.nama_kategori || '-'}</span></td>
                                <td><span class="pos-item-stock stock-low">${b.stok} ${b.satuan}</span></td>
                                <td>${formatRupiah(b.harga_beli)}</td>
                                <td>
                                    <button class="btn-sm-action" onclick="quickReorder(${b.id})">
                                        <i class="fa-solid fa-cart-plus"></i> Kulakan
                                    </button>
                                </td>
                            </tr>
                        `).join('');
                    }
                }
            } catch (err) {
                console.error(err);
            }
        }

        // ============================================
        // 2. KASIR / POS LOGIC
        // ============================================
        async function loadPosProducts() {
            try {
                const res = await fetch(`${API_BASE}/barang?all=true`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    allProducts = json.data;
                    renderPosProducts();
                }
            } catch (e) {
                console.error(e);
            }
        }

        function renderCategoryChips() {
            const container = document.getElementById('pos-category-chips');
            let html = `<button class="cat-chip ${currentPosCategory === null ? 'active' : ''}" onclick="filterPosCategory(null, this)">Semua Kategori</button>`;
            
            allCategories.forEach(cat => {
                html += `<button class="cat-chip ${currentPosCategory === cat.id ? 'active' : ''}" onclick="filterPosCategory(${cat.id}, this)">${cat.nama_kategori}</button>`;
            });
            container.innerHTML = html;
        }

        function filterPosCategory(catId, btn) {
            currentPosCategory = catId;
            document.querySelectorAll('#pos-category-chips .cat-chip').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            renderPosProducts();
        }

        function handlePosSearch() {
            renderPosProducts();
        }

        function renderPosProducts() {
            const grid = document.getElementById('pos-product-grid');
            const searchKeyword = (document.getElementById('pos-search-input')?.value || '').toLowerCase().trim();

            const filtered = allProducts.filter(item => {
                if (item.stok <= 0) return false;
                const matchCat = currentPosCategory === null || item.kategori_id === currentPosCategory;
                const matchSearch = !searchKeyword || 
                    item.nama_barang.toLowerCase().includes(searchKeyword) ||
                    item.kode_sku.toLowerCase().includes(searchKeyword) ||
                    (item.barcode && item.barcode.toLowerCase().includes(searchKeyword));
                return matchCat && matchSearch;
            });

            if (filtered.length === 0) {
                grid.innerHTML = `<div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);">Tidak ada produk yang cocok dengan pencarian.</div>`;
                return;
            }

            grid.innerHTML = filtered.map(item => {
                const stockClass = item.stok <= 10 ? 'stock-low' : 'stock-safe';
                const stockLabel = `Stok: ${item.stok} ${item.satuan}`;
                const imgSrc = item.gambar_full_url || (item.gambar_url ? (item.gambar_url.startsWith('http') ? item.gambar_url : `/storage/${item.gambar_url}`) : null);
                const imgHtml = imgSrc
                    ? `<img src="${imgSrc}" class="pos-item-img" alt="${item.nama_barang}" loading="lazy" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\\'pos-item-img-placeholder\\'><i class=\\'fa-solid fa-box-open\\'></i></div>';">`
                    : `<div class="pos-item-img-placeholder"><i class="fa-solid fa-box-open"></i></div>`;
                return `
                    <div class="pos-item-card" onclick="addToCart(${item.id})">
                        <div class="pos-item-image-box">
                            ${imgHtml}
                        </div>
                        <div style="padding: 6px 8px 2px;">
                            <div class="pos-item-sku">${item.kode_sku}</div>
                            <div class="pos-item-name" title="${item.nama_barang}">${item.nama_barang}</div>
                        </div>
                        <div style="padding: 2px 8px 8px;">
                            <div class="pos-item-price">${formatRupiah(item.harga_jual)}</div>
                            <span class="pos-item-stock ${stockClass}">${stockLabel}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function addToCart(productId) {
            const product = allProducts.find(p => p.id === productId);
            if (!product) return;

            if (product.stok <= 0) {
                showToast(`Stok ${product.nama_barang} habis!`, 'error');
                return;
            }

            const existingIndex = cart.findIndex(c => c.barang.id === productId);
            if (existingIndex >= 0) {
                if (cart[existingIndex].jumlah + 1 > product.stok) {
                    showToast(`Jumlah melebihi stok yang ada (${product.stok})!`, 'error');
                    return;
                }
                cart[existingIndex].jumlah += 1;
            } else {
                cart.push({ barang: product, jumlah: 1 });
            }

            renderCart();
        }

        function updateCartQty(productId, delta) {
            const index = cart.findIndex(c => c.barang.id === productId);
            if (index < 0) return;

            const newQty = cart[index].jumlah + delta;
            if (newQty <= 0) {
                cart.splice(index, 1);
            } else {
                if (newQty > cart[index].barang.stok) {
                    showToast(`Stok hanya tersisa ${cart[index].barang.stok}!`, 'error');
                    return;
                }
                cart[index].jumlah = newQty;
            }
            renderCart();
        }

        function clearCart() {
            cart = [];
            renderCart();
        }

        function hitungHargaPosBarang(barang, jumlah) {
            const qty = Math.max(0, parseInt(jumlah || 0, 10));
            const hargaEcer = Number(barang.harga_jual || 0);
            const hargaNormal = qty * hargaEcer;
            const satuan = barang.satuan || 'pcs';

            const bundles = (barang.bundles || [])
                .filter(b => b.aktif && Number(b.qty) > 0 && Number(b.harga_bundle) < Number(b.qty) * hargaEcer)
                .sort((a, b) => Number(b.qty) - Number(a.qty));

            let sisa = qty;
            let totalHarga = 0;
            const rincianBundle = [];

            for (const bundle of bundles) {
                const bundleQty = Number(bundle.qty);
                if (sisa < bundleQty) continue;

                const jumlahBundle = Math.floor(sisa / bundleQty);
                if (jumlahBundle > 0) {
                    const subtotalBundle = jumlahBundle * Number(bundle.harga_bundle);
                    totalHarga += subtotalBundle;
                    sisa -= jumlahBundle * bundleQty;
                    rincianBundle.push({
                        nama_bundle: bundle.nama_bundle || `Paket ${bundleQty} ${satuan}`,
                        jumlah_bundle: jumlahBundle,
                        subtotal: subtotalBundle
                    });
                }
            }

            totalHarga += sisa * hargaEcer;
            const parts = rincianBundle.map(b => `${b.jumlah_bundle}x ${b.nama_bundle}`);
            if (sisa > 0 && rincianBundle.length > 0) {
                parts.push(`${sisa} ${satuan} ecer`);
            }

            return {
                total_harga: totalHarga,
                harga_normal: hargaNormal,
                total_hemat: Math.max(0, hargaNormal - totalHarga),
                is_bundle_applied: rincianBundle.length > 0,
                recap_text: parts.join(' + ')
            };
        }

        function getCartTotal() {
            return cart.reduce((acc, curr) => acc + hitungHargaPosBarang(curr.barang, curr.jumlah).total_harga, 0);
        }

        function renderCart() {
            const container = document.getElementById('pos-cart-items');
            const totalQtyEl = document.getElementById('pos-cart-total-qty');
            const totalRpEl = document.getElementById('pos-cart-total-rp');
            const btnCheckout = document.getElementById('btn-open-payment');

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="cart-empty-state">
                        <i class="fa-solid fa-cart-plus"></i>
                        <p>Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambahkan.</p>
                    </div>
                `;
                totalQtyEl.innerText = '0 pcs';
                totalRpEl.innerText = 'Rp 0';
                btnCheckout.disabled = true;
                return;
            }

            const totalQty = cart.reduce((a, b) => a + b.jumlah, 0);
            const totalRp = getCartTotal();

            totalQtyEl.innerText = `${totalQty} pcs`;
            totalRpEl.innerText = formatRupiah(totalRp);
            btnCheckout.disabled = false;

            container.innerHTML = cart.map(item => {
                const calc = hitungHargaPosBarang(item.barang, item.jumlah);
                const priceLine = calc.is_bundle_applied
                    ? `${calc.recap_text} = <span style="text-decoration:line-through; color:var(--text-muted); font-size:11px;">${formatRupiah(calc.harga_normal)}</span> <strong style="color:#047857;">${formatRupiah(calc.total_harga)}</strong>`
                    : `${formatRupiah(item.barang.harga_jual)} x ${item.jumlah} = <strong>${formatRupiah(calc.total_harga)}</strong>`;

                return `
                <div class="cart-row">
                    <div style="flex: 1; padding-right: 8px;">
                        <div class="cart-row-title">${item.barang.nama_barang}</div>
                        <div class="cart-row-price">${priceLine}</div>
                    </div>
                    <div class="cart-qty-ctrl">
                        <button class="btn-qty" onclick="updateCartQty(${item.barang.id}, -1)">-</button>
                        <span style="font-weight: 700; width: 22px; text-align: center; font-size: 13px;">${item.jumlah}</span>
                        <button class="btn-qty" onclick="updateCartQty(${item.barang.id}, 1)">+</button>
                    </div>
                </div>
            `;
            }).join('');
        }

        // POS Checkout & Payment
        function openPaymentModal() {
            if (cart.length === 0) return;

            const total = getCartTotal();
            document.getElementById('modal-payment-total').innerText = formatRupiah(total);
            document.getElementById('input-jumlah-bayar').value = total;
            setPaymentMode('tunai');
            calculateKembalian();
            openModal('modal-payment');
        }

        function setPaymentMode(mode) {
            currentPaymentMethod = mode;
            const btnTunai = document.getElementById('pay-mode-tunai');
            const btnQris = document.getElementById('pay-mode-qris');
            const secTunai = document.getElementById('section-pay-tunai');
            const secQris = document.getElementById('section-pay-qris');

            if (mode === 'tunai') {
                btnTunai.className = 'btn-primary';
                btnQris.className = 'btn-sm-action';
                secTunai.style.display = 'block';
                secQris.style.display = 'none';
            } else {
                btnTunai.className = 'btn-sm-action';
                btnQris.className = 'btn-primary';
                secTunai.style.display = 'none';
                secQris.style.display = 'block';
                // Set exact amount for QRIS
                document.getElementById('input-jumlah-bayar').value = getCartTotal();
                calculateKembalian();
            }
        }

        function setCashExact() {
            document.getElementById('input-jumlah-bayar').value = getCartTotal();
            calculateKembalian();
        }

        function addCash(amount) {
            const input = document.getElementById('input-jumlah-bayar');
            const current = Number(input.value) || 0;
            input.value = current + amount;
            calculateKembalian();
        }

        function calculateKembalian() {
            const total = getCartTotal();
            const bayar = Number(document.getElementById('input-jumlah-bayar').value) || 0;
            const kembalian = bayar - total;

            const el = document.getElementById('display-kembalian');
            if (kembalian < 0) {
                el.innerText = 'Kurang ' + formatRupiah(Math.abs(kembalian));
                el.style.color = 'var(--danger)';
            } else {
                el.innerText = formatRupiah(kembalian);
                el.style.color = 'var(--primary)';
            }
        }

        async function submitPenjualan() {
            const total = getCartTotal();
            const jumlahBayar = Number(document.getElementById('input-jumlah-bayar').value) || 0;

            if (jumlahBayar < total) {
                showToast('Uang pembayaran masih kurang!', 'error');
                return;
            }

            const payload = {
                metode_pembayaran: currentPaymentMethod,
                jumlah_bayar: jumlahBayar,
                items: cart.map(item => ({
                    barang_id: item.barang.id,
                    jumlah: item.jumlah,
                    harga_jual_satuan: item.barang.harga_jual
                }))
            };

            const btnSubmit = document.getElementById('btn-submit-penjualan');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...`;

            try {
                const res = await fetch(`${API_BASE}/penjualan`, {
                    method: 'POST',
                    headers: apiHeaders(),
                    body: JSON.stringify(payload)
                });

                const json = await res.json();
                if (json.status) {
                    closeModal('modal-payment');
                    currentPenjualanId = json.data.id;

                    // Show success receipt modal with Confetti!
                    document.getElementById('success-no-nota').innerText = json.data.no_nota;
                    document.getElementById('success-total').innerText = formatRupiah(json.data.total_belanja);
                    document.getElementById('success-kembalian').innerText = formatRupiah(json.data.kembalian);
                    document.getElementById('btn-download-pdf-receipt').href = `${API_BASE}/penjualan/${json.data.id}/cetak-struk`;

                    confetti({ particleCount: 80, spread: 60, origin: { y: 0.6 } });
                    openModal('modal-success-nota');

                    // Reset cart & refresh
                    cart = [];
                    renderCart();
                    loadPosProducts();
                    loadDashboard();
                } else {
                    showToast('Gagal memproses penjualan: ' + json.message, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan', 'error');
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = `<i class="fa-solid fa-check"></i> Selesaikan Transaksi`;
            }
        }

        // ============================================
        // 3. MASTER BARANG / PRODUK
        // ============================================
        async function loadMasterBarang() {
            const searchKeyword = (document.getElementById('barang-search-input')?.value || '').toLowerCase().trim();
            try {
                const res = await fetch(`${API_BASE}/barang?all=true`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    const tbody = document.getElementById('master-barang-tbody');
                    const filtered = json.data.filter(b => 
                        !searchKeyword ||
                        b.nama_barang.toLowerCase().includes(searchKeyword) ||
                        b.kode_sku.toLowerCase().includes(searchKeyword) ||
                        (b.barcode && b.barcode.toLowerCase().includes(searchKeyword))
                    );

                    if (filtered.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="11" style="text-align: center; color: var(--text-muted);">Tidak ada data produk.</td></tr>`;
                        return;
                    }

                    tbody.innerHTML = filtered.map(b => {
                        const isLow = b.stok <= 10;
                        const statusBadge = b.stok <= 0 ? 
                            `<span class="pos-item-stock stock-empty">Habis</span>` :
                            (isLow ? `<span class="pos-item-stock stock-low">Menipis</span>` : `<span class="pos-item-stock stock-safe">Aman</span>`);

                        const imgHtml = b.gambar_full_url
                            ? `<img src="${b.gambar_full_url}" alt="${b.nama_barang}" style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--light-border);cursor:pointer;" onclick="showGambarModal('${b.gambar_full_url}','${b.nama_barang}')">`
                            : `<div style="width:48px;height:48px;border-radius:8px;background:var(--light-bg);border:1px dashed var(--light-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:18px;"><i class="fa-solid fa-image"></i></div>`;

                        const activeBundles = (b.bundles || []).filter(bnd => bnd.aktif);
                        const bundleBadgeHtml = activeBundles.length > 0
                            ? `<div><span class="bundle-badge-mini"><i class="fa-solid fa-tags"></i> ${activeBundles.length} Paket Bundle</span></div>`
                            : '';

                        return `
                            <tr>
                                <td style="text-align:center;">${imgHtml}</td>
                                <td><code>${b.kode_sku}</code></td>
                                <td><small>${b.barcode || '-'}</small></td>
                                <td style="font-weight: 700;">${b.nama_barang}${bundleBadgeHtml}</td>
                                <td>${b.kategori?.nama_kategori || '-'}</td>
                                <td>${formatRupiah(b.harga_beli)}</td>
                                <td style="font-weight: 700; color: var(--primary);">${formatRupiah(b.harga_jual)}</td>
                                <td style="font-weight: 700;">${b.stok}</td>
                                <td>${b.satuan}</td>
                                <td>${statusBadge}</td>
                                <td>
                                    <div style="display: flex; gap: 4px;">
                                        <button class="btn-sm-action" onclick="openDetailBarangModal(${b.id})" title="Detail Produk & Bundling"><i class="fa-solid fa-eye"></i></button>
                                        <button class="btn-sm-action" onclick="openEditBarangModal(${b.id})" title="Edit Produk"><i class="fa-solid fa-pen"></i></button>
                                        <button class="btn-sm-action danger" onclick="deleteBarang(${b.id})" title="Hapus Produk"><i class="fa-solid fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }
            } catch (err) {
                console.error(err);
            }
        }

        function renderCategorySelectOptions() {
            const select = document.getElementById('input-barang-kategori');
            select.innerHTML = allCategories.map(c => `<option value="${c.id}">${c.nama_kategori}</option>`).join('');
        }

        function addBundleFormRow(qty = '', harga = '', nama = '') {
            const container = document.getElementById('barang-bundles-container');
            const row = document.createElement('div');
            row.className = 'bundle-row-form';
            row.innerHTML = `
                <input type="number" class="form-control bundle-qty-input" min="2" placeholder="Qty (5)" value="${qty}" required>
                <input type="number" class="form-control bundle-harga-input" min="0" placeholder="Harga Paket (14000)" value="${harga}" required>
                <input type="text" class="form-control bundle-nama-input" placeholder="Nama Paket (opsional)" value="${nama}">
                <button type="button" class="btn-sm-action danger" onclick="this.parentElement.remove()" title="Hapus baris"><i class="fa-solid fa-trash"></i></button>
            `;
            container.appendChild(row);
        }

        function setBundleFormRows(bundles = []) {
            const container = document.getElementById('barang-bundles-container');
            container.innerHTML = '';
            (bundles || []).forEach(b => addBundleFormRow(b.qty, b.harga_bundle, b.nama_bundle || ''));
        }

        function openTambahBarangModal() {
            document.getElementById('modal-barang-title').innerHTML = `<i class="fa-solid fa-box-open" style="color: var(--primary);"></i> Tambah Produk Baru`;
            document.getElementById('barang-id').value = '';
            document.getElementById('input-barang-sku').value = 'BRG-' + Math.floor(1000 + Math.random() * 9000);
            document.getElementById('input-barang-barcode').value = '';
            document.getElementById('input-barang-nama').value = '';
            document.getElementById('input-barang-beli').value = '';
            document.getElementById('input-barang-jual').value = '';
            document.getElementById('input-barang-stok').value = '10';
            document.getElementById('input-barang-satuan').value = 'pcs';
            setBundleFormRows([]);
            // Reset gambar area sepenuhnya untuk mode tambah
            document.getElementById('gambar-existing-wrap').style.display = 'none';
            document.getElementById('gambar-upload-area').style.display = 'block';
            clearGambarPreviewOnly();
            openModal('modal-barang');
        }

        // --- Gambar Upload Helpers ---
        const MAX_GAMBAR_BYTES = 2 * 1024 * 1024; // 2MB sesuai validasi backend (max:2048)
        const ALLOWED_GAMBAR_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

        function validateGambarFile(file) {
            if (!file) return false;
            if (!ALLOWED_GAMBAR_TYPES.includes(file.type)) {
                showToast('Format gambar harus JPG, PNG, atau WebP.', 'error');
                clearGambarPreviewOnly();
                return false;
            }
            if (file.size > MAX_GAMBAR_BYTES) {
                const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
                showToast(`Ukuran gambar (${sizeMb}MB) melebihi batas maksimal 2MB.`, 'error');
                clearGambarPreviewOnly();
                return false;
            }
            return true;
        }

        function handleGambarChange(event) {
            const file = event.target.files[0];
            if (!validateGambarFile(file)) return;
            setGambarPreview(URL.createObjectURL(file));
        }

        function handleGambarDrop(event) {
            event.preventDefault();
            document.getElementById('gambar-upload-area').style.borderColor = 'var(--light-border)';
            const file = event.dataTransfer.files[0];
            if (!validateGambarFile(file)) return;
            // Assign to file input
            const dt = new DataTransfer();
            dt.items.add(file);
            document.getElementById('input-barang-gambar').files = dt.files;
            setGambarPreview(URL.createObjectURL(file));
        }

        function setGambarPreview(src) {
            const img = document.getElementById('gambar-preview-img');
            const wrap = document.getElementById('gambar-preview-wrap');
            const placeholder = document.getElementById('gambar-upload-placeholder');
            img.src = src;
            wrap.style.display = 'inline-block';
            placeholder.style.display = 'none';
        }

        function clearGambarPreviewOnly() {
            const wrap = document.getElementById('gambar-preview-wrap');
            const placeholder = document.getElementById('gambar-upload-placeholder');
            const img = document.getElementById('gambar-preview-img');
            const fileInput = document.getElementById('input-barang-gambar');
            if (wrap) wrap.style.display = 'none';
            if (placeholder) placeholder.style.display = 'block';
            if (img) img.src = '';
            if (fileInput) fileInput.value = '';
        }

        function clearGambarInput(event) {
            event.stopPropagation();
            clearGambarPreviewOnly();
        }

        // Tampilkan area upload untuk mengganti gambar yang sudah ada
        function triggerGantiGambar() {
            document.getElementById('gambar-upload-area').style.display = 'block';
            clearGambarPreviewOnly();
            document.getElementById('input-barang-gambar').click();
        }

        // Hapus gambar produk via API tanpa hapus produknya
        async function hapusGambarProduk() {
            const id = document.getElementById('barang-id').value;
            if (!id) return;
            if (!confirm('Yakin ingin menghapus gambar produk ini?')) return;

            const btn = document.getElementById('btn-hapus-gambar-existing');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menghapus...';

            try {
                const res = await fetch(`${API_BASE}/barang/${id}/gambar`, {
                    method: 'DELETE',
                    headers: apiHeaders()
                });
                const json = await res.json();
                if (json.status) {
                    showToast('Gambar produk berhasil dihapus.', 'success');
                    // Sembunyikan existing wrap, tampilkan area upload baru
                    document.getElementById('gambar-existing-wrap').style.display = 'none';
                    document.getElementById('gambar-upload-area').style.display = 'block';
                    clearGambarPreviewOnly();
                    // Update data produk lokal
                    const productIdx = allProducts.findIndex(p => p.id === parseInt(id));
                    if (productIdx >= 0) {
                        allProducts[productIdx].gambar_url = null;
                        allProducts[productIdx].gambar_full_url = null;
                    }
                    loadMasterBarang();
                    loadPosProducts();
                } else {
                    showToast(json.message || 'Gagal menghapus gambar.', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-trash"></i> Hapus Gambar';
            }
        }

        // Modal lightbox untuk lihat gambar produk penuh
        function showGambarModal(url, nama) {
            const overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:9999;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:16px;';
            overlay.onclick = () => overlay.remove();
            overlay.innerHTML = `
                <img src="${url}" alt="${nama}" style="max-width:90vw;max-height:80vh;border-radius:12px;object-fit:contain;box-shadow:0 20px 60px rgba(0,0,0,0.5);">
                <p style="color:white;font-size:15px;font-weight:600;">${nama}</p>
                <button onclick="this.parentElement.remove()" style="background:white;border:none;border-radius:8px;padding:8px 20px;cursor:pointer;font-weight:600;">Tutup</button>
            `;
            document.body.appendChild(overlay);
        }

        function openEditBarangModal(id) {
            const item = allProducts.find(p => p.id === id);
            if (!item) return;

            document.getElementById('modal-barang-title').innerHTML = `<i class="fa-solid fa-pen" style="color: var(--primary);"></i> Edit Produk`;
            document.getElementById('barang-id').value = item.id;
            document.getElementById('input-barang-sku').value = item.kode_sku;
            document.getElementById('input-barang-barcode').value = item.barcode || '';
            document.getElementById('input-barang-nama').value = item.nama_barang;
            document.getElementById('input-barang-kategori').value = item.kategori_id;
            document.getElementById('input-barang-beli').value = item.harga_beli;
            document.getElementById('input-barang-jual').value = item.harga_jual;
            document.getElementById('input-barang-stok').value = item.stok;
            document.getElementById('input-barang-satuan').value = item.satuan;
            setBundleFormRows(item.bundles || []);

            // Reset file input baru
            clearGambarPreviewOnly();

            if (item.gambar_full_url) {
                // Ada gambar tersimpan — tampilkan panel gambar lama, sembunyikan upload area
                document.getElementById('gambar-existing-img').src = item.gambar_full_url;
                document.getElementById('gambar-existing-wrap').style.display = 'block';
                document.getElementById('gambar-upload-area').style.display = 'none';
            } else {
                // Tidak ada gambar — langsung tampilkan upload area
                document.getElementById('gambar-existing-wrap').style.display = 'none';
                document.getElementById('gambar-upload-area').style.display = 'block';
            }

            openModal('modal-barang');
        }

        async function handleSaveBarang(e) {
            e.preventDefault();
            const id = document.getElementById('barang-id').value;

            // Gunakan FormData agar bisa upload file gambar (multipart/form-data)
            const formData = new FormData();
            formData.append('kode_sku', document.getElementById('input-barang-sku').value);
            const barcode = document.getElementById('input-barang-barcode').value;
            if (barcode) formData.append('barcode', barcode);
            formData.append('nama_barang', document.getElementById('input-barang-nama').value);
            formData.append('kategori_id', document.getElementById('input-barang-kategori').value);
            formData.append('harga_beli', document.getElementById('input-barang-beli').value);
            formData.append('harga_jual', document.getElementById('input-barang-jual').value);
            formData.append('stok', document.getElementById('input-barang-stok').value || 0);
            formData.append('satuan', document.getElementById('input-barang-satuan').value);
            formData.append('sync_bundles', '1');

            const bundleRows = document.querySelectorAll('#barang-bundles-container .bundle-row-form');
            bundleRows.forEach((row, idx) => {
                const qty = row.querySelector('.bundle-qty-input').value;
                const harga = row.querySelector('.bundle-harga-input').value;
                const nama = row.querySelector('.bundle-nama-input').value;
                if (qty && harga !== '') {
                    formData.append(`bundles[${idx}][qty]`, qty);
                    formData.append(`bundles[${idx}][harga_bundle]`, harga);
                    if (nama) formData.append(`bundles[${idx}][nama_bundle]`, nama);
                    formData.append(`bundles[${idx}][aktif]`, '1');
                }
            });

            // Lampirkan file gambar jika ada
            const gambarFile = document.getElementById('input-barang-gambar').files[0];
            if (gambarFile) formData.append('gambar', gambarFile);

            // Selalu pakai POST (server mendukung POST /barang/{id} untuk update multipart)
            const url = id ? `${API_BASE}/barang/${id}` : `${API_BASE}/barang`;

            // Header: jangan set Content-Type — biarkan browser isi boundary otomatis
            const headers = { 'Authorization': `Bearer ${authToken}`, 'Accept': 'application/json' };

            try {
                const res = await fetch(url, { method: 'POST', headers, body: formData });
                if (res.status === 413) {
                    showToast('Gagal menyimpan: Ukuran file foto terlalu besar untuk server (maks. 2MB).', 'error');
                    return;
                }

                let json = null;
                try {
                    json = await res.json();
                } catch (_) {
                    showToast(`Gagal menyimpan: Respons server tidak valid (HTTP ${res.status}).`, 'error');
                    return;
                }

                if (json && json.status) {
                    showToast(json.message, 'success');
                    closeModal('modal-barang');
                    clearGambarPreviewOnly();
                    loadMasterBarang();
                    loadPosProducts();
                    loadDashboard();
                } else {
                    const errorList = json && json.errors ? Object.values(json.errors).flat().filter(Boolean) : [];
                    const errMsg = errorList.length > 0
                        ? errorList.join(', ')
                        : (json && json.message ? json.message : `Terjadi kesalahan (HTTP ${res.status})`);
                    showToast('Gagal menyimpan: ' + errMsg, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan', 'error');
            }
        }

        // Light-dismiss fallback for native <dialog closedby="any">
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const outside = (e, dialog) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            const detailDialog = document.getElementById('modal-detail-barang');
            if (detailDialog) {
                let pressedOutside = false;
                detailDialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e, detailDialog); });
                detailDialog.addEventListener('pointerup', (e) => { if (pressedOutside && outside(e, detailDialog)) detailDialog.close(); });
            }
        }

        async function openDetailBarangModal(id) {
            const dialog = document.getElementById('modal-detail-barang');
            const body = document.getElementById('detail-barang-body');
            const title = document.getElementById('detail-barang-title');

            let item = allProducts.find(p => p.id === id);
            try {
                const res = await fetch(`${API_BASE}/barang/${id}`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status && json.data) {
                    item = json.data;
                }
            } catch (err) {
                console.error(err);
            }

            if (!item) {
                showToast('Data produk tidak ditemukan.', 'error');
                return;
            }

            title.innerHTML = `<i class="fa-solid fa-box-open" style="color: var(--primary);"></i> Detail Produk: ${item.nama_barang}`;

            const imgHtml = item.gambar_full_url
                ? `<img src="${item.gambar_full_url}" alt="${item.nama_barang}" style="width:88px;height:88px;object-fit:cover;border-radius:12px;border:1px solid var(--light-border);flex-shrink:0;">`
                : `<div style="width:88px;height:88px;border-radius:12px;background:var(--light-bg);border:1px dashed var(--light-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:24px;flex-shrink:0;"><i class="fa-solid fa-image"></i></div>`;

            const bundles = item.bundles || [];
            const bundlesHtml = bundles.length > 0
                ? bundles.map(b => {
                    const hargaNormal = b.qty * Number(item.harga_jual || 0);
                    const hemat = Math.max(0, hargaNormal - Number(b.harga_bundle || 0));
                    return `
                        <div class="bundle-card-item">
                            <div>
                                <div style="font-weight:700; color:#065f46; font-size:13px;">
                                    ${b.nama_bundle || `Paket ${b.qty} ${item.satuan}`}
                                    ${!b.aktif ? '<span style="color:#dc2626;font-size:11px;">(Nonaktif)</span>' : ''}
                                </div>
                                <div style="font-size:12px; color:#047857;">Beli ${b.qty} ${item.satuan} &bull; Normal ${formatRupiah(hargaNormal)}</div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-weight:800; color:#047857; font-size:14px;">${formatRupiah(b.harga_bundle)}</div>
                                ${hemat > 0 ? `<div style="font-size:11px; color:#15803d; font-weight:700;">Hemat ${formatRupiah(hemat)}</div>` : ''}
                            </div>
                        </div>
                    `;
                }).join('')
                : `<div style="padding:12px; border-radius:10px; background:#f8fafc; border:1px dashed var(--light-border); color:var(--text-muted); font-size:13px; text-align:center;">Belum ada aturan harga bundling untuk produk ini.</div>`;

            const defaultSimQty = bundles.length > 0 ? bundles[0].qty : 5;

            body.innerHTML = `
                <div style="display:flex; gap:14px; align-items:center; margin-bottom:16px;">
                    ${imgHtml}
                    <div style="flex:1; min-width:0;">
                        <div style="font-size:16px; font-weight:800; color:var(--text-main);">${item.nama_barang}</div>
                        <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">
                            SKU: <code>${item.kode_sku}</code> &bull; Barcode: ${item.barcode || '-'} &bull; Kategori: ${item.kategori?.nama_kategori || '-'}
                        </div>
                        <div style="display:flex; gap:16px; margin-top:10px; flex-wrap:wrap;">
                            <div><span style="font-size:11px; color:var(--text-muted);">Harga Beli</span><div style="font-weight:700;">${formatRupiah(item.harga_beli)}</div></div>
                            <div><span style="font-size:11px; color:var(--text-muted);">Harga Ecer</span><div style="font-weight:800; color:var(--primary);">${formatRupiah(item.harga_jual)} / ${item.satuan}</div></div>
                            <div><span style="font-size:11px; color:var(--text-muted);">Stok</span><div style="font-weight:700;">${item.stok} ${item.satuan}</div></div>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <h4 style="font-size:13px; font-weight:700; margin:0 0 8px; color:var(--text-main);">
                        <i class="fa-solid fa-tags" style="color:var(--primary);"></i> Daftar Harga Bundling
                    </h4>
                    ${bundlesHtml}
                </div>

                <div style="background:#f8fafc; border:1px solid var(--light-border); border-radius:12px; padding:12px;">
                    <h4 style="font-size:13px; font-weight:700; margin:0 0 8px; color:var(--text-main);">
                        <i class="fa-solid fa-calculator" style="color:var(--primary);"></i> Cek Simulasi Harga Bundling
                    </h4>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="number" id="simulasi-bundle-qty" class="form-control" min="1" value="${defaultSimQty}" style="max-width:120px;">
                        <span style="font-size:13px; color:var(--text-muted);">${item.satuan}</span>
                        <button type="button" class="btn-primary" style="padding:8px 14px;" onclick="cekHargaDetailBarang(${item.id})">
                            <i class="fa-solid fa-check"></i> Cek Harga
                        </button>
                    </div>
                    <div id="simulasi-bundle-result" style="margin-top:10px; font-size:13px;"></div>
                </div>
            `;

            dialog.showModal();
            cekHargaDetailBarang(item.id);
        }

        async function cekHargaDetailBarang(barangId) {
            const qtyInput = document.getElementById('simulasi-bundle-qty');
            const resultEl = document.getElementById('simulasi-bundle-result');
            const jumlah = parseInt(qtyInput?.value || '1', 10);

            if (!jumlah || jumlah < 1) {
                resultEl.innerHTML = `<span style="color:#dc2626;">Jumlah minimal 1.</span>`;
                return;
            }

            resultEl.innerHTML = `<span style="color:var(--text-muted);">Menghitung...</span>`;

            try {
                const res = await fetch(`${API_BASE}/barang/cek-harga`, {
                    method: 'POST',
                    headers: apiHeaders(),
                    body: JSON.stringify({ barang_id: barangId, jumlah })
                });
                const json = await res.json();
                if (!json.status || !json.data) {
                    resultEl.innerHTML = `<span style="color:#dc2626;">${json.message || 'Gagal menghitung harga.'}</span>`;
                    return;
                }

                const d = json.data;
                const rincianLines = (d.rincian_bundle || []).map(r =>
                    `<li>${r.jumlah_bundle}x ${r.nama_bundle} (${r.qty_per_bundle} ${d.satuan}) = <strong>${formatRupiah(r.subtotal)}</strong></li>`
                );
                if (d.sisa_ecer && d.sisa_ecer.jumlah > 0) {
                    rincianLines.push(`<li>${d.sisa_ecer.jumlah} ${d.satuan} ecer @ ${formatRupiah(d.sisa_ecer.harga_satuan)} = <strong>${formatRupiah(d.sisa_ecer.subtotal)}</strong></li>`);
                }

                resultEl.innerHTML = `
                    <div style="background:white; border:1px solid ${d.is_bundle_applied ? '#86efac' : 'var(--light-border)'}; border-radius:10px; padding:10px 12px;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span>Total Bayar (${d.jumlah} ${d.satuan}):</span>
                            <strong style="font-size:16px; color:var(--primary);">${formatRupiah(d.total_harga)}</strong>
                        </div>
                        ${d.total_hemat > 0 ? `
                            <div style="display:flex; justify-content:space-between; font-size:12px; color:#15803d; margin-top:4px;">
                                <span>Harga Normal: <del>${formatRupiah(d.harga_normal)}</del></span>
                                <strong>Hemat ${formatRupiah(d.total_hemat)}</strong>
                            </div>
                        ` : ''}
                        <ul style="margin:8px 0 0 18px; padding:0; font-size:12px; color:var(--text-muted);">
                            ${rincianLines.join('')}
                        </ul>
                    </div>
                `;
            } catch (err) {
                console.error(err);
                resultEl.innerHTML = `<span style="color:#dc2626;">Terjadi kesalahan jaringan.</span>`;
            }
        }

        async function deleteBarang(id) {
            if (!confirm('Yakin ingin menghapus produk ini?')) return;

            try {
                const res = await fetch(`${API_BASE}/barang/${id}`, {
                    method: 'DELETE',
                    headers: apiHeaders()
                });
                const json = await res.json();
                if (json.status) {
                    showToast('Produk berhasil dihapus', 'success');
                    loadMasterBarang();
                    loadPosProducts();
                    loadDashboard();
                } else {
                    showToast(json.message, 'error');
                }
            } catch (err) {
                showToast('Gagal menghapus produk', 'error');
            }
        }

        // ============================================
        // 4. BELANJA BARANG / PURCHASING LOGIC
        // ============================================
        function loadBelanjaTab() {
            document.getElementById('belanja-tanggal').value = new Date().toISOString().split('T')[0];
            renderSupplierSelectOptions();
            if (document.getElementById('belanja-items-list').children.length === 0) {
                addBelanjaRow();
            }
            loadRiwayatBelanja();
        }

        function renderSupplierSelectOptions() {
            const select = document.getElementById('belanja-supplier-select');
            select.innerHTML = `<option value="">-- Pilih Supplier --</option>` +
                allSuppliers.map(s => `<option value="${s.id}">${s.nama_supplier}</option>`).join('');
        }

        function addBelanjaRow() {
            const container = document.getElementById('belanja-items-list');
            const row = document.createElement('div');
            row.className = 'belanja-item-row';
            row.style.cssText = 'display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 8px; align-items: center; background: #f8fafc; padding: 8px; border-radius: 8px;';

            row.innerHTML = `
                <select class="form-control belanja-row-barang" required onchange="onBelanjaProductSelect(this)">
                    <option value="">-- Pilih Barang --</option>
                    ${allProducts.map(p => `<option value="${p.id}" data-price="${p.harga_beli}">${p.nama_barang} (Stok: ${p.stok})</option>`).join('')}
                </select>
                <input type="number" class="form-control belanja-row-qty" placeholder="Jumlah" min="1" value="10" required>
                <input type="number" class="form-control belanja-row-price" placeholder="Harga Beli Satuan" min="0" required>
                <button type="button" class="btn-sm-action danger" onclick="this.parentElement.remove()"><i class="fa-solid fa-trash"></i></button>
            `;
            container.appendChild(row);
        }

        function onBelanjaProductSelect(selectEl) {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const defaultPrice = selectedOption.getAttribute('data-price') || 0;
            const priceInput = selectEl.parentElement.querySelector('.belanja-row-price');
            if (priceInput) priceInput.value = defaultPrice;
        }

        function quickReorder(productId) {
            switchTab('belanja');
            const container = document.getElementById('belanja-items-list');
            container.innerHTML = '';
            addBelanjaRow();

            setTimeout(() => {
                const firstRow = container.querySelector('.belanja-item-row');
                if (firstRow) {
                    const select = firstRow.querySelector('.belanja-row-barang');
                    select.value = productId;
                    onBelanjaProductSelect(select);
                }
            }, 100);
        }

        async function handleSimpanBelanja(e) {
            e.preventDefault();

            const rows = document.querySelectorAll('.belanja-item-row');
            if (rows.length === 0) {
                showToast('Tambahkan minimal 1 item belanjaan', 'error');
                return;
            }

            const items = [];
            rows.forEach(r => {
                const barangId = r.querySelector('.belanja-row-barang').value;
                const qty = Number(r.querySelector('.belanja-row-qty').value) || 0;
                const price = Number(r.querySelector('.belanja-row-price').value) || 0;

                if (barangId && qty > 0) {
                    items.push({ barang_id: Number(barangId), jumlah: qty, harga_beli_satuan: price });
                }
            });

            if (items.length === 0) {
                showToast('Mohon pilih barang yang dibelanjakan', 'error');
                return;
            }

            const payload = {
                supplier_id: Number(document.getElementById('belanja-supplier-select').value),
                no_faktur_pembelian: document.getElementById('belanja-no-faktur').value || null,
                tanggal: document.getElementById('belanja-tanggal').value,
                catatan: document.getElementById('belanja-catatan').value || null,
                items: items
            };

            try {
                const res = await fetch(`${API_BASE}/belanja`, {
                    method: 'POST',
                    headers: apiHeaders(),
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.status) {
                    showToast('Belanja berhasil disimpan dan stok otomatis bertambah!', 'success');
                    document.getElementById('form-belanja').reset();
                    document.getElementById('belanja-items-list').innerHTML = '';
                    addBelanjaRow();
                    loadRiwayatBelanja();
                    loadPosProducts();
                    loadDashboard();
                } else {
                    showToast('Gagal: ' + json.message, 'error');
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan', 'error');
            }
        }

        // Light-dismiss fallback for native <dialog closedby="any">
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const outside = (e, dialog) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            const detailDialog = document.getElementById('modal-detail-barang');
            if (detailDialog) {
                let pressedOutside = false;
                detailDialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e, detailDialog); });
                detailDialog.addEventListener('pointerup', (e) => { if (pressedOutside && outside(e, detailDialog)) detailDialog.close(); });
            }
        }

        async function openDetailBarangModal(id) {
            const dialog = document.getElementById('modal-detail-barang');
            const body = document.getElementById('detail-barang-body');
            const title = document.getElementById('detail-barang-title');

            let item = allProducts.find(p => p.id === id);
            try {
                const res = await fetch(`${API_BASE}/barang/${id}`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status && json.data) {
                    item = json.data;
                }
            } catch (err) {
                console.error(err);
            }

            if (!item) {
                showToast('Data produk tidak ditemukan.', 'error');
                return;
            }

            title.innerHTML = `<i class="fa-solid fa-box-open" style="color: var(--primary);"></i> Detail Produk: ${item.nama_barang}`;

            const imgHtml = item.gambar_full_url
                ? `<img src="${item.gambar_full_url}" alt="${item.nama_barang}" style="width:88px;height:88px;object-fit:cover;border-radius:12px;border:1px solid var(--light-border);flex-shrink:0;">`
                : `<div style="width:88px;height:88px;border-radius:12px;background:var(--light-bg);border:1px dashed var(--light-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:24px;flex-shrink:0;"><i class="fa-solid fa-image"></i></div>`;

            const bundles = item.bundles || [];
            const bundlesHtml = bundles.length > 0
                ? bundles.map(b => {
                    const hargaNormal = b.qty * Number(item.harga_jual || 0);
                    const hemat = Math.max(0, hargaNormal - Number(b.harga_bundle || 0));
                    return `
                        <div class="bundle-card-item">
                            <div>
                                <div style="font-weight:700; color:#065f46; font-size:13px;">
                                    ${b.nama_bundle || `Paket ${b.qty} ${item.satuan}`}
                                    ${!b.aktif ? '<span style="color:#dc2626;font-size:11px;">(Nonaktif)</span>' : ''}
                                </div>
                                <div style="font-size:12px; color:#047857;">Beli ${b.qty} ${item.satuan} &bull; Normal ${formatRupiah(hargaNormal)}</div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-weight:800; color:#047857; font-size:14px;">${formatRupiah(b.harga_bundle)}</div>
                                ${hemat > 0 ? `<div style="font-size:11px; color:#15803d; font-weight:700;">Hemat ${formatRupiah(hemat)}</div>` : ''}
                            </div>
                        </div>
                    `;
                }).join('')
                : `<div style="padding:12px; border-radius:10px; background:#f8fafc; border:1px dashed var(--light-border); color:var(--text-muted); font-size:13px; text-align:center;">Belum ada aturan harga bundling untuk produk ini.</div>`;

            const defaultSimQty = bundles.length > 0 ? bundles[0].qty : 5;

            body.innerHTML = `
                <div style="display:flex; gap:14px; align-items:center; margin-bottom:16px;">
                    ${imgHtml}
                    <div style="flex:1; min-width:0;">
                        <div style="font-size:16px; font-weight:800; color:var(--text-main);">${item.nama_barang}</div>
                        <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">
                            SKU: <code>${item.kode_sku}</code> &bull; Barcode: ${item.barcode || '-'} &bull; Kategori: ${item.kategori?.nama_kategori || '-'}
                        </div>
                        <div style="display:flex; gap:16px; margin-top:10px; flex-wrap:wrap;">
                            <div><span style="font-size:11px; color:var(--text-muted);">Harga Beli</span><div style="font-weight:700;">${formatRupiah(item.harga_beli)}</div></div>
                            <div><span style="font-size:11px; color:var(--text-muted);">Harga Ecer</span><div style="font-weight:800; color:var(--primary);">${formatRupiah(item.harga_jual)} / ${item.satuan}</div></div>
                            <div><span style="font-size:11px; color:var(--text-muted);">Stok</span><div style="font-weight:700;">${item.stok} ${item.satuan}</div></div>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <h4 style="font-size:13px; font-weight:700; margin:0 0 8px; color:var(--text-main);">
                        <i class="fa-solid fa-tags" style="color:var(--primary);"></i> Daftar Harga Bundling
                    </h4>
                    ${bundlesHtml}
                </div>

                <div style="background:#f8fafc; border:1px solid var(--light-border); border-radius:12px; padding:12px;">
                    <h4 style="font-size:13px; font-weight:700; margin:0 0 8px; color:var(--text-main);">
                        <i class="fa-solid fa-calculator" style="color:var(--primary);"></i> Cek Simulasi Harga Bundling
                    </h4>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="number" id="simulasi-bundle-qty" class="form-control" min="1" value="${defaultSimQty}" style="max-width:120px;">
                        <span style="font-size:13px; color:var(--text-muted);">${item.satuan}</span>
                        <button type="button" class="btn-primary" style="padding:8px 14px;" onclick="cekHargaDetailBarang(${item.id})">
                            <i class="fa-solid fa-check"></i> Cek Harga
                        </button>
                    </div>
                    <div id="simulasi-bundle-result" style="margin-top:10px; font-size:13px;"></div>
                </div>
            `;

            dialog.showModal();
            cekHargaDetailBarang(item.id);
        }

        async function cekHargaDetailBarang(barangId) {
            const qtyInput = document.getElementById('simulasi-bundle-qty');
            const resultEl = document.getElementById('simulasi-bundle-result');
            const jumlah = parseInt(qtyInput?.value || '1', 10);

            if (!jumlah || jumlah < 1) {
                resultEl.innerHTML = `<span style="color:#dc2626;">Jumlah minimal 1.</span>`;
                return;
            }

            resultEl.innerHTML = `<span style="color:var(--text-muted);">Menghitung...</span>`;

            try {
                const res = await fetch(`${API_BASE}/barang/cek-harga`, {
                    method: 'POST',
                    headers: apiHeaders(),
                    body: JSON.stringify({ barang_id: barangId, jumlah })
                });
                const json = await res.json();
                if (!json.status || !json.data) {
                    resultEl.innerHTML = `<span style="color:#dc2626;">${json.message || 'Gagal menghitung harga.'}</span>`;
                    return;
                }

                const d = json.data;
                const rincianLines = (d.rincian_bundle || []).map(r =>
                    `<li>${r.jumlah_bundle}x ${r.nama_bundle} (${r.qty_per_bundle} ${d.satuan}) = <strong>${formatRupiah(r.subtotal)}</strong></li>`
                );
                if (d.sisa_ecer && d.sisa_ecer.jumlah > 0) {
                    rincianLines.push(`<li>${d.sisa_ecer.jumlah} ${d.satuan} ecer @ ${formatRupiah(d.sisa_ecer.harga_satuan)} = <strong>${formatRupiah(d.sisa_ecer.subtotal)}</strong></li>`);
                }

                resultEl.innerHTML = `
                    <div style="background:white; border:1px solid ${d.is_bundle_applied ? '#86efac' : 'var(--light-border)'}; border-radius:10px; padding:10px 12px;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span>Total Bayar (${d.jumlah} ${d.satuan}):</span>
                            <strong style="font-size:16px; color:var(--primary);">${formatRupiah(d.total_harga)}</strong>
                        </div>
                        ${d.total_hemat > 0 ? `
                            <div style="display:flex; justify-content:space-between; font-size:12px; color:#15803d; margin-top:4px;">
                                <span>Harga Normal: <del>${formatRupiah(d.harga_normal)}</del></span>
                                <strong>Hemat ${formatRupiah(d.total_hemat)}</strong>
                            </div>
                        ` : ''}
                        <ul style="margin:8px 0 0 18px; padding:0; font-size:12px; color:var(--text-muted);">
                            ${rincianLines.join('')}
                        </ul>
                    </div>
                `;
            } catch (err) {
                console.error(err);
                resultEl.innerHTML = `<span style="color:#dc2626;">Terjadi kesalahan jaringan.</span>`;
            }
        }

        async function loadRiwayatBelanja() {
            try {
                const res = await fetch(`${API_BASE}/belanja`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    const tbody = document.getElementById('riwayat-belanja-tbody');
                    const list = json.data.data || json.data;

                    if (list.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada riwayat belanja.</td></tr>`;
                        return;
                    }

                    tbody.innerHTML = list.map(b => `
                        <tr>
                            <td><code>${b.no_faktur_pembelian}</code></td>
                            <td style="font-weight: 600;">${b.supplier?.nama_supplier || '-'}</td>
                            <td>${b.tanggal}</td>
                            <td style="font-weight: 700; color: #0284c7;">${formatRupiah(b.total_belanja)}</td>
                            <td><small>${b.details?.length || 0} macam barang</small></td>
                        </tr>
                    `).join('');
                }
            } catch (e) {
                console.error(e);
            }
        }

        // ============================================
        // 5. LAPORAN LABA RUGI & RIWAYAT NOTA
        // ============================================
        async function loadLabaRugiReport() {
            if (currentRole !== 'pemilik') {
                showToast('Menu laporan finansial hanya dapat diakses oleh Pemilik Toko.', 'error');
                return;
            }

            const startDate = document.getElementById('laporan-start-date').value;
            const endDate = document.getElementById('laporan-end-date').value;

            let url = `${API_BASE}/laporan/laba-rugi`;
            const params = new URLSearchParams();
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);
            if (params.toString()) url += `?${params.toString()}`;

            try {
                const res = await fetch(url, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    const d = json.data;
                    document.getElementById('lap-val-penjualan').innerText = formatRupiah(d.pendapatan_penjualan.total_penjualan);
                    document.getElementById('lap-val-breakdown').innerText = 
                        `Tunai: ${formatRupiah(d.pendapatan_penjualan.metode_tunai)} | QRIS: ${formatRupiah(d.pendapatan_penjualan.metode_qris)}`;
                    
                    document.getElementById('lap-val-hpp').innerText = formatRupiah(d.pengeluaran_dan_hpp.hpp_barang_terjual);
                    document.getElementById('lap-val-laba').innerText = formatRupiah(d.laba_rugi.laba_kotor_penjualan);
                    document.getElementById('lap-val-belanja').innerText = formatRupiah(d.pengeluaran_dan_hpp.total_belanja_supplier);

                    loadRiwayatPenjualan();
                }
            } catch (err) {
                console.error(err);
            }
        }

        async function loadRiwayatPenjualan() {
            try {
                const res = await fetch(`${API_BASE}/penjualan`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    const tbody = document.getElementById('riwayat-penjualan-tbody');
                    const list = json.data.data || json.data;

                    if (list.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: var(--text-muted);">Belum ada riwayat transaksi penjualan.</td></tr>`;
                        return;
                    }

                    tbody.innerHTML = list.map(p => `
                        <tr>
                            <td><code>${p.no_nota}</code></td>
                            <td>${new Date(p.tanggal).toLocaleString('id-ID')}</td>
                            <td>${p.kasir?.name || 'Kasir'}</td>
                            <td><span class="role-badge ${p.metode_pembayaran === 'qris' ? 'role-pemilik' : 'role-kasir'}">${p.metode_pembayaran.toUpperCase()}</span></td>
                            <td style="font-weight: 700;">${formatRupiah(p.total_belanja)}</td>
                            <td>${formatRupiah(p.jumlah_bayar)}</td>
                            <td>${formatRupiah(p.kembalian)}</td>
                            <td>
                                <a href="${API_BASE}/penjualan/${p.id}/cetak-struk" target="_blank" class="btn-sm-action" style="color: var(--primary);">
                                    <i class="fa-solid fa-file-pdf"></i> Struk PDF
                                </a>
                            </td>
                        </tr>
                    `).join('');
                }
            } catch (e) {
                console.error(e);
            }
        }

        // ============================================
        // 6. PENGATURAN SISTEM, PROFIL, ALAMAT & TELP
        // ============================================
        let allUsers = [];
        let currentStoreSettings = null;
        let currentUserProfile = null;

        function switchSettingsSubTab(subTabId) {
            document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.settings-subnav-btn').forEach(b => b.classList.remove('active'));

            const targetPanel = document.getElementById(`subtab-${subTabId}`);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }

            const subButtons = document.querySelectorAll('.settings-subnav-btn');
            subButtons.forEach(btn => {
                if (btn.getAttribute('onclick')?.includes(subTabId)) {
                    btn.classList.add('active');
                }
            });

            if (subTabId === 'profile') loadProfileSettings();
            if (subTabId === 'store') loadStoreSettings();
            if (subTabId === 'users') loadUsersList();
        }

        async function loadPengaturanTab() {
            // Setup role-based access for settings subnav
            const btnUsers = document.getElementById('btn-subnav-users');
            const alertStoreReadonly = document.getElementById('alert-store-kasir-readonly');
            const btnSaveStoreContainer = document.getElementById('btn-save-store-container');
            const storeInputs = document.querySelectorAll('#form-store-settings input, #form-store-settings textarea');
            const roleIndicator = document.getElementById('settings-role-indicator');

            if (roleIndicator) {
                if (currentRole === 'pemilik') {
                    roleIndicator.innerHTML = '<span class="badge-role-pill role-pemilik"><i class="fa-solid fa-crown"></i> Mode Pemilik Toko (Full Access)</span>';
                } else {
                    roleIndicator.innerHTML = '<span class="badge-role-pill role-kasir"><i class="fa-solid fa-bolt"></i> Mode Kasir (Restricted)</span>';
                }
            }

            if (currentRole === 'pemilik') {
                if (btnUsers) btnUsers.style.display = 'inline-flex';
                if (alertStoreReadonly) alertStoreReadonly.style.display = 'none';
                if (btnSaveStoreContainer) btnSaveStoreContainer.style.display = 'flex';
                storeInputs.forEach(input => input.removeAttribute('disabled'));
            } else {
                // Kasir cannot manage users and only view store info
                if (btnUsers) btnUsers.style.display = 'none';
                if (alertStoreReadonly) alertStoreReadonly.style.display = 'block';
                if (btnSaveStoreContainer) btnSaveStoreContainer.style.display = 'none';
                storeInputs.forEach(input => input.setAttribute('disabled', 'true'));
            }

            // Default activate subtab profile
            switchSettingsSubTab('profile');
        }

        async function loadProfileSettings() {
            try {
                const res = await fetch(`${API_BASE}/profile`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    currentUserProfile = json.data;
                    const u = json.data;

                    // Header card
                    document.getElementById('profile-avatar-char').innerText = (u.name || 'U').charAt(0).toUpperCase();
                    document.getElementById('profile-card-name').innerText = u.name;
                    document.getElementById('profile-card-email').innerText = u.email;
                    document.getElementById('profile-card-role').className = `badge-role-pill role-${u.role}`;
                    document.getElementById('profile-card-role').innerText = u.role === 'pemilik' ? 'Pemilik Toko' : 'Kasir Toko';
                    document.getElementById('profile-card-created').innerText = u.created_at ? new Date(u.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';

                    // Form inputs
                    document.getElementById('setting-user-name').value = u.name || '';
                    document.getElementById('setting-user-email').value = u.email || '';
                    document.getElementById('setting-user-telepon').value = u.telepon || '';
                    document.getElementById('setting-user-alamat').value = u.alamat || '';
                    document.getElementById('setting-user-old-password').value = '';
                    document.getElementById('setting-user-new-password').value = '';
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function saveProfileSettings(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-save-profile');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

            const payload = {
                name: document.getElementById('setting-user-name').value.trim(),
                email: document.getElementById('setting-user-email').value.trim(),
                telepon: document.getElementById('setting-user-telepon').value.trim(),
                alamat: document.getElementById('setting-user-alamat').value.trim(),
            };

            const oldPwd = document.getElementById('setting-user-old-password').value;
            const newPwd = document.getElementById('setting-user-new-password').value;

            if (newPwd) {
                payload.password_lama = oldPwd;
                payload.password_baru = newPwd;
            }

            try {
                const res = await fetch(`${API_BASE}/profile`, {
                    method: 'PUT',
                    headers: apiHeaders(),
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.status) {
                    showToast(json.message || 'Profil berhasil disimpan!', 'success');
                    updateUserHeader(json.data);
                    localStorage.setItem('nurmart_user', JSON.stringify(json.data));
                    loadProfileSettings();
                } else {
                    const errMsg = json.errors ? Object.values(json.errors).flat().join('<br>') : json.message;
                    showToast(errMsg, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Gagal menghubungi server.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Profil Saya';
            }
        }

        async function loadStoreSettings() {
            try {
                const res = await fetch(`${API_BASE}/pengaturan`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    currentStoreSettings = json.data;
                    const s = json.data;

                    document.getElementById('setting-store-name').value = s.nama_toko || '';
                    document.getElementById('setting-store-slogan').value = s.slogan || '';
                    document.getElementById('setting-store-phone').value = s.no_telepon || '';
                    document.getElementById('setting-store-address').value = s.alamat || '';
                    document.getElementById('setting-store-footer').value = s.footer_struk || '';

                    updateLiveReceiptPreview();
                }
            } catch (e) {
                console.error(e);
            }
        }

        function updateLiveReceiptPreview() {
            const name = document.getElementById('setting-store-name').value || 'TOKO KELONTONG NURMART';
            const slogan = document.getElementById('setting-store-slogan').value || '';
            const phone = document.getElementById('setting-store-phone').value || '';
            const address = document.getElementById('setting-store-address').value || '';
            const footer = document.getElementById('setting-store-footer').value || 'Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.';

            document.getElementById('preview-store-name').innerText = name;
            document.getElementById('preview-store-slogan').innerText = slogan;
            document.getElementById('preview-store-address').innerText = address;
            document.getElementById('preview-store-phone').innerText = phone ? `Telp / WA: ${phone}` : '';
            document.getElementById('preview-store-footer').innerText = footer;
            document.getElementById('preview-store-footer-phone').innerText = phone ? `Layanan Pelanggan: ${phone}` : '';
        }

        async function saveStoreSettings(e) {
            e.preventDefault();
            if (currentRole !== 'pemilik') {
                showToast('Hanya Pemilik Toko yang dapat mengubah informasi toko.', 'error');
                return;
            }

            const btn = document.getElementById('btn-save-store');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

            const payload = {
                nama_toko: document.getElementById('setting-store-name').value.trim(),
                slogan: document.getElementById('setting-store-slogan').value.trim(),
                no_telepon: document.getElementById('setting-store-phone').value.trim(),
                alamat: document.getElementById('setting-store-address').value.trim(),
                footer_struk: document.getElementById('setting-store-footer').value.trim(),
            };

            try {
                const res = await fetch(`${API_BASE}/pengaturan`, {
                    method: 'PUT',
                    headers: apiHeaders(),
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.status) {
                    showToast(json.message || 'Pengaturan toko berhasil disimpan!', 'success');
                    currentStoreSettings = json.data;
                    updateLiveReceiptPreview();
                } else {
                    const errMsg = json.errors ? Object.values(json.errors).flat().join('<br>') : json.message;
                    showToast(errMsg, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Gagal menghubungi server.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan Toko';
            }
        }

        async function loadUsersList() {
            if (currentRole !== 'pemilik') return;

            const tbody = document.getElementById('users-tbody');
            tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 24px;"><i class="fa-solid fa-spinner fa-spin"></i> Memuat data pengguna...</td></tr>';

            try {
                const res = await fetch(`${API_BASE}/users`, { headers: apiHeaders() });
                const json = await res.json();
                if (json.status) {
                    allUsers = json.data;
                    renderUsersTable(allUsers);
                }
            } catch (e) {
                console.error(e);
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: var(--danger); padding: 24px;">Gagal memuat pengguna.</td></tr>';
            }
        }

        function renderUsersTable(users) {
            const tbody = document.getElementById('users-tbody');
            if (!users || users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 24px;">Tidak ada data pengguna ditemukan.</td></tr>';
                return;
            }

            const currentUserId = currentUserProfile?.id;

            tbody.innerHTML = users.map((u, idx) => {
                const isSelf = currentUserId && currentUserId === u.id;
                const roleBadge = u.role === 'pemilik' 
                    ? '<span class="badge-role-pill role-pemilik"><i class="fa-solid fa-crown"></i> Pemilik</span>' 
                    : '<span class="badge-role-pill role-kasir"><i class="fa-solid fa-user-tag"></i> Kasir</span>';
                
                const createdDate = u.created_at ? new Date(u.created_at).toLocaleDateString('id-ID') : '-';

                return `
                    <tr>
                        <td style="font-weight: 600;">${idx + 1}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: ${u.role === 'pemilik' ? '#f59e0b' : '#059669'}; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">
                                    ${(u.name || 'U').charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--text-main);">${u.name} ${isSelf ? '<span style="font-size: 10px; background: #e0f2fe; color: #0284c7; padding: 2px 6px; border-radius: 4px; font-weight: 600;">Anda</span>' : ''}</div>
                                </div>
                            </div>
                        </td>
                        <td>${u.email}</td>
                        <td>${roleBadge}</td>
                        <td>${u.telepon ? `<i class="fa-solid fa-phone" style="font-size: 11px; color: var(--primary);"></i> ${u.telepon}` : '<span style="color: var(--text-muted);">-</span>'}</td>
                        <td style="max-width: 200px; white-space: normal; font-size: 12px;">${u.alamat || '<span style="color: var(--text-muted);">-</span>'}</td>
                        <td style="font-size: 12px; color: var(--text-muted);">${createdDate}</td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 6px;">
                                <button type="button" class="btn-sm-action" onclick="openModalEditUser(${u.id})" title="Edit Pengguna">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                ${!isSelf ? `
                                    <button type="button" class="btn-sm-action" style="color: var(--danger);" onclick="deleteUserConfirm(${u.id}, '${u.name.replace(/'/g, "\\'")}')" title="Hapus Pengguna">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                ` : ''}
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function filterUsersList() {
            const query = (document.getElementById('search-users-input').value || '').toLowerCase().trim();
            if (!query) {
                renderUsersTable(allUsers);
                return;
            }

            const filtered = allUsers.filter(u => 
                (u.name && u.name.toLowerCase().includes(query)) ||
                (u.email && u.email.toLowerCase().includes(query)) ||
                (u.telepon && u.telepon.toLowerCase().includes(query)) ||
                (u.alamat && u.alamat.toLowerCase().includes(query))
            );
            renderUsersTable(filtered);
        }

        function openModalAddUser() {
            document.getElementById('modal-user-id').value = '';
            document.getElementById('modal-user-title').innerHTML = '<i class="fa-solid fa-user-plus" style="color: var(--primary);"></i> Tambah Pengguna Baru';
            document.getElementById('modal-user-name').value = '';
            document.getElementById('modal-user-email').value = '';
            document.getElementById('modal-user-role').value = 'kasir';
            document.getElementById('modal-user-telepon').value = '';
            document.getElementById('modal-user-alamat').value = '';
            document.getElementById('modal-user-password').value = '';
            document.getElementById('modal-user-password').setAttribute('required', 'true');
            document.getElementById('modal-user-password-required').style.display = 'inline';
            document.getElementById('modal-user-password-hint').innerText = 'Password wajib diisi minimal 6 karakter.';
            openModal('modal-user');
        }

        function openModalEditUser(userId) {
            const user = allUsers.find(u => u.id === userId);
            if (!user) return;

            document.getElementById('modal-user-id').value = user.id;
            document.getElementById('modal-user-title').innerHTML = '<i class="fa-solid fa-user-pen" style="color: var(--primary);"></i> Edit Data Pengguna';
            document.getElementById('modal-user-name').value = user.name || '';
            document.getElementById('modal-user-email').value = user.email || '';
            document.getElementById('modal-user-role').value = user.role || 'kasir';
            document.getElementById('modal-user-telepon').value = user.telepon || '';
            document.getElementById('modal-user-alamat').value = user.alamat || '';
            document.getElementById('modal-user-password').value = '';
            document.getElementById('modal-user-password').removeAttribute('required');
            document.getElementById('modal-user-password-required').style.display = 'none';
            document.getElementById('modal-user-password-hint').innerText = 'Kosongkan jika password tidak ingin diubah.';
            openModal('modal-user');
        }

        async function saveUserModal(e) {
            e.preventDefault();
            const id = document.getElementById('modal-user-id').value;
            const btn = document.getElementById('btn-save-user-modal');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

            const payload = {
                name: document.getElementById('modal-user-name').value.trim(),
                email: document.getElementById('modal-user-email').value.trim(),
                role: document.getElementById('modal-user-role').value,
                telepon: document.getElementById('modal-user-telepon').value.trim(),
                alamat: document.getElementById('modal-user-alamat').value.trim(),
            };

            const pwd = document.getElementById('modal-user-password').value;
            if (pwd) {
                payload.password = pwd;
            }

            const url = id ? `${API_BASE}/users/${id}` : `${API_BASE}/users`;
            const method = id ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: apiHeaders(),
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.status) {
                    showToast(json.message || 'Pengguna berhasil disimpan!', 'success');
                    closeModal('modal-user');
                    loadUsersList();
                } else {
                    const err = json.errors ? Object.values(json.errors).flat().join('<br>') : json.message;
                    showToast(err, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Gagal menghubungi server.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Data Pengguna';
            }
        }

        async function deleteUserConfirm(userId, userName) {
            if (!confirm(`Yakin ingin menghapus pengguna "${userName}"? Tindakan ini tidak dapat dibatalkan.`)) {
                return;
            }

            try {
                const res = await fetch(`${API_BASE}/users/${userId}`, {
                    method: 'DELETE',
                    headers: apiHeaders()
                });
                const json = await res.json();
                if (json.status) {
                    showToast(json.message || 'Pengguna berhasil dihapus.', 'success');
                    loadUsersList();
                } else {
                    showToast(json.message || 'Gagal menghapus pengguna.', 'error');
                }
            } catch (e) {
                console.error(e);
                showToast('Terjadi kesalahan jaringan.', 'error');
            }
        }

        // ============================================
        // 8. MANAJEMEN PESANAN ONLINE (CEK PESANAN)
        // ============================================

        async function loadPesananTab() {
            const grid = document.getElementById('pesanan-cards-grid');
            const emptyState = document.getElementById('pesanan-empty-state');
            if (!grid) return;

            // Show loading state
            grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:48px 20px;color:var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="font-size:28px;color:var(--primary);margin-bottom:12px;display:block;"></i><p style="font-weight:600;">Memuat data pesanan...</p></div>`;
            if (emptyState) emptyState.style.display = 'none';

            try {
                let url = `${API_BASE}/pesanan?per_page=100`;
                if (currentPesananFilterStatus && currentPesananFilterStatus !== 'semua') {
                    url += `&status=${currentPesananFilterStatus}`;
                }

                const res = await fetch(url, { headers: apiHeaders() });
                const json = await res.json();

                if (json.status && json.data) {
                    const summary = json.data.summary || {};
                    const list = json.data.pesanan?.data || [];
                    allPesanan = list;

                    // Update metrics
                    if (document.getElementById('val-pesanan-menunggu')) document.getElementById('val-pesanan-menunggu').textContent = summary.menunggu || 0;
                    if (document.getElementById('val-pesanan-diproses')) document.getElementById('val-pesanan-diproses').textContent = summary.diproses || 0;
                    if (document.getElementById('val-pesanan-selesai')) document.getElementById('val-pesanan-selesai').textContent = summary.selesai || 0;
                    if (document.getElementById('val-pesanan-dibatalkan')) document.getElementById('val-pesanan-dibatalkan').textContent = summary.dibatalkan || 0;

                    // Update navbar badge
                    const badge = document.getElementById('badge-pesanan-menunggu');
                    if (badge) {
                        const count = summary.menunggu || 0;
                        if (count > 0) {
                            badge.textContent = count;
                            badge.style.display = 'inline-block';
                        } else {
                            badge.style.display = 'none';
                        }
                    }

                    renderPesananTable(allPesanan);
                } else {
                    grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:48px 20px;color:var(--text-muted);"><i class="fa-solid fa-circle-exclamation" style="font-size:32px;color:#f59e0b;margin-bottom:12px;display:block;"></i><p style="font-weight:600;">${json.message || 'Gagal memuat pesanan.'}</p></div>`;
                }
            } catch (err) {
                console.error('Pesanan load error:', err);
                grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:48px 20px;color:var(--text-muted);"><i class="fa-solid fa-triangle-exclamation" style="font-size:32px;color:#ef4444;margin-bottom:12px;display:block;"></i><p style="font-weight:600;">Gagal terhubung ke server.</p></div>`;
            }
        }

        function filterPesananStatus(status) {
            currentPesananFilterStatus = status;
            const select = document.getElementById('filter-pesanan-status-select');
            if (select) select.value = status;
            loadPesananTab();
        }

        function filterPesananList() {
            const query = (document.getElementById('search-pesanan-input')?.value || '').trim().toLowerCase();
            if (!query) {
                renderPesananTable(allPesanan);
                return;
            }

            const filtered = allPesanan.filter(p => {
                return (p.no_pesanan && p.no_pesanan.toLowerCase().includes(query)) ||
                       (p.nama_pemesan && p.nama_pemesan.toLowerCase().includes(query)) ||
                       (p.no_telepon && p.no_telepon.toLowerCase().includes(query)) ||
                       (p.alamat && p.alamat.toLowerCase().includes(query));
            });

            renderPesananTable(filtered);
        }

        function getStatusBadgeHtml(status) {
            switch (status) {
                case 'menunggu':
                    return `<span style="background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-clock"></i> Menunggu</span>`;
                case 'diproses':
                    return `<span style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-boxes-packing"></i> Diproses</span>`;
                case 'selesai':
                    return `<span style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-circle-check"></i> Selesai</span>`;
                case 'dibatalkan':
                    return `<span style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-circle-xmark"></i> Dibatalkan</span>`;
                default:
                    return `<span style="background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 999px;">${status}</span>`;
            }
        }

        function renderPesananTable(list) {
            const grid = document.getElementById('pesanan-cards-grid');
            const emptyState = document.getElementById('pesanan-empty-state');
            if (!grid) return;

            if (!list || list.length === 0) {
                grid.innerHTML = '';
                if (emptyState) emptyState.style.display = 'block';
                return;
            }

            if (emptyState) emptyState.style.display = 'none';

            grid.innerHTML = list.map(p => {
                // Status styling
                const statusColors = {
                    menunggu:   { bg: '#fffbeb', border: '#fcd34d', text: '#b45309', icon: 'fa-clock', label: 'Menunggu' },
                    diproses:   { bg: '#eff6ff', border: '#93c5fd', text: '#1d4ed8', icon: 'fa-boxes-packing', label: 'Diproses' },
                    selesai:    { bg: '#f0fdf4', border: '#86efac', text: '#15803d', icon: 'fa-circle-check', label: 'Selesai' },
                    dibatalkan: { bg: '#fff1f2', border: '#fca5a5', text: '#b91c1c', icon: 'fa-circle-xmark', label: 'Dibatalkan' },
                };
                const sc = statusColors[p.status] || { bg: '#f8fafc', border: '#e2e8f0', text: '#64748b', icon: 'fa-question', label: p.status };

                // Format tanggal
                const tgl = p.tanggal ? new Date(p.tanggal).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) : '-';

                // WA Link
                let waHtml = '-';
                if (p.no_telepon) {
                    const cleanPhone = p.no_telepon.replace(/^0/, '62').replace(/[^0-9]/g, '');
                    waHtml = `<a href="https://api.whatsapp.com/send?phone=${cleanPhone}" target="_blank" style="color:#10b981; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:4px;"><i class="fa-brands fa-whatsapp"></i>${p.no_telepon}</a>`;
                }

                // Items summary (2 first)
                let itemsHtml = '<span style="color:var(--text-muted);font-size:12px;">Tidak ada item</span>';
                if (p.details && p.details.length > 0) {
                    const shown = p.details.slice(0, 2).map(d => {
                        const name = d.barang ? d.barang.nama_barang : 'Barang';
                        return `<span style="display:inline-flex;align-items:center;gap:5px;background:#f1f5f9;border-radius:6px;padding:2px 8px;font-size:12px;font-weight:600;">${name}<span style="background:var(--primary);color:white;border-radius:999px;padding:1px 6px;font-size:10px;">×${d.jumlah}</span></span>`;
                    }).join(' ');
                    const moreCount = p.details.length - 2;
                    const moreHtml = moreCount > 0 ? `<span style="font-size:11px;color:var(--text-muted);font-weight:600;">+${moreCount} lainnya</span>` : '';
                    itemsHtml = `<div style="display:flex;flex-wrap:wrap;gap:4px;align-items:center;">${shown}${moreHtml}</div>`;
                }

                // Action buttons
                let actionBtns = `
                    <button class="btn-sm-action" onclick="openModalDetailPesanan(${p.id})" style="flex:1;justify-content:center;"><i class="fa-solid fa-eye"></i> Detail</button>
                    <a href="${API_BASE}/pesanan/${p.id}/cetak-struk" target="_blank" class="btn-sm-action" style="background:#475569;color:white;border-color:#475569;text-decoration:none;display:inline-flex;align-items:center;gap:4px;padding:6px 10px;" title="Cetak Struk Pesanan PDF"><i class="fa-solid fa-print"></i> Struk</a>
                `;

                if (p.status === 'menunggu') {
                    actionBtns += `
                        <button class="btn-sm-action" style="flex:1;justify-content:center;background:#0284c7;color:white;border-color:#0284c7;" title="Proses Pesanan" onclick="updateStatusPesanan(${p.id}, 'diproses')"><i class="fa-solid fa-boxes-packing"></i> Proses</button>
                        <button class="btn-sm-action" style="background:#ef4444;color:white;border-color:#ef4444;padding:6px 10px;" title="Batalkan Pesanan" onclick="confirmCancelPesanan(${p.id}, '${p.no_pesanan.replace(/'/g, "\\'")}', '${p.nama_pemesan.replace(/'/g, "\\'")}')"><i class="fa-solid fa-ban"></i></button>
                    `;
                } else if (p.status === 'diproses') {
                    actionBtns += `
                        <button class="btn-sm-action" style="flex:1;justify-content:center;background:#059669;color:white;border-color:#059669;" title="Selesaikan Pesanan" onclick="updateStatusPesanan(${p.id}, 'selesai')"><i class="fa-solid fa-circle-check"></i> Selesai</button>
                        <button class="btn-sm-action" style="background:#ef4444;color:white;border-color:#ef4444;padding:6px 10px;" title="Batalkan Pesanan" onclick="confirmCancelPesanan(${p.id}, '${p.no_pesanan.replace(/'/g, "\\'")}', '${p.nama_pemesan.replace(/'/g, "\\'")}')"><i class="fa-solid fa-ban"></i></button>
                    `;
                } else if (p.status === 'selesai') {
                    actionBtns += `
                        <button class="btn-sm-action" style="background:#f1f5f9;color:#0284c7;border-color:#cbd5e1;" title="Kembalikan ke Diproses" onclick="updateStatusPesanan(${p.id}, 'diproses')"><i class="fa-solid fa-rotate-left"></i> Proses</button>
                        <button class="btn-sm-action" style="background:#fef2f2;color:#ef4444;border-color:#fecaca;padding:6px 10px;" title="Batalkan Pesanan" onclick="confirmCancelPesanan(${p.id}, '${p.no_pesanan.replace(/'/g, "\\'")}', '${p.nama_pemesan.replace(/'/g, "\\'")}')"><i class="fa-solid fa-ban"></i></button>
                    `;
                } else if (p.status === 'dibatalkan') {
                    actionBtns += `
                        <button class="btn-sm-action" style="flex:1;justify-content:center;background:#0284c7;color:white;border-color:#0284c7;" title="Aktifkan Kembali Pesanan" onclick="updateStatusPesanan(${p.id}, 'menunggu')"><i class="fa-solid fa-rotate-left"></i> Aktifkan</button>
                    `;
                }

                // Delete button on card
                actionBtns += `
                    <button class="btn-sm-action" style="background:transparent;color:#ef4444;border-color:#fecaca;padding:6px 10px;" title="Hapus Pesanan Permanen" onclick="confirmDeletePesanan(${p.id}, '${p.no_pesanan.replace(/'/g, "\\'")}', '${p.nama_pemesan.replace(/'/g, "\\'")}')">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                `;

                return `
                    <div style="background:white;border-radius:16px;border:1.5px solid ${sc.border};overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.06)'">
                        <!-- Card Header: Status & Order No -->
                        <div style="background:${sc.bg};padding:14px 16px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid ${sc.border};">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="width:34px;height:34px;border-radius:50%;background:${sc.text}20;color:${sc.text};display:flex;align-items:center;justify-content:center;font-size:15px;">
                                    <i class="fa-solid ${sc.icon}"></i>
                                </div>
                                <div>
                                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:${sc.text};">${sc.label}</div>
                                    <div style="font-size:13.5px;font-weight:800;font-family:'Outfit',sans-serif;color:var(--text-main);">${p.no_pesanan}</div>
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-size:18px;font-weight:800;color:var(--primary-dark);font-family:'Outfit',sans-serif;">${formatRupiah(p.total_harga)}</div>
                                <div style="font-size:11px;color:var(--text-muted);">${tgl}</div>
                            </div>
                        </div>

                        <!-- Card Body: Customer & Items -->
                        <div style="padding:14px 16px;display:flex;flex-direction:column;gap:10px;">
                            <!-- Customer Info -->
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#059669,#0284c7);color:white;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px;flex-shrink:0;">
                                    ${(p.nama_pemesan || 'P').charAt(0).toUpperCase()}
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:700;font-size:14px;color:var(--text-main);">${p.nama_pemesan}</div>
                                    <div style="font-size:12px;margin-top:1px;">${waHtml}</div>
                                    ${p.alamat ? `<div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;" title="${p.alamat}"><i class="fa-solid fa-location-dot" style="color:#94a3b8;"></i> ${p.alamat}</div>` : ''}
                                </div>
                            </div>

                            <!-- Items -->
                            <div style="background:#f8fafc;border-radius:10px;padding:10px 12px;">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:6px;"><i class="fa-solid fa-bag-shopping"></i> Item Pesanan</div>
                                ${itemsHtml}
                            </div>
                        </div>

                        <!-- Card Footer: Actions -->
                        <div style="padding:12px 16px;border-top:1px solid var(--light-border);background:#f8fafc;display:flex;gap:8px;align-items:center;">
                            ${actionBtns}
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Open Detail Modal
        async function openModalDetailPesanan(id) {
            try {
                const res = await fetch(`${API_BASE}/pesanan/${id}`, { headers: apiHeaders() });
                const json = await res.json();

                if (!json.status || !json.data) {
                    showToast('Gagal memuat detail pesanan.', 'error');
                    return;
                }

                const p = json.data;
                activeDetailPesanan = p;

                document.getElementById('modal-pesanan-no').textContent = p.no_pesanan;
                document.getElementById('modal-pesanan-status-wrap').innerHTML = getStatusBadgeHtml(p.status);
                document.getElementById('modal-pesanan-nama').textContent = p.nama_pemesan;
                
                let phoneHtml = '-';
                if (p.no_telepon) {
                    const cleanPhone = p.no_telepon.replace(/^0/, '62').replace(/[^0-9]/g, '');
                    phoneHtml = `<a href="https://api.whatsapp.com/send?phone=${cleanPhone}" target="_blank" style="color: #10b981; font-weight: 700; text-decoration: none;"><i class="fa-brands fa-whatsapp"></i> ${p.no_telepon}</a>`;
                }
                document.getElementById('modal-pesanan-telepon').innerHTML = phoneHtml;
                document.getElementById('modal-pesanan-waktu').textContent = p.tanggal ? new Date(p.tanggal).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) : '-';
                document.getElementById('modal-pesanan-alamat').textContent = p.alamat || (p.catatan ? `Catatan: ${p.catatan}` : '-');
                document.getElementById('modal-pesanan-total').textContent = formatRupiah(p.total_harga);
                document.getElementById('modal-pesanan-catatan-admin').value = p.catatan_admin || '';

                // Banner pembatalan & pengembalian stok
                const bannerBatal = document.getElementById('modal-pesanan-banner-batal');
                if (bannerBatal) {
                    bannerBatal.style.display = p.status === 'dibatalkan' ? 'block' : 'none';
                }

                // Render Items table
                const tbody = document.getElementById('modal-pesanan-items-tbody');
                if (p.details && p.details.length > 0) {
                    tbody.innerHTML = p.details.map(d => {
                        const b = d.barang || {};
                        return `
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--text-main); font-size: 13.5px;">${b.nama_barang || 'Barang'}</div>
                                    <small style="color: var(--text-muted); font-size: 11px;">SKU: ${b.kode_sku || '-'} • Satuan: ${b.satuan || 'pcs'}</small>
                                </td>
                                <td style="text-align: right; font-size: 13px;">${formatRupiah(d.harga_satuan)}</td>
                                <td style="text-align: center; font-weight: 700; font-size: 13.5px;">${d.jumlah} ${b.satuan || 'pcs'}</td>
                                <td style="text-align: right; font-weight: 800; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">${formatRupiah(d.subtotal)}</td>
                            </tr>
                        `;
                    }).join('');
                } else {
                    tbody.innerHTML = `<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Tidak ada rincian item.</td></tr>`;
                }

                // Render Status Switch Buttons in Modal Body
                const statusBtnWrap = document.getElementById('modal-pesanan-status-buttons');
                const statuses = [
                    { key: 'menunggu', label: 'Menunggu', icon: 'fa-clock', bg: '#fef3c7', border: '#fde68a', text: '#d97706' },
                    { key: 'diproses', label: 'Diproses', icon: 'fa-boxes-packing', bg: '#e0f2fe', border: '#bae6fd', text: '#0284c7' },
                    { key: 'selesai', label: 'Selesai', icon: 'fa-circle-check', bg: '#dcfce7', border: '#bbf7d0', text: '#16a34a' },
                    { key: 'dibatalkan', label: 'Dibatalkan', icon: 'fa-ban', bg: '#fee2e2', border: '#fecaca', text: '#dc2626' }
                ];

                if (statusBtnWrap) {
                    statusBtnWrap.innerHTML = statuses.map(s => {
                        const isCurrent = p.status === s.key;
                        if (isCurrent) {
                            return `
                                <button type="button" class="btn-sm-action" style="background: ${s.bg}; border: 2px solid ${s.text}; color: ${s.text}; font-weight: 800; cursor: default; justify-content: center; padding: 8px 10px;" disabled>
                                    <i class="fa-solid ${s.icon}"></i> ${s.label} &check;
                                </button>
                            `;
                        }
                        if (s.key === 'dibatalkan') {
                            return `
                                <button type="button" class="btn-sm-action" style="background: white; border: 1px solid ${s.border}; color: ${s.text}; font-weight: 600; justify-content: center; padding: 8px 10px;" onclick="confirmCancelPesanan(${p.id}, '${p.no_pesanan.replace(/'/g, "\\'")}', '${p.nama_pemesan.replace(/'/g, "\\'")}')">
                                    <i class="fa-solid ${s.icon}"></i> ${s.label}
                                </button>
                            `;
                        }
                        return `
                            <button type="button" class="btn-sm-action" style="background: white; border: 1px solid ${s.border}; color: ${s.text}; font-weight: 600; justify-content: center; padding: 8px 10px;" onclick="updateStatusPesanan(${p.id}, '${s.key}', document.getElementById('modal-pesanan-catatan-admin').value)">
                                <i class="fa-solid ${s.icon}"></i> ${s.label}
                            </button>
                        `;
                    }).join('');
                }

                // Render Footer Action Buttons
                const footer = document.getElementById('modal-pesanan-footer-actions');
                let footerBtns = `
                    <button type="button" class="btn-sm-action" onclick="closeModal('modal-detail-pesanan')">Tutup</button>
                    <button type="button" class="btn-sm-action" style="background: #fef2f2; color: #ef4444; border-color: #fecaca;" onclick="confirmDeletePesanan(${p.id}, '${p.no_pesanan.replace(/'/g, "\\'")}', '${p.nama_pemesan.replace(/'/g, "\\'")}')">
                        <i class="fa-solid fa-trash-can"></i> Hapus Pesanan
                    </button>
                    <a href="${API_BASE}/pesanan/${p.id}/cetak-struk" target="_blank" class="btn-primary" style="background: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-print"></i> Cetak Struk PDF
                    </a>
                `;

                if (p.status === 'menunggu') {
                    footerBtns += `
                        <button type="button" class="btn-primary" style="background: #0284c7;" onclick="updateStatusPesanan(${p.id}, 'diproses', document.getElementById('modal-pesanan-catatan-admin').value)">
                            <i class="fa-solid fa-boxes-packing"></i> Terima & Proses Pesanan
                        </button>
                    `;
                } else if (p.status === 'diproses') {
                    footerBtns += `
                        <button type="button" class="btn-primary" style="background: #059669;" onclick="updateStatusPesanan(${p.id}, 'selesai', document.getElementById('modal-pesanan-catatan-admin').value)">
                            <i class="fa-solid fa-circle-check"></i> Tandai Pesanan Selesai
                        </button>
                    `;
                } else if (p.status === 'dibatalkan') {
                    footerBtns += `
                        <button type="button" class="btn-primary" style="background: #0284c7;" onclick="updateStatusPesanan(${p.id}, 'menunggu', document.getElementById('modal-pesanan-catatan-admin').value)">
                            <i class="fa-solid fa-rotate-left"></i> Aktifkan Kembali Pesanan
                        </button>
                    `;
                }

                footer.innerHTML = footerBtns;
                openModal('modal-detail-pesanan');
            } catch (err) {
                console.error('Detail order error:', err);
                showToast('Gagal memuat detail pesanan.', 'error');
            }
        }

        // Update status pesanan (Konfirmasi, Selesai, Batalkan)
        async function updateStatusPesanan(id, newStatus, reason = null) {
            try {
                const payload = {
                    status: newStatus,
                    catatan_admin: reason
                };

                const res = await fetch(`${API_BASE}/pesanan/${id}/status`, {
                    method: 'PUT',
                    headers: apiHeaders(),
                    body: JSON.stringify(payload)
                });

                const json = await res.json();

                if (json.status) {
                    showToast(json.message || `Status pesanan berhasil diubah menjadi ${newStatus}.`, 'success');
                    closeModal('modal-detail-pesanan');
                    loadPesananTab();
                    
                    // Muat ulang katalog produk & POS untuk merefresh stok yang telah bertambah/berkurang
                    loadPosProducts();
                    if (currentRole === 'pemilik') {
                        loadMasterBarang();
                        loadDashboard();
                        loadLabaRugiReport();
                    }
                } else {
                    showToast(json.message || 'Gagal memperbarui status pesanan.', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan saat update status.', 'error');
            }
        }

        // Modal Konfirmasi Pembatalan Pesanan
        function confirmCancelPesanan(id, noPesanan, namaPemesan) {
            cancelTargetPesanan = { id, noPesanan, namaPemesan };
            document.getElementById('cancel-order-no-label').textContent = noPesanan;
            document.getElementById('cancel-order-customer-label').textContent = namaPemesan;
            document.getElementById('cancel-order-reason-input').value = '';
            openModal('modal-cancel-pesanan');
        }

        async function executeCancelOrder() {
            if (!cancelTargetPesanan) return;
            const btn = document.getElementById('btn-confirm-cancel-order');
            const reason = document.getElementById('cancel-order-reason-input').value.trim();

            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Membatalkan & Mengembalikan Stok...`;

            try {
                await updateStatusPesanan(cancelTargetPesanan.id, 'dibatalkan', reason || 'Dibatalkan oleh Admin');
                closeModal('modal-cancel-pesanan');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-ban"></i> Ya, Batalkan & Kembalikan Stok`;
                cancelTargetPesanan = null;
            }
        }

        // Modal Konfirmasi Hapus Pesanan
        function confirmDeletePesanan(id, noPesanan, namaPemesan) {
            deleteTargetPesanan = { id, noPesanan, namaPemesan };
            document.getElementById('delete-order-no-label').textContent = noPesanan;
            document.getElementById('delete-order-customer-label').textContent = namaPemesan;
            openModal('modal-delete-pesanan');
        }

        async function executeDeleteOrder() {
            if (!deleteTargetPesanan) return;
            const btn = document.getElementById('btn-confirm-delete-order');
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Menghapus...`;

            try {
                const res = await fetch(`${API_BASE}/pesanan/${deleteTargetPesanan.id}`, {
                    method: 'DELETE',
                    headers: apiHeaders()
                });
                const json = await res.json();
                if (json.status) {
                    showToast(json.message || 'Pesanan berhasil dihapus.', 'success');
                    closeModal('modal-delete-pesanan');
                    closeModal('modal-detail-pesanan');
                    loadPesananTab();
                    loadPosProducts();
                    if (currentRole === 'pemilik') {
                        loadMasterBarang();
                        loadDashboard();
                        loadLabaRugiReport();
                    }
                } else {
                    showToast(json.message || 'Gagal menghapus pesanan.', 'error');
                }
            } catch (err) {
                console.error('Delete order error:', err);
                showToast('Terjadi kesalahan jaringan saat menghapus pesanan.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-trash-can"></i> Ya, Hapus Pesanan`;
                deleteTargetPesanan = null;
            }
        }

        // ============================================
        // 9. CATATAN PESANAN MARKETPLACE (TINYMCE)
        // ============================================

        // Inisialisasi TinyMCE Editor
        function initTinyMceEditor() {
            if (typeof tinymce === 'undefined') {
                console.warn('TinyMCE library belum selesai dimuat.');
                return;
            }

            if (tinymce.get('catatan-editor-textarea')) {
                return; // Sudah terinisialisasi
            }

            tinymce.init({
                selector: '#catatan-editor-textarea',
                height: 320,
                menubar: false,
                branding: false,
                promotion: false,
                plugins: 'advlist autolink lists link charmap preview searchreplace visualblocks code insertdatetime table help wordcount',
                toolbar: 'undo redo | blocks | bold italic underline forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table link | removeformat code',
                content_style: "body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; line-height: 1.6; color: #1e293b; padding: 8px; } table { width: 100%; border-collapse: collapse; margin: 8px 0; } th, td { border: 1px solid #cbd5e1; padding: 6px 8px; } th { background-color: #f8fafc; font-weight: 700; }",
                setup: function (editor) {
                    editor.on('init', function () {
                        isTinyMceInitialized = true;
                    });
                }
            });
        }

        // Muat Data Tab Catatan Marketplace
        async function loadCatatanTab() {
            initTinyMceEditor();

            const grid = document.getElementById('catatan-cards-grid');
            const emptyState = document.getElementById('catatan-empty-state');
            
            try {
                const res = await fetch(`${API_BASE}/catatan-pesanan`, { headers: apiHeaders() });
                const json = await res.json();

                if (json.status && json.data) {
                    allCatatan = json.data;

                    // Update Metrics
                    const stats = json.stats || {};
                    document.getElementById('catatan-metric-total').textContent = stats.total || 0;
                    document.getElementById('catatan-metric-belum-datang').textContent = stats.belum_datang || 0;
                    document.getElementById('catatan-metric-dalam-perjalanan').textContent = stats.dalam_perjalanan || 0;
                    document.getElementById('catatan-metric-selesai').textContent = stats.selesai || 0;

                    // Update Navbar Badge (Belum Datang + Dalam Perjalanan)
                    const pendingCount = (stats.belum_datang || 0) + (stats.dalam_perjalanan || 0);
                    const badge = document.getElementById('badge-catatan-belum-datang');
                    if (badge) {
                        if (pendingCount > 0) {
                            badge.textContent = pendingCount;
                            badge.style.display = 'inline-block';
                        } else {
                            badge.style.display = 'none';
                        }
                    }

                    filterCatatanList();
                } else {
                    showToast(json.message || 'Gagal memuat catatan pesanan.', 'error');
                }
            } catch (err) {
                console.error('Error load catatan:', err);
                showToast('Terjadi kesalahan jaringan saat memuat catatan pesanan.', 'error');
            }
        }

        // Filter realtime catatan list
        function filterCatatanList() {
            const search = (document.getElementById('search-catatan-input')?.value || '').toLowerCase().trim();
            const mpFilter = document.getElementById('filter-catatan-marketplace-select')?.value || 'semua';
            const statusFilter = document.getElementById('filter-catatan-status-select')?.value || 'semua';

            const filtered = allCatatan.filter(item => {
                const matchMp = (mpFilter === 'semua' || item.marketplace === mpFilter);
                const matchStatus = (statusFilter === 'semua' || item.status === statusFilter);
                
                const matchSearch = !search || 
                    (item.judul && item.judul.toLowerCase().includes(search)) ||
                    (item.nomor_resi && item.nomor_resi.toLowerCase().includes(search)) ||
                    (item.nama_toko && item.nama_toko.toLowerCase().includes(search)) ||
                    (item.catatan_teks && item.catatan_teks.toLowerCase().includes(search));

                return matchMp && matchStatus && matchSearch;
            });

            renderCatatanCards(filtered);
        }

        function filterCatatanMarketplace(val) {
            currentCatatanFilterMarketplace = val;
            filterCatatanList();
        }

        function filterCatatanStatus(val) {
            currentCatatanFilterStatus = val;
            filterCatatanList();
        }

        // Helper Badge Marketplace
        function getMarketplaceBadgeHtml(mp) {
            const lower = (mp || 'shopee').toLowerCase();
            if (lower.includes('shopee')) {
                return `<span class="mp-badge mp-shopee"><i class="fa-solid fa-bag-shopping"></i> Shopee</span>`;
            } else if (lower.includes('tokopedia')) {
                return `<span class="mp-badge mp-tokopedia"><i class="fa-solid fa-store"></i> Tokopedia</span>`;
            } else if (lower.includes('tiktok')) {
                return `<span class="mp-badge mp-tiktok"><i class="fa-brands fa-tiktok"></i> TikTok Shop</span>`;
            } else if (lower.includes('lazada')) {
                return `<span class="mp-badge mp-lazada"><i class="fa-solid fa-gem"></i> Lazada</span>`;
            } else if (lower.includes('blibli')) {
                return `<span class="mp-badge mp-blibli"><i class="fa-solid fa-cube"></i> Blibli</span>`;
            } else {
                return `<span class="mp-badge mp-lainnya"><i class="fa-solid fa-boxes-stacked"></i> ${mp || 'Lainnya'}</span>`;
            }
        }

        // Helper Badge Status Catatan
        function getCatatanStatusBadgeHtml(status) {
            switch (status) {
                case 'belum_datang':
                    return `<span class="status-badge" style="background:#fef3c7; color:#b45309; border:1px solid #fde68a;"><i class="fa-solid fa-clock"></i> Belum Datang</span>`;
                case 'dalam_perjalanan':
                    return `<span class="status-badge" style="background:#e0f2fe; color:#0284c7; border:1px solid #bae6fd;"><i class="fa-solid fa-truck-fast"></i> Dalam Perjalanan</span>`;
                case 'sebagian_datang':
                    return `<span class="status-badge" style="background:#f3e8ff; color:#7e22ce; border:1px solid #e9d5ff;"><i class="fa-solid fa-box-open"></i> Sebagian Datang</span>`;
                case 'selesai':
                    return `<span class="status-badge" style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0;"><i class="fa-solid fa-circle-check"></i> Selesai / Diterima</span>`;
                case 'dibatalkan':
                    return `<span class="status-badge" style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca;"><i class="fa-solid fa-ban"></i> Dibatalkan</span>`;
                default:
                    return `<span class="status-badge">${status}</span>`;
            }
        }

        // Render Card Catatan
        function renderCatatanCards(items) {
            const grid = document.getElementById('catatan-cards-grid');
            const emptyState = document.getElementById('catatan-empty-state');

            if (!items || items.length === 0) {
                grid.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }

            emptyState.style.display = 'none';

            grid.innerHTML = items.map(c => {
                const mpClass = 'border-' + (c.marketplace || 'lainnya').toLowerCase().replace(/\s+/g, '');
                
                // Resi HTML
                let resiHtml = '<span style="color:#94a3b8;">Tidak ada resi</span>';
                if (c.nomor_resi) {
                    resiHtml = `
                        <div style="display:inline-flex; align-items:center; gap:6px; background:#f1f5f9; padding:2px 8px; border-radius:6px; font-family:monospace; font-size:12px; font-weight:700; color:#0f172a;">
                            <span>${c.nomor_resi}</span>
                            <button type="button" onclick="copyTrackingNumber('${c.nomor_resi.replace(/'/g, "\\'")}')" style="background:none; border:none; color:#0284c7; cursor:pointer; padding:0;" title="Salin nomor resi">
                                <i class="fa-solid fa-copy"></i>
                            </button>
                        </div>
                    `;
                }

                // Estimasi info
                let estimasiHtml = '';
                if (c.estimasi_datang) {
                    const tgl = new Date(c.estimasi_datang).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
                    estimasiHtml = `<div style="font-size:11.5px; color:#64748b; margin-top:3px;"><i class="fa-solid fa-calendar-day" style="color:#f59e0b;"></i> Estimasi Tiba: <strong>${tgl}</strong></div>`;
                }

                // Tanggal Pesan
                let tglPesanHtml = '';
                if (c.tanggal_pesan) {
                    const tglP = new Date(c.tanggal_pesan).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
                    tglPesanHtml = `<span style="font-size:11.5px; color:#64748b;"><i class="fa-regular fa-calendar-check"></i> Dipesan: ${tglP}</span>`;
                }

                // Total nilai
                const totalNilaiHtml = c.total_nilai > 0 ? `<div style="font-size:14px; font-weight:800; color:var(--primary-dark);">${formatRupiah(c.total_nilai)}</div>` : '';

                // Content preview (dari TinyMCE HTML)
                const rawContent = c.catatan_teks || '<p style="color:#94a3b8; font-style:italic;">Tidak ada catatan teks rincian.</p>';

                // Quick Action buttons
                return `
                    <div class="catatan-card ${mpClass}">
                        <div>
                            <!-- Header Card: Marketplace & Status -->
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                                ${getMarketplaceBadgeHtml(c.marketplace)}
                                ${getCatatanStatusBadgeHtml(c.status)}
                            </div>

                            <!-- Judul -->
                            <h4 style="font-size:15px; font-weight:800; color:var(--text-main); margin-bottom:6px; line-height:1.35;">
                                ${c.judul}
                            </h4>

                            <!-- Toko & Resi -->
                            <div style="font-size:12.5px; color:var(--text-muted); margin-bottom:6px;">
                                <i class="fa-solid fa-shop" style="color:#64748b; margin-right:4px;"></i> <strong>${c.nama_toko || 'Toko Marketplace'}</strong>
                            </div>
                            <div style="margin-bottom:8px;">
                                ${resiHtml}
                            </div>

                            <!-- Tanggal & Total -->
                            <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px dashed #e2e8f0; border-bottom:1px dashed #e2e8f0; padding:8px 0; margin-bottom:8px;">
                                <div>
                                    ${tglPesanHtml}
                                    ${estimasiHtml}
                                </div>
                                <div style="text-align:right;">
                                    <small style="font-size:10px; color:#64748b; display:block;">NILAI BELANJA</small>
                                    ${totalNilaiHtml || '<span style="font-size:12px; color:#94a3b8;">-</span>'}
                                </div>
                            </div>

                            <!-- Rich Text Preview Box (TinyMCE Content) -->
                            <div class="catatan-preview-box">
                                ${rawContent}
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px; pt:6px; border-top:1px solid #f1f5f9; gap:8px;">
                            <!-- Dropdown Quick Status -->
                            <select onchange="quickUpdateCatatanStatus(${c.id}, this.value)" style="padding:5px 8px; border-radius:6px; border:1px solid var(--light-border); font-size:11.5px; font-weight:600; background:#f8fafc; color:#334155; cursor:pointer;">
                                <option value="belum_datang" ${c.status === 'belum_datang' ? 'selected' : ''}>⏳ Belum Datang</option>
                                <option value="dalam_perjalanan" ${c.status === 'dalam_perjalanan' ? 'selected' : ''}>🚚 Dalam Perjalanan</option>
                                <option value="sebagian_datang" ${c.status === 'sebagian_datang' ? 'selected' : ''}>📦 Sebagian Datang</option>
                                <option value="selesai" ${c.status === 'selesai' ? 'selected' : ''}>✅ Selesai</option>
                                <option value="dibatalkan" ${c.status === 'dibatalkan' ? 'selected' : ''}>❌ Dibatalkan</option>
                            </select>

                            <div style="display:flex; gap:6px;">
                                <button type="button" class="btn-sm-action" style="padding:6px 10px; background:#f8fafc; border-color:#cbd5e1; color:#0284c7;" onclick="openModalCatatan(${c.id})" title="Edit Catatan dengan TinyMCE">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <button type="button" class="btn-sm-action" style="padding:6px 8px; background:#fef2f2; border-color:#fecaca; color:#ef4444;" onclick="deleteCatatan(${c.id}, '${c.judul.replace(/'/g, "\\'")}')" title="Hapus Catatan">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Buka Modal Catatan (Tambah Baru / Edit)
        function openModalCatatan(id = null) {
            initTinyMceEditor();

            const form = document.getElementById('form-catatan-pesanan');
            const titleEl = document.getElementById('modal-catatan-title');
            const idInput = document.getElementById('modal-catatan-id');

            if (id === null) {
                // Mode Tambah
                titleEl.innerHTML = `<i class="fa-solid fa-file-pen" style="color: #ea580c;"></i> <span>Tulis Catatan Pesanan Baru</span>`;
                idInput.value = '';
                document.getElementById('modal-catatan-judul').value = '';
                document.getElementById('modal-catatan-marketplace').value = 'Shopee';
                document.getElementById('modal-catatan-status').value = 'belum_datang';
                document.getElementById('modal-catatan-toko').value = '';
                document.getElementById('modal-catatan-resi').value = '';
                document.getElementById('modal-catatan-tgl-pesan').value = new Date().toISOString().split('T')[0];
                document.getElementById('modal-catatan-tgl-estimasi').value = '';
                document.getElementById('modal-catatan-total').value = '';

                // Default content TinyMCE
                const defaultTpl = `<h3><span style="color: #ea580c;"><strong>📦 Pesanan Online Marketplace</strong></span></h3>
<p>Daftar produk yang telah dipesan dan menunggu pengiriman kurir:</p>
<table style="border-collapse: collapse; width: 100%;" border="1">
<thead>
<tr style="background-color: #f1f5f9;">
<th style="padding: 8px; text-align: left;">Nama Produk / Varian</th>
<th style="padding: 8px; text-align: center;">Jumlah (Qty)</th>
<th style="padding: 8px; text-align: right;">Harga Satuan / Subtotal</th>
</tr>
</thead>
<tbody>
<tr>
<td style="padding: 8px;">Contoh: Minyak Goreng 2L</td>
<td style="padding: 8px; text-align: center;">5 Dus</td>
<td style="padding: 8px; text-align: right;">Rp 500.000</td>
</tr>
</tbody>
</table>
<p><strong>Catatan Tambahan:</strong></p>
<ul>
<li>Cek kondisi paket saat kurir tiba.</li>
</ul>`;

                if (tinymce.get('catatan-editor-textarea')) {
                    tinymce.get('catatan-editor-textarea').setContent(defaultTpl);
                } else {
                    document.getElementById('catatan-editor-textarea').value = defaultTpl;
                }
            } else {
                // Mode Edit
                const item = allCatatan.find(c => c.id === id);
                if (!item) {
                    showToast('Catatan tidak ditemukan.', 'error');
                    return;
                }

                titleEl.innerHTML = `<i class="fa-solid fa-pen-to-square" style="color: #0284c7;"></i> <span>Edit Catatan: ${item.judul}</span>`;
                idInput.value = item.id;
                document.getElementById('modal-catatan-judul').value = item.judul || '';
                document.getElementById('modal-catatan-marketplace').value = item.marketplace || 'Shopee';
                document.getElementById('modal-catatan-status').value = item.status || 'belum_datang';
                document.getElementById('modal-catatan-toko').value = item.nama_toko || '';
                document.getElementById('modal-catatan-resi').value = item.nomor_resi || '';
                document.getElementById('modal-catatan-tgl-pesan').value = item.tanggal_pesan ? item.tanggal_pesan.split('T')[0] : '';
                document.getElementById('modal-catatan-tgl-estimasi').value = item.estimasi_datang ? item.estimasi_datang.split('T')[0] : '';
                document.getElementById('modal-catatan-total').value = item.total_nilai || '';

                if (tinymce.get('catatan-editor-textarea')) {
                    tinymce.get('catatan-editor-textarea').setContent(item.catatan_teks || '');
                } else {
                    document.getElementById('catatan-editor-textarea').value = item.catatan_teks || '';
                }
            }

            openModal('modal-catatan-pesanan');
        }

        // Simpan Catatan (Create / Update via API)
        async function saveCatatanModal(e) {
            e.preventDefault();

            const id = document.getElementById('modal-catatan-id').value;
            const btn = document.getElementById('btn-save-catatan-modal');

            // Ambil content HTML dari TinyMCE
            let contentHtml = '';
            if (tinymce.get('catatan-editor-textarea')) {
                contentHtml = tinymce.get('catatan-editor-textarea').getContent();
            } else {
                contentHtml = document.getElementById('catatan-editor-textarea').value;
            }

            const payload = {
                judul: document.getElementById('modal-catatan-judul').value.trim(),
                marketplace: document.getElementById('modal-catatan-marketplace').value,
                status: document.getElementById('modal-catatan-status').value,
                nama_toko: document.getElementById('modal-catatan-toko').value.trim() || null,
                nomor_resi: document.getElementById('modal-catatan-resi').value.trim() || null,
                tanggal_pesan: document.getElementById('modal-catatan-tgl-pesan').value || null,
                estimasi_datang: document.getElementById('modal-catatan-tgl-estimasi').value || null,
                total_nilai: document.getElementById('modal-catatan-total').value ? Number(document.getElementById('modal-catatan-total').value) : 0,
                catatan_teks: contentHtml
            };

            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...`;

            try {
                const url = id ? `${API_BASE}/catatan-pesanan/${id}` : `${API_BASE}/catatan-pesanan`;
                const method = id ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method: method,
                    headers: apiHeaders(),
                    body: JSON.stringify(payload)
                });

                const json = await res.json();

                if (json.status) {
                    showToast(json.message || 'Catatan berhasil disimpan.', 'success');
                    closeModal('modal-catatan-pesanan');
                    loadCatatanTab();
                } else {
                    showToast(json.message || 'Gagal menyimpan catatan.', 'error');
                }
            } catch (err) {
                console.error('Save catatan error:', err);
                showToast('Terjadi kesalahan jaringan saat menyimpan catatan.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-floppy-disk"></i> Simpan Catatan Pesanan`;
            }
        }

        // Quick update status dari card
        async function quickUpdateCatatanStatus(id, newStatus) {
            try {
                const res = await fetch(`${API_BASE}/catatan-pesanan/${id}`, {
                    method: 'PUT',
                    headers: apiHeaders(),
                    body: JSON.stringify({ status: newStatus })
                });

                const json = await res.json();
                if (json.status) {
                    showToast(`Status catatan diubah menjadi "${newStatus}".`, 'success');
                    loadCatatanTab();
                } else {
                    showToast(json.message || 'Gagal mengubah status.', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan.', 'error');
            }
        }

        // Hapus Catatan
        function deleteCatatan(id, judul) {
            deleteTargetCatatan = { id, judul };
            document.getElementById('delete-catatan-judul-label').textContent = judul;
            openModal('modal-delete-catatan');
        }

        async function executeDeleteCatatan() {
            if (!deleteTargetCatatan) return;

            const btn = document.getElementById('btn-confirm-delete-catatan');
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Menghapus...`;

            try {
                const res = await fetch(`${API_BASE}/catatan-pesanan/${deleteTargetCatatan.id}`, {
                    method: 'DELETE',
                    headers: apiHeaders()
                });
                const json = await res.json();

                if (json.status) {
                    showToast(json.message || 'Catatan pesanan berhasil dihapus.', 'success');
                    closeModal('modal-delete-catatan');
                    loadCatatanTab();
                } else {
                    showToast(json.message || 'Gagal menghapus catatan.', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan saat menghapus catatan.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-trash-can"></i> Ya, Hapus Catatan`;
                deleteTargetCatatan = null;
            }
        }

        // Sisipkan template format ke TinyMCE
        function insertCatatanTemplate(type) {
            if (!tinymce.get('catatan-editor-textarea')) return;

            let html = '';
            if (type === 'shopee') {
                html = `<h3><span style="color: #ee4d2d;"><strong>🟠 Pesanan Shopee Mall / Star Seller</strong></span></h3>
<p><strong>Nama Toko:</strong> Official Store Sembako<br><strong>Ekspedisi:</strong> SPX Express Standard<br><strong>Estimasi Tiba:</strong> 2-3 Hari Kerja</p>
<table style="border-collapse: collapse; width: 100%;" border="1">
<thead>
<tr style="background-color: #fff1ee;">
<th style="padding: 8px; text-align: left;">Nama Produk</th>
<th style="padding: 8px; text-align: center;">Jumlah</th>
<th style="padding: 8px; text-align: right;">Harga Total</th>
<th style="padding: 8px; text-align: center;">Status Datang</th>
</tr>
</thead>
<tbody>
<tr>
<td style="padding: 8px;">Minyak Goreng 2L Pouch</td>
<td style="padding: 8px; text-align: center;">10 Pcs</td>
<td style="padding: 8px; text-align: right;">Rp 350.000</td>
<td style="padding: 8px; text-align: center;">⏳ Menunggu Kurir</td>
</tr>
</tbody>
</table>`;
            } else if (type === 'tokopedia') {
                html = `<h3><span style="color: #03ac0e;"><strong>🟢 Pesanan Tokopedia Official</strong></span></h3>
<p><strong>Kurir Pengiriman:</strong> J&amp;T Cargo / SiCepat GOKIL<br><strong>Metode Pembayaran:</strong> Saldo Toko / Transfer Bank</p>
<table style="border-collapse: collapse; width: 100%;" border="1">
<thead>
<tr style="background-color: #f0fdf4;">
<th style="padding: 8px; text-align: left;">Item Belanja</th>
<th style="padding: 8px; text-align: center;">Kuantitas</th>
<th style="padding: 8px; text-align: right;">Estimasi Nilai</th>
</tr>
</thead>
<tbody>
<tr>
<td style="padding: 8px;">Deterjen Bubuk &amp; Sabun Cair (Dus)</td>
<td style="padding: 8px; text-align: center;">2 Karton</td>
<td style="padding: 8px; text-align: right;">Rp 280.000</td>
</tr>
</tbody>
</table>`;
            } else if (type === 'tabel') {
                html = `<table style="border-collapse: collapse; width: 100%;" border="1">
<thead>
<tr style="background-color: #f8fafc;">
<th style="padding: 8px; text-align: center; width: 40px;">No</th>
<th style="padding: 8px; text-align: left;">Nama Barang &amp; Spesifikasi</th>
<th style="padding: 8px; text-align: center;">Jumlah</th>
<th style="padding: 8px; text-align: right;">Harga Satuan</th>
<th style="padding: 8px; text-align: right;">Subtotal</th>
<th style="padding: 8px; text-align: center;">Cek Fisik</th>
</tr>
</thead>
<tbody>
<tr>
<td style="padding: 8px; text-align: center;">1</td>
<td style="padding: 8px;">Beras Premium 5kg</td>
<td style="padding: 8px; text-align: center;">5 Karung</td>
<td style="padding: 8px; text-align: right;">Rp 70.000</td>
<td style="padding: 8px; text-align: right;">Rp 350.000</td>
<td style="padding: 8px; text-align: center;">[ &nbsp; ] Utuh</td>
</tr>
</tbody>
</table>`;
            } else if (type === 'checklist') {
                html = `<h4><strong>📋 Checklist Penerimaan Barang Saat Tiba:</strong></h4>
<ul>
<li>[ &nbsp; ] Cek nomor resi pada kardus sesuai dengan aplikasi.</li>
<li>[ &nbsp; ] Periksa segel kardus / lakban tidak robek atau basah.</li>
<li>[ &nbsp; ] Foto / Video unboxing saat membuka paket.</li>
<li>[ &nbsp; ] Hitung kecocokan jumlah item fisik dengan rincian pesanan.</li>
<li>[ &nbsp; ] Input penambahan stok ke master produk NURMART.</li>
</ul>`;
            }

            tinymce.get('catatan-editor-textarea').insertContent(html);
        }

        // Salin nomor resi
        function copyTrackingNumber(resi) {
            if (!resi) return;
            navigator.clipboard.writeText(resi).then(() => {
                showToast(`Nomor resi ${resi} berhasil disalin ke clipboard!`, 'success');
            }).catch(() => {
                showToast(`Gagal menyalin resi.`, 'error');
            });
        }

        // Initialize Dates on load
        function initDates() {
            const today = new Date().toISOString().split('T')[0];
            const firstDay = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
            document.getElementById('laporan-start-date').value = firstDay;
            document.getElementById('laporan-end-date').value = today;
        }

        // Initial Boot
        window.addEventListener('DOMContentLoaded', () => {
            initDates();
            checkAuthSession();
        });
    </script>
</body>
</html>

