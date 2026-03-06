<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aplikasi CRUD Manajemen Barang dengan CodeIgniter 4">
    <title><?= esc($title ?? 'CRUD Barang') ?> | Inventory Manager</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --primary-bg: rgba(99, 102, 241, 0.08);
            --secondary: #0ea5e9;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --bg-sidebar: #1e293b;
            --bg-sidebar-hover: #334155;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --border-hover: #cbd5e1;
            --gradient-1: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            --gradient-2: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
            --gradient-3: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            --gradient-4: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            --gradient-5: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.06), 0 2px 4px -2px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -4px rgba(0,0,0,0.06);
            --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.08), 0 8px 10px -6px rgba(0,0,0,0.06);
            --radius: 16px;
            --radius-sm: 10px;
            --radius-xs: 8px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ═══════════════════════════════════════════ */
        /*  SIDEBAR                                    */
        /* ═══════════════════════════════════════════ */
        .sidebar {
            position: fixed;
            left: 0; top: 0;
            width: 260px;
            height: 100vh;
            background: var(--bg-sidebar);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1);
        }

        .sidebar-brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: var(--gradient-1);
            border-radius: 12px;
            display: grid; place-items: center;
            font-size: 1.15rem; color: #fff;
            flex-shrink: 0;
        }

        .sidebar-brand h5 {
            font-weight: 800;
            font-size: 1.1rem;
            color: #fff;
            margin: 0;
        }

        .sidebar-brand small { font-size: 0.65rem; color: var(--text-muted); display: block; margin-top: 1px; }

        .sidebar-nav { padding: 0.5rem 0.75rem; flex: 1; }
        .nav-label {
            font-size: 0.6rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.5px;
            color: var(--text-muted); padding: 0 0.75rem; margin: 1.25rem 0 0.5rem;
        }
        .sidebar-nav .nav-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.65rem 0.75rem; border-radius: var(--radius-sm);
            color: #cbd5e1; text-decoration: none;
            font-size: 0.85rem; font-weight: 500;
            transition: all 0.2s ease; margin-bottom: 2px;
        }
        .sidebar-nav .nav-link:hover { background: var(--bg-sidebar-hover); color: #fff; }
        .sidebar-nav .nav-link.active {
            background: var(--gradient-1); color: #fff;
            box-shadow: 0 4px 12px rgba(99,102,241,0.35);
        }
        .sidebar-nav .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.08);
            font-size: 0.7rem; color: var(--text-muted); text-align: center;
        }

        /* ═══════════════════════════════════════════ */
        /*  MAIN CONTENT                               */
        /* ═══════════════════════════════════════════ */
        .main-content { margin-left: 260px; min-height: 100vh; }

        .top-header {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0.85rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .top-header h1 { font-weight: 700; font-size: 1.2rem; margin: 0; }

        .breadcrumb { margin: 0; font-size: 0.8rem; }
        .breadcrumb-item a { color: var(--text-secondary); text-decoration: none; }
        .breadcrumb-item.active { color: var(--primary); }

        .content-wrapper { padding: 1.75rem 2rem; max-width: 1400px; }

        /* ═══════════════════════════════════════════ */
        /*  STAT CARDS                                 */
        /* ═══════════════════════════════════════════ */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
        .stat-card::after {
            content: '';
            position: absolute; right: -15px; bottom: -15px;
            width: 80px; height: 80px;
            border-radius: 50%;
            opacity: 0.08;
        }
        .stat-card.purple::after { background: var(--primary); }
        .stat-card.blue::after   { background: var(--secondary); }
        .stat-card.green::after  { background: var(--success); }
        .stat-card.yellow::after { background: var(--accent); }

        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: grid; place-items: center; font-size: 1.1rem; color: #fff;
        }
        .stat-card.purple .stat-icon { background: var(--gradient-1); }
        .stat-card.blue .stat-icon   { background: var(--gradient-2); }
        .stat-card.green .stat-icon  { background: var(--gradient-3); }
        .stat-card.yellow .stat-icon { background: var(--gradient-4); }

        .stat-value { font-size: 1.6rem; font-weight: 800; margin: 0; line-height: 1.2; }
        .stat-label { font-size: 0.75rem; color: var(--text-secondary); font-weight: 500; margin: 0; }

        /* ═══════════════════════════════════════════ */
        /*  PRODUCT CARD                               */
        /* ═══════════════════════════════════════════ */
        .product-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(.4,0,.2,1);
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-light);
        }

        .product-img-wrapper {
            position: relative;
            width: 100%;
            padding-top: 65%;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            overflow: hidden;
        }
        .product-img-wrapper img {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .product-card:hover .product-img-wrapper img { transform: scale(1.05); }

        .product-img-wrapper .placeholder-icon {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2.5rem;
            color: var(--text-muted);
            opacity: 0.4;
        }

        .product-img-wrapper .badge-kategori-float {
            position: absolute;
            top: 0.75rem; left: 0.75rem;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(8px);
            color: var(--text-primary);
            padding: 0.3rem 0.65rem;
            border-radius: 50px;
            font-size: 0.68rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .product-img-wrapper .badge-stok-float {
            position: absolute;
            top: 0.75rem; right: 0.75rem;
            padding: 0.3rem 0.55rem;
            border-radius: 50px;
            font-size: 0.65rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .badge-stok-float.high { background: #dcfce7; color: #15803d; }
        .badge-stok-float.medium { background: #fef3c7; color: #92400e; }
        .badge-stok-float.low { background: #fee2e2; color: #b91c1c; }

        .product-body {
            padding: 1rem 1.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .product-body .kode {
            font-size: 0.7rem; font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .product-body .title {
            font-size: 0.95rem; font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .product-body .price {
            font-size: 1.1rem; font-weight: 800;
            color: var(--text-primary);
            margin-top: auto;
        }
        .product-body .price small {
            font-size: 0.7rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .product-footer {
            padding: 0.75rem 1.25rem;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .product-footer .stock-info {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }
        .product-footer .stock-info strong {
            color: var(--text-primary);
        }

        .product-actions {
            display: flex;
            gap: 4px;
        }

        /* ═══════════════════════════════════════════ */
        /*  BUTTONS                                    */
        /* ═══════════════════════════════════════════ */
        .btn-primary-custom {
            background: var(--gradient-1); border: none; color: #fff;
            font-weight: 600; padding: 0.6rem 1.25rem; border-radius: var(--radius-sm);
            font-size: 0.85rem; transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(99,102,241,0.25);
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99,102,241,0.4); color: #fff;
        }

        .btn-icon {
            width: 32px; height: 32px; border-radius: var(--radius-xs);
            display: inline-grid; place-items: center;
            border: 1px solid var(--border); background: var(--bg-card);
            color: var(--text-secondary);
            transition: all 0.2s ease; text-decoration: none; font-size: 0.8rem;
            cursor: pointer;
        }
        .btn-icon:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-bg); }
        .btn-icon.danger:hover { border-color: var(--danger); color: var(--danger); background: rgba(239,68,68,0.06); }
        .btn-icon.warning:hover { border-color: var(--accent); color: var(--accent); background: rgba(245,158,11,0.06); }

        /* ═══════════════════════════════════════════ */
        /*  FORMS                                      */
        /* ═══════════════════════════════════════════ */
        .form-control-custom, .form-select-custom {
            background: var(--bg-card);
            border: 1.5px solid var(--border);
            color: var(--text-primary);
            border-radius: var(--radius-sm);
            padding: 0.6rem 1rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }
        .form-control-custom:focus, .form-select-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }
        .form-control-custom::placeholder { color: var(--text-muted); }

        .form-label-custom {
            font-size: 0.78rem; font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.35rem;
        }

        .card-custom {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        /* Search */
        .search-wrapper { position: relative; }
        .search-wrapper i {
            position: absolute; left: 1rem; top: 50%;
            transform: translateY(-50%); color: var(--text-muted);
        }
        .search-wrapper input { padding-left: 2.75rem; }

        /* ═══════════════════════════════════════════ */
        /*  UPLOAD                                     */
        /* ═══════════════════════════════════════════ */
        .upload-area {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            background: var(--bg-body);
        }
        .upload-area:hover, .upload-area.dragover {
            border-color: var(--primary);
            background: var(--primary-bg);
        }
        .upload-area .upload-icon {
            width: 56px; height: 56px;
            background: var(--primary-bg);
            border-radius: 50%;
            display: grid; place-items: center;
            margin: 0 auto 0.75rem;
            font-size: 1.4rem; color: var(--primary);
        }
        .upload-area p { font-size: 0.85rem; color: var(--text-secondary); margin: 0; }
        .upload-area small { font-size: 0.7rem; color: var(--text-muted); }

        .upload-preview {
            position: relative;
            border-radius: var(--radius);
            overflow: hidden;
            max-width: 300px;
            margin: 0 auto;
        }
        .upload-preview img {
            width: 100%;
            border-radius: var(--radius);
            object-fit: cover;
        }
        .upload-preview .remove-btn {
            position: absolute; top: 8px; right: 8px;
            width: 28px; height: 28px;
            background: rgba(239,68,68,0.9);
            border: none; border-radius: 50%;
            color: #fff; font-size: 0.8rem;
            display: grid; place-items: center;
            cursor: pointer; transition: all 0.2s ease;
        }
        .upload-preview .remove-btn:hover { background: var(--danger); transform: scale(1.1); }

        /* ═══════════════════════════════════════════ */
        /*  ALERTS                                     */
        /* ═══════════════════════════════════════════ */
        .alert-custom {
            border-radius: var(--radius-sm); border: none;
            padding: 0.85rem 1.25rem; font-size: 0.85rem;
            display: flex; align-items: center; gap: 0.65rem;
            animation: slideDown 0.4s ease;
        }
        .alert-custom.success {
            background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;
        }
        .alert-custom.error {
            background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ═══════════════════════════════════════════ */
        /*  BADGES                                     */
        /* ═══════════════════════════════════════════ */
        .badge-kategori {
            background: var(--primary-bg);
            color: var(--primary);
            border: 1px solid rgba(99,102,241,0.15);
            padding: 0.3rem 0.6rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* ═══════════════════════════════════════════ */
        /*  PAGINATION                                 */
        /* ═══════════════════════════════════════════ */
        .pagination .page-link {
            background: var(--bg-card); border: 1px solid var(--border);
            color: var(--text-secondary); border-radius: var(--radius-xs);
            margin: 0 2px; padding: 0.45rem 0.7rem; font-size: 0.82rem;
            transition: all 0.2s ease;
        }
        .pagination .page-link:hover {
            background: var(--primary-bg); border-color: var(--primary); color: var(--primary);
        }
        .pagination .page-item.active .page-link {
            background: var(--gradient-1); border-color: var(--primary); color: #fff;
        }

        /* ═══════════════════════════════════════════ */
        /*  EMPTY STATE                                */
        /* ═══════════════════════════════════════════ */
        .empty-state { text-align: center; padding: 4rem 1rem; }
        .empty-state .empty-icon {
            width: 80px; height: 80px; background: var(--bg-body);
            border-radius: 50%; display: grid; place-items: center;
            margin: 0 auto 1.25rem;
            font-size: 2rem; color: var(--text-muted);
        }
        .empty-state h5 { color: var(--text-primary); font-weight: 700; margin-bottom: 0.3rem; }
        .empty-state p { color: var(--text-secondary); font-size: 0.85rem; }

        /* ═══════════════════════════════════════════ */
        /*  MODAL                                      */
        /* ═══════════════════════════════════════════ */
        .modal-content { border-radius: var(--radius); border: 1px solid var(--border); }
        .modal-header { border-color: var(--border); }
        .modal-footer { border-color: var(--border); }

        /* ═══════════════════════════════════════════ */
        /*  RESPONSIVE                                 */
        /* ═══════════════════════════════════════════ */
        .sidebar-toggle {
            display: none; background: var(--bg-card); border: 1px solid var(--border);
            color: var(--text-primary); padding: 0.5rem 0.65rem; border-radius: var(--radius-xs);
            cursor: pointer; font-size: 1rem;
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); box-shadow: 4px 0 20px rgba(0,0,0,0.15); }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: flex; align-items: center; }
            .content-wrapper { padding: 1.25rem; }
        }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.3);
            z-index: 999;
        }
        .sidebar-overlay.active { display: block; }

        /* ═══════════════════════════════════════════ */
        /*  ANIMATIONS                                 */
        /* ═══════════════════════════════════════════ */
        .fade-in { animation: fadeIn 0.5s ease; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in-up { animation: fadeInUp 0.5s ease both; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-hover); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* Detail info rows */
        .detail-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 0.85rem 0;
            border-bottom: 1px solid var(--border);
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-row .label {
            font-size: 0.8rem; color: var(--text-secondary); font-weight: 500;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .detail-row .value { font-weight: 600; color: var(--text-primary); font-size: 0.9rem; }

        /* View toggle */
        .view-toggle .btn {
            padding: 0.45rem 0.65rem;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-secondary);
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .view-toggle .btn.active {
            background: var(--primary-bg);
            border-color: var(--primary);
            color: var(--primary);
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-box-seam-fill"></i></div>
            <div>
                <h5>StockHub</h5>
                <small>Inventory Manager</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            <a href="<?= base_url('/barang') ?>" class="nav-link <?= (uri_string() == '' || uri_string() == 'barang') ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="<?= base_url('/barang/create') ?>" class="nav-link <?= (uri_string() == 'barang/create') ? 'active' : '' ?>">
                <i class="bi bi-plus-circle-fill"></i> Tambah Barang
            </a>
        </nav>
        <div class="sidebar-footer">
            <i class="bi bi-code-slash me-1"></i> Built with CodeIgniter 4
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="top-header">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h1><?= esc($title ?? 'Dashboard') ?></h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('/') ?>"><i class="bi bi-house-fill"></i></a></li>
                    <li class="breadcrumb-item active"><?= esc($title ?? 'Dashboard') ?></li>
                </ol>
            </nav>
        </header>

        <div class="content-wrapper fade-in">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-custom success mb-4">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-custom error mb-4">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle  = document.getElementById('sidebarToggle');

        toggle?.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });
        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Auto dismiss alerts
        document.querySelectorAll('.alert-custom').forEach(a => {
            setTimeout(() => {
                a.style.transition = 'opacity .5s, transform .5s';
                a.style.opacity = '0';
                a.style.transform = 'translateY(-10px)';
                setTimeout(() => a.remove(), 500);
            }, 5000);
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
