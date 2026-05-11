<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subuco Admin | Rest. Renew. Rejoice.</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --green:       #28a745;
            --green-dark:  #1e7e34;
            --green-light: #f0fdf4;
            --green-mid:   #dcfce7;
            --dark:        #1a202c;
            --text-main:   #2d3436;
            --text-muted:  #718096;
            --text-light:  #a0aec0;
            --bg:          #f7f9fc;
            --bg-card:     #ffffff;
            --border:      #edf2f7;
            --shadow-sm:   0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md:   0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg:   0 10px 30px rgba(0,0,0,0.1);
            --radius:      12px;
            --sidebar-w:   260px;
            --navbar-h:    68px;
            --subuco-green: #28a745;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* ── Layout ── */
        .admin-shell       { display: flex; min-height: 100vh; }
        .main-col          { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; transition: margin-left 0.3s ease; }
        .main-col.expanded { margin-left: 0; }
        .page-body         { padding: 30px; flex: 1; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: #fff;
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 200;
            transition: transform 0.3s ease;
            overflow: hidden;
        }
        .sidebar.hidden { transform: translateX(-100%); }

        .sidebar-brand {
            padding: 22px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; flex-direction: column; align-items: center;
            gap: 10px;
        }
        .sidebar-brand .avatar-wrap {
            position: relative; display: inline-block;
        }
        .sidebar-brand .avatar-wrap img {
            width: 64px; height: 64px; border-radius: 50%;
            object-fit: cover; border: 3px solid var(--green-mid);
        }
        .sidebar-brand .online-dot {
            position: absolute; bottom: 4px; right: 4px;
            width: 11px; height: 11px; background: var(--green);
            border: 2px solid #fff; border-radius: 50%;
        }
        .sidebar-brand h5 {
            font-size: 14px; font-weight: 700; color: var(--text-main);
        }
        .sidebar-brand .role-tag {
            font-size: 10px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 1.2px; color: var(--green);
        }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 12px 0; }
        .sidebar-nav::-webkit-scrollbar { width: 0; }

        .nav-section-label {
            padding: 18px 20px 6px;
            font-size: 10px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1.2px;
            color: var(--text-light);
        }
        .nav-link {
            display: flex; align-items: center; gap: 11px;
            padding: 11px 20px;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13.5px; font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.18s ease;
        }
        .nav-link:hover { background: var(--green-light); color: var(--green); }
        .nav-link.active {
            background: var(--green-light);
            color: var(--green);
            border-left-color: var(--green);
            font-weight: 700;
        }
        .nav-link .nav-icon { width: 18px; height: 18px; opacity: 0.75; flex-shrink: 0; }
        .nav-link.active .nav-icon { opacity: 1; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
        }
        .logout-btn {
            display: flex; align-items: center; justify-content: center; gap: 9px;
            background: #6d363c; color: #fff;
            padding: 11px; border-radius: 10px;
            text-decoration: none; font-size: 13px; font-weight: 700;
            transition: background 0.2s, box-shadow 0.2s;
        }
        .logout-btn:hover { background: #8e444a; box-shadow: 0 4px 14px rgba(109,54,60,0.25); }

        /* ── Top Navbar ── */
        .top-navbar {
            height: var(--navbar-h);
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky; top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }
        .navbar-left { display: flex; align-items: center; gap: 14px; }
        .menu-toggle {
            background: none; border: none; cursor: pointer;
            padding: 7px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s;
        }
        .menu-toggle:hover { background: var(--green-light); }

        .page-title {
            font-size: 17px; font-weight: 800; color: var(--green);
        }

        .navbar-right { display: flex; align-items: center; gap: 16px; position: relative; }
        .user-info-btn {
            display: flex; align-items: center; gap: 11px;
            cursor: pointer; padding: 6px 10px;
            border-radius: 10px; transition: background 0.2s;
        }
        .user-info-btn:hover { background: var(--green-light); }
        .user-info-btn .u-name { font-size: 13px; font-weight: 700; color: var(--text-main); }
        .user-info-btn .u-role { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--green); }
        .user-info-btn img {
            width: 36px; height: 36px; border-radius: 50%;
            border: 2px solid var(--green-mid); object-fit: cover;
        }

        .user-dropdown {
            display: none;
            position: absolute; top: calc(100% + 8px); right: 0;
            background: #fff; min-width: 175px;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            z-index: 300; overflow: hidden;
        }
        .user-dropdown.open { display: block; animation: popIn 0.18s ease; }
        .user-dropdown a {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; text-decoration: none;
            color: var(--text-muted); font-size: 13px; font-weight: 500;
            transition: background 0.15s;
        }
        .user-dropdown a:hover { background: var(--bg); color: var(--green); }
        .user-dropdown .divider { height: 1px; background: var(--border); }

        @keyframes popIn {
            from { opacity: 0; transform: translateY(-8px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── Cards & Utilities ── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }
        .btn-primary {
            background: var(--green); color: #fff;
            border: none; padding: 10px 20px;
            border-radius: 9px; font-family: inherit;
            font-size: 13.5px; font-weight: 700;
            cursor: pointer; transition: background 0.2s, box-shadow 0.2s;
            display: inline-flex; align-items: center; gap: 7px;
        }
        .btn-primary:hover { background: var(--green-dark); box-shadow: 0 4px 14px rgba(40,167,69,0.3); }
        .btn-secondary {
            background: #f1f5f9; color: var(--text-muted);
            border: 1px solid var(--border); padding: 10px 20px;
            border-radius: 9px; font-family: inherit;
            font-size: 13.5px; font-weight: 600; cursor: pointer;
            transition: background 0.2s;
        }
        .btn-secondary:hover { background: var(--border); }

        .badge {
            display: inline-block;
            padding: 3px 10px; border-radius: 20px;
            font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .badge-green  { background: var(--green-mid);  color: #166534; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-gray   { background: #f1f5f9; color: #64748b; }
        .badge-blue   { background: #eef2ff; color: #4338ca; }

        .alert {
            padding: 14px 18px; border-radius: 10px;
            font-size: 13.5px; font-weight: 600; margin-bottom: 22px;
            display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* ── Table ── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead tr { background: #f8fafb; border-bottom: 1px solid var(--border); }
        .data-table th {
            padding: 14px 18px; font-size: 11.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-light);
        }
        .data-table td { padding: 14px 18px; font-size: 13.5px; vertical-align: middle; }
        .data-table tbody tr { border-bottom: 1px solid #f8fafb; transition: background 0.15s; }
        .data-table tbody tr:hover { background: #fafcff; }
        .data-table tbody tr:last-child { border-bottom: none; }

        /* ── Stat Cards ── */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 18px; margin-bottom: 28px; }
        .stat-card {
            background: #fff; border: 1px solid var(--border);
            border-radius: var(--radius); padding: 20px;
            display: flex; align-items: center; gap: 15px;
        }
        .stat-icon { padding: 12px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .stat-label { font-size: 11.5px; font-weight: 700; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px; }
        .stat-value { font-size: 26px; font-weight: 800; color: var(--text-main); }

        /* ── Page Header ── */
        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; flex-wrap: wrap; gap: 14px;
        }
        .page-header h1 { font-size: 20px; font-weight: 800; color: var(--text-main); }
        .page-header p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

        /* ── Modal ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(4px);
            z-index: 500; align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: #fff; border-radius: 16px;
            padding: 28px; width: 95%; max-width: 620px;
            max-height: 92vh; overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; }
        .modal-header h3 { font-size: 17px; font-weight: 800; }
        .modal-close {
            background: #f1f5f9; border: none; width: 32px; height: 32px;
            border-radius: 8px; cursor: pointer; font-size: 18px;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); transition: background 0.2s;
        }
        .modal-close:hover { background: #e2e8f0; }

        /* ── Form Elements ── */
        .form-label { display: block; font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.4px; }
        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1px solid #e2e8f0; border-radius: 9px;
            font-family: inherit; font-size: 13.5px; color: var(--text-main);
            background: #fff; transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
        }
        .form-control:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 3px rgba(40,167,69,0.12); }
        .form-group { margin-bottom: 16px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* ── Action buttons in table ── */
        .action-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 7px;
            border: none; cursor: pointer; transition: background 0.15s;
            text-decoration: none;
        }
        .action-btn-edit   { background: #f0fdf4; }
        .action-btn-edit:hover   { background: var(--green-mid); }
        .action-btn-del    { background: #fee2e2; }
        .action-btn-del:hover    { background: #fecaca; }
        .action-btn-approve{ background: #f0fdf4; }
        .action-btn-warn   { background: #fff7ed; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .main-col { margin-left: 0; }
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); }
            .page-body { padding: 18px; }
            .form-row { grid-template-columns: 1fr; }
            .hide-mobile { display: none !important; }
        }
        @media (max-width: 480px) {
            .stat-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
<div class="admin-shell">