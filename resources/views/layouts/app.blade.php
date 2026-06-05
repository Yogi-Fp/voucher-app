<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VoucherPOS') — Sistem Penjualan Voucher</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #a5b4fc;
            --accent: #f59e0b;
            --sidebar-w: 260px;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-active: #6366f1;
            --card-radius: 16px;
            --transition: 0.25s cubic-bezier(.4,0,.2,1);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
            color: #0f172a;
            overflow-x: hidden;
            min-height: 100vh;
        }

        [data-bs-theme="dark"] body {
            background: linear-gradient(180deg, #020617 0%, #0b1220 100%);
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .receipt-card {
            background: #111827;
            border-color: rgba(148,163,184,.2);
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .receipt-card .receipt-subtitle,
        [data-bs-theme="dark"] .receipt-card .receipt-divider,
        [data-bs-theme="dark"] .receipt-card small {
            color: #94a3b8;
        }

        /* ── SIDEBAR ─────────────────────────────────── */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 1040;
            transition: transform var(--transition);
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 24px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: var(--primary);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.3px;
        }

        .sidebar-brand .brand-sub {
            font-size: 11px;
            color: var(--sidebar-text);
            font-weight: 400;
        }

        .sidebar-nav { flex: 1; padding: 12px 0; overflow-y: auto; }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #475569;
            padding: 12px 20px 6px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: var(--sidebar-text);
            font-size: 14px;
            font-weight: 500;
            border-radius: 0;
            transition: all var(--transition);
            position: relative;
        }

        .sidebar-nav .nav-link i {
            font-size: 18px;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.05);
        }

        .sidebar-nav .nav-link.active {
            color: #fff;
            background: rgba(99,102,241,.15);
        }

        .sidebar-nav .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: var(--primary);
            border-radius: 0 4px 4px 0;
        }

        .sidebar-nav .nav-link.active i { color: var(--primary-light); }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.07);
            color: #94a3b8;
            font-size: 12px;
        }

        /* ── MAIN WRAPPER ───────────────────────────── */
        #main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin var(--transition);
        }

        /* ── NAVBAR ─────────────────────────────────── */
        #topnav {
            position: sticky;
            top: 0;
            z-index: 1030;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            background: rgba(248,250,252,.92);
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
        }

        [data-bs-theme="dark"] #topnav {
            background: rgba(15,23,42,.92);
            border-bottom-color: rgba(255,255,255,.08);
        }

        #topnav .page-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        [data-bs-theme="dark"] #topnav .page-title {
            color: #e2e8f0;
        }

        .btn-sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            color: var(--bs-body-color);
            padding: 4px 8px;
            cursor: pointer;
        }

        /* ── DARK MODE TOGGLE ───────────────────────── */
        .theme-toggle {
            width: 44px; height: 24px;
            background: #334155;
            border: none;
            border-radius: 12px;
            position: relative;
            cursor: pointer;
            transition: background var(--transition);
        }
        .theme-toggle.active { background: var(--primary); }
        .theme-toggle::after {
            content: '';
            position: absolute;
            top: 3px; left: 3px;
            width: 18px; height: 18px;
            background: #fff;
            border-radius: 50%;
            transition: transform var(--transition);
        }
        .theme-toggle.active::after { transform: translateX(20px); }

        /* ── STAT CARDS ─────────────────────────────── */
        .stat-card {
            background: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
            border-radius: var(--card-radius);
            padding: 20px;
            transition: transform var(--transition), box-shadow var(--transition);
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,.1);
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            background-color: rgba(99,102,241,.12) !important;
            color: var(--primary) !important;
        }
        .stat-card .stat-icon i {
            color: var(--primary);
        }
        .stat-card .stat-icon.bg-success {
            background-color: rgba(34,197,94,.15) !important;
            color: #22c55e !important;
        }
        .stat-card .stat-icon.bg-success i {
            color: #22c55e;
        }
        .stat-card .stat-icon.bg-warning {
            background-color: rgba(245,158,11,.15) !important;
            color: #f59e0b !important;
        }
        .stat-card .stat-icon.bg-warning i {
            color: #f59e0b;
        }
        .stat-card .stat-icon.bg-info {
            background-color: rgba(59,130,246,.15) !important;
            color: #3b82f6 !important;
        }
        .stat-card .stat-icon.bg-info i {
            color: #3b82f6;
        }

        [data-bs-theme="dark"] .stat-card .stat-icon {
            background-color: rgba(99,102,241,.2) !important;
            color: #a5b4fc !important;
        }
        [data-bs-theme="dark"] .stat-card .stat-icon i {
            color: #a5b4fc;
        }
        [data-bs-theme="dark"] .stat-card .stat-icon.bg-success {
            background-color: rgba(34,197,94,.2) !important;
            color: #86efac !important;
        }
        [data-bs-theme="dark"] .stat-card .stat-icon.bg-success i {
            color: #86efac;
        }
        [data-bs-theme="dark"] .stat-card .stat-icon.bg-warning {
            background-color: rgba(245,158,11,.2) !important;
            color: #fcd34d !important;
        }
        [data-bs-theme="dark"] .stat-card .stat-icon.bg-warning i {
            color: #fcd34d;
        }
        [data-bs-theme="dark"] .stat-card .stat-icon.bg-info {
            background-color: rgba(59,130,246,.2) !important;
            color: #93c5fd !important;
        }
        [data-bs-theme="dark"] .stat-card .stat-icon.bg-info i {
            color: #93c5fd;
        }
        .stat-card .stat-value {
            font-size: 22px;
            font-weight: 800;
            font-family: inherit;
            line-height: 1.2;
            letter-spacing: -.5px;
        }
        .stat-card .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--bs-secondary-color);
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .stat-card .stat-bg {
            position: absolute;
            right: -16px; bottom: -16px;
            font-size: 80px;
            opacity: .05;
            line-height: 1;
        }

        /* ── CARDS ──────────────────────────────────── */
        .card {
            border-radius: var(--card-radius) !important;
            border: 1px solid var(--bs-border-color) !important;
            box-shadow: none !important;
        }

        .card-header {
            border-radius: var(--card-radius) var(--card-radius) 0 0 !important;
            border-bottom: 1px solid var(--bs-border-color) !important;
            background: transparent !important;
            padding: 16px 20px !important;
            font-weight: 700;
            font-size: 15px;
        }

        /* ── TABLES ─────────────────────────────────── */
        .table { font-size: 14px; }
        .table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--bs-secondary-color);
            border-bottom-width: 1px !important;
            white-space: nowrap;
        }
        .table td { vertical-align: middle; }
        .table-hover tbody tr:hover { background: rgba(99,102,241,.04); }

        /* ── BUTTONS ─────────────────────────────────── */
        .btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
        }
        .btn-primary:hover {
            background: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: rgba(99,102,241,.3);
        }
        .btn-outline-primary:hover {
            background: rgba(99,102,241,.08);
            color: var(--primary);
        }

        .receipt-card {
            max-width: 420px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(15,23,42,.08);
            box-shadow: 0 16px 40px rgba(15,23,42,.08);
        }
        .receipt-card .table {
            margin-bottom: 0;
        }
        .receipt-card .receipt-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.2px;
        }
        .receipt-card .receipt-subtitle {
            color: #64748b;
            font-size: 13px;
        }
        .receipt-card .receipt-total {
            font-size: 17px;
            font-weight: 700;
        }
        .receipt-card .receipt-divider {
            border-top: 1px dashed rgba(148,163,184,.5);
        }

        /* ── BADGES ──────────────────────────────────── */
        .badge-voucher {
            background: rgba(99,102,241,.1);
            color: var(--primary);
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* ── TOASTS ──────────────────────────────────── */
        #toast-container {
            position: fixed;
            top: 20px; right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .app-toast {
            pointer-events: all;
            min-width: 300px;
            max-width: 400px;
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
            animation: toastIn .3s ease forwards;
            backdrop-filter: blur(8px);
        }

        .app-toast.toast-success { background: #22c55e; color: #fff; }
        .app-toast.toast-error   { background: #ef4444; color: #fff; }
        .app-toast.toast-warning { background: #f59e0b; color: #fff; }
        .app-toast.toast-info    { background: var(--primary); color: #fff; }
        .app-toast.hiding { animation: toastOut .3s ease forwards; }

        @keyframes toastIn {
            from { opacity:0; transform: translateX(40px); }
            to   { opacity:1; transform: translateX(0); }
        }
        @keyframes toastOut {
            from { opacity:1; transform: translateX(0); }
            to   { opacity:0; transform: translateX(40px); }
        }

        /* ── CONTENT ─────────────────────────────────── */
        .page-content { padding: 24px; flex: 1; }

        footer {
            color: #64748b;
            background: var(--bs-body-bg);
        }

        [data-bs-theme="dark"] footer {
            background: #1e293b;
            color: #94a3b8;
            border-color: rgba(255,255,255,.08);
        }

        /* ── SIDEBAR OVERLAY ─────────────────────────── */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 1039;
        }

        /* ── MONEY FONT ───────────────────────────────── */
        .money { font-family: inherit; font-weight: 600; }

        /* ── RESPONSIVE ───────────────────────────────── */
        @media (max-width: 991px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.show {
                transform: translateX(0);
                box-shadow: 8px 0 32px rgba(0,0,0,.3);
            }
            #main-wrapper { margin-left: 0; }
            #sidebar-overlay.show { display: block; }
            .btn-sidebar-toggle { display: block; }
            .page-content { padding: 16px; }
        }

        /* Tablet (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            .page-content { padding: 18px; }
            .stat-card { padding: 16px; }
            .table { font-size: 13px; }
        }

        /* Mobile (< 768px) */
        @media (max-width: 767px) {
            .page-content { padding: 12px; }
            .stat-card { padding: 14px; }
            .stat-card .stat-value { font-size: 18px; }
            .table { font-size: 12px; }
            .btn-group .btn { font-size: 12px; padding: 0.35rem 0.5rem; }
            .modal-dialog { margin: 0.5rem; }
        }

        /* ── DARK MODE OVERRIDES ─────────────────────── */
        [data-bs-theme="dark"] {
            --bs-body-bg: #0f172a;
            --bs-body-bg-rgb: 15, 23, 42;
            --bs-body-color: #e2e8f0;
            --bs-border-color: rgba(255,255,255,.08);
            --bs-secondary-color: #94a3b8;
            --bs-form-control-bg: #1e293b;
            --bs-form-control-color: #e2e8f0;
            --bs-form-control-border-color: rgba(255,255,255,.12);
        }

        [data-bs-theme="dark"] .stat-card { background: #1e293b; }
        [data-bs-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: rgba(255,255,255,.02);
        }

        /* Form Controls Dark Mode */
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: #1e293b;
            border-color: rgba(255,255,255,.12);
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .form-control::placeholder {
            color: #64748b;
        }
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            background-color: #1e293b;
            border-color: var(--primary);
            color: #e2e8f0;
            box-shadow: 0 0 0 0.25rem rgba(99,102,241,.15);
        }
        [data-bs-theme="dark"] .input-group-text {
            background-color: #1e293b;
            border-color: rgba(255,255,255,.12);
            color: #94a3b8;
        }
        [data-bs-theme="dark"] .form-label {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .form-check-input {
            background-color: #1e293b;
            border-color: rgba(255,255,255,.12);
        }
        [data-bs-theme="dark"] .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        /* Modal Dark Mode */
        [data-bs-theme="dark"] .modal-content {
            background-color: #1e293b;
            border-color: rgba(255,255,255,.08);
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .modal-header,
        [data-bs-theme="dark"] .modal-footer {
            border-color: rgba(255,255,255,.08);
        }
        [data-bs-theme="dark"] .modal-title {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .modal-body {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .modal-body .form-label {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .btn-close {
            filter: invert(1) grayscale(100%) brightness(0.8);
        }

        /* Table Dark Mode */
        [data-bs-theme="dark"] .table {
            color: #e2e8f0;
            border-color: rgba(255,255,255,.08);
        }
        [data-bs-theme="dark"] .table th {
            color: #cbd5e1;
            border-color: rgba(255,255,255,.08);
        }
        [data-bs-theme="dark"] .table td,
        [data-bs-theme="dark"] .table th {
            border-color: rgba(255,255,255,.08);
        }
        [data-bs-theme="dark"] .table tbody tr {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .table tbody tr td {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .table-hover tbody tr:hover {
            background-color: rgba(99,102,241,.1);
        }
        [data-bs-theme="dark"] .table-borderless {
            color: #e2e8f0;
        }

        /* Card Dark Mode */
        [data-bs-theme="dark"] .card-header,
        [data-bs-theme="dark"] .card-footer {
            background-color: rgba(255,255,255,.03);
            border-color: rgba(255,255,255,.08);
            color: #e2e8f0;
        }

        /* Button Dark Mode */
        [data-bs-theme="dark"] .btn-light {
            background-color: #334155;
            border-color: #334155;
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .btn-light:hover {
            background-color: #475569;
            border-color: #475569;
        }
        [data-bs-theme="dark"] .btn-outline-secondary {
            color: #cbd5e1;
            border-color: rgba(255,255,255,.12);
        }
        [data-bs-theme="dark"] .btn-outline-secondary:hover {
            background-color: rgba(255,255,255,.08);
            border-color: rgba(255,255,255,.12);
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .btn-outline-danger {
            color: #ef4444;
            border-color: rgba(239,68,68,.3);
        }
        [data-bs-theme="dark"] .btn-outline-danger:hover {
            background-color: rgba(239,68,68,.08);
            border-color: rgba(239,68,68,.5);
        }

        /* Text Dark Mode */
        [data-bs-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }
        [data-bs-theme="dark"] .text-secondary {
            color: #cbd5e1 !important;
        }
        [data-bs-theme="dark"] .text-center {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .text-danger {
            color: #fca5a5 !important;
        }
        [data-bs-theme="dark"] .text-white {
            color: #e2e8f0 !important;
        }

        /* Badge Dark Mode */
        [data-bs-theme="dark"] .badge-voucher {
            background: rgba(99,102,241,.15);
            color: #a5b4fc;
        }

        /* Pagination Dark Mode */
        [data-bs-theme="dark"] .btn-group .btn {
            color: #e2e8f0;
            border-color: rgba(255,255,255,.12);
        }
        [data-bs-theme="dark"] .pagination .page-link {
            background-color: transparent;
            border-color: rgba(255,255,255,.12);
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .pagination .page-link:hover {
            background-color: rgba(99,102,241,.15);
            border-color: var(--primary);
            color: #a5b4fc;
        }

        /* Receipt Card in Dark Mode (already added but ensuring it's here) */
        [data-bs-theme="dark"] .receipt-card {
            background: #111827;
            border-color: rgba(148,163,184,.2);
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .receipt-card .receipt-subtitle {
            color: #94a3b8;
        }
        [data-bs-theme="dark"] .receipt-card .receipt-divider {
            border-top: 1px dashed rgba(148,163,184,.5);
        }
        [data-bs-theme="dark"] .receipt-card .table {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .receipt-card .table th {
            color: #cbd5e1;
        }

        /* Alert Dark Mode */
        [data-bs-theme="dark"] .alert {
            background-color: rgba(255,255,255,.05);
            border-color: rgba(255,255,255,.08);
            color: #e2e8f0;
        }

        /* Link Dark Mode */
        [data-bs-theme="dark"] a {
            color: #a5b4fc;
        }
        [data-bs-theme="dark"] a:hover {
            color: #c7d2fe;
        }

        /* Disabled Elements */
        [data-bs-theme="dark"] .disabled,
        [data-bs-theme="dark"] [disabled] {
            color: #64748b;
        }
        [data-bs-theme="dark"] .btn.disabled {
            background-color: #334155;
            border-color: #334155;
            color: #64748b;
        }

        /* Help Text / Small */
        [data-bs-theme="dark"] .form-text,
        [data-bs-theme="dark"] small {
            color: #94a3b8 !important;
        }
        [data-bs-theme="dark"] h1,
        [data-bs-theme="dark"] h2,
        [data-bs-theme="dark"] h3,
        [data-bs-theme="dark"] h4,
        [data-bs-theme="dark"] h5,
        [data-bs-theme="dark"] h6,
        [data-bs-theme="dark"] p {
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .text-secondary {
            color: #cbd5e1 !important;
        }
        [data-bs-theme="dark"] .text-danger {
            color: #fca5a5 !important;
        }

        /* Optgroup in Select */
        [data-bs-theme="dark"] optgroup {
            background-color: #1e293b;
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] option {
            background-color: #1e293b;
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] option:checked {
            background: linear-gradient(var(--primary), var(--primary));
            background-color: var(--primary) !important;
        }

        /* Textarea Dark Mode */
        [data-bs-theme="dark"] textarea.form-control {
            background-color: #1e293b;
            border-color: rgba(255,255,255,.12);
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] textarea.form-control:focus {
            background-color: #1e293b;
            border-color: var(--primary);
            color: #e2e8f0;
        }

        /* Badge Light Mode */
        [data-bs-theme="light"] .badge-success,
        [data-bs-theme="light"] .badge-danger,
        [data-bs-theme="light"] .badge-warning,
        [data-bs-theme="light"] .badge-info {
            color: #fff;
        }

        /* ── ANIMATIONS ─────────────────────────────── */
        .fade-in { animation: fadeIn .4s ease; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:none; } }

        .loading-overlay {
            position: absolute; inset: 0;
            background: rgba(var(--bs-body-bg-rgb),.7);
            display: flex; align-items: center; justify-content: center;
            border-radius: var(--card-radius);
            z-index: 10;
        }

        .spinner-primary {
            width: 32px; height: 32px;
            border: 3px solid rgba(99,102,241,.2);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-brand d-flex align-items-center gap-3">
        <div class="brand-icon">🎫</div>
        <div>
            <div class="brand-text">VoucherPOS</div>
            <div class="brand-sub">Sistem Penjualan Voucher</div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-label">Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <div class="nav-label">Transaksi</div>
        <a href="#" class="nav-link" id="btn-tambah-penjualan-nav" data-bs-toggle="modal" data-bs-target="#modalPenjualan">
            <i class="bi bi-plus-circle-fill"></i> Tambah Penjualan
        </a>
        <a href="{{ route('penjualan.index') }}" class="nav-link {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Riwayat Penjualan
        </a>

        <div class="nav-label">Laporan</div>
        <a href="{{ route('rekap.index') }}" class="nav-link {{ request()->routeIs('rekap.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Rekap Harian
        </a>
        <a href="{{ route('laporan.bulanan') }}" class="nav-link {{ request()->routeIs('laporan.bulanan') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> Laporan Bulanan
        </a>
        <a href="{{ route('laporan.tahunan') }}" class="nav-link {{ request()->routeIs('laporan.tahunan') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> Laporan Tahunan
        </a>

        <div class="nav-label">Master Data</div>
        <a href="{{ route('vouchers.index') }}" class="nav-link {{ request()->routeIs('vouchers.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Master Voucher
        </a>
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Produk Lain
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div style="font-size:12px;color:#94a3b8;">
                    <i class="bi bi-circle-fill text-success" style="font-size:8px;"></i>
                    Online • {{ now()->format('H:i') }}
                </div>
            </div>
            <button class="theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode"></button>
        </div>
    </div>
</nav>

<!-- Sidebar overlay (mobile) -->
<div id="sidebar-overlay"></div>

<!-- Main wrapper -->
<div id="main-wrapper">
    <!-- Topnav -->
    <nav id="topnav" class="d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <button class="btn-sidebar-toggle" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <div class="page-title">@yield('page-title', 'Dashboard')</div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-primary btn-sm d-flex align-items-center gap-2"
                    data-bs-toggle="modal" data-bs-target="#modalPenjualan">
                <i class="bi bi-plus-lg"></i>
                <span class="d-none d-sm-inline">Tambah Penjualan</span>
            </button>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-sun text-warning" style="font-size:14px;"></i>
                <button class="theme-toggle" id="themeToggleTop"></button>
                <i class="bi bi-moon text-primary" style="font-size:14px;"></i>
            </div>
        </div>
    </nav>

    <!-- Page content -->
    <main class="page-content fade-in">
        @yield('content')
    </main>

    <footer class="py-3 px-4 border-top" style="font-size:12px;color:var(--bs-secondary-color);">
        &copy; {{ date('Y') }} VoucherPOS — Sistem Pencatat Penjualan Voucher Harian
    </footer>
</div>

<!-- ── GLOBAL MODAL: TAMBAH / EDIT PENJUALAN ──────────────── -->
<div class="modal fade" id="modalPenjualan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:1px solid var(--bs-border-color);">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="modalPenjualanLabel">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Penjualan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formPenjualan" novalidate>
                    <input type="hidden" id="penjualan_id" name="id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Produk / Voucher <span class="text-danger">*</span></label>
                        <select class="form-select" id="voucher_id" name="voucher_id" required>
                            <option value="">— Pilih Produk / Voucher —</option>
                            @php
                                $voucherList = \App\Models\Voucher::active()->get();
                                $groupKey = fn($name) => match (true) {
                                    str_starts_with(strtolower($name), 'axis') => 1,
                                    str_starts_with(strtolower($name), 'telkomsel') => 2,
                                    str_starts_with(strtolower($name), 'indosat') => 3,
                                    str_starts_with(strtolower($name), 'xl') => 4,
                                    str_starts_with(strtolower($name), 'kartu') => 5,
                                    default => 6,
                                };
                                $voucherList = $voucherList->sortBy(fn($item) => sprintf('%d_%s', $groupKey($item->nama_voucher), $item->nama_voucher));
                                $voucherGroups = $voucherList->groupBy(fn($item) => match (true) {
                                    str_starts_with(strtolower($item->nama_voucher), 'axis') => 'AXIS',
                                    str_starts_with(strtolower($item->nama_voucher), 'telkomsel') => 'TELKOMSEL',
                                    str_starts_with(strtolower($item->nama_voucher), 'indosat') => 'INDOSAT',
                                    str_starts_with(strtolower($item->nama_voucher), 'xl') => 'XL',
                                    str_starts_with(strtolower($item->nama_voucher), 'kartu') => 'KARTU',
                                    default => 'PRODUK LAIN',
                                });
                            @endphp
                            @foreach($voucherGroups as $groupName => $items)
                                <optgroup label="{{ $groupName }}">
                                    @foreach($items as $v)
                                        <option value="{{ $v->id }}" data-harga="{{ $v->harga }}">
                                            {{ $v->nama_voucher }} ({{ $v->harga_formatted }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Harga Satuan</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control money" id="harga_display" readonly
                                       placeholder="0" style="background:var(--bs-secondary-bg);">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="jumlah" name="jumlah"
                                   min="1" max="9999" placeholder="0" required>
                                <button type="button" class="btn btn-outline-primary" id="btnTambahItem">
                                    <i class="bi bi-plus-lg"></i> Tambah
                                </button>
                            </div>
                        </div>
                    </div>

                        <div class="mb-3 p-3 rounded-3" style="background:rgba(99,102,241,.08);border:1px dashed rgba(99,102,241,.3);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total</span>
                            <span class="fw-bold fs-5 text-primary money" id="total_display">Rp 0</span>
                        </div>
                    </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Daftar Item</label>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="cartBody">
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">Belum ada item.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mb-3 p-3 rounded-3" style="background:rgba(16,185,129,.08);border:1px dashed rgba(16,185,129,.3);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Grand Total</span>
                                <span class="fw-bold fs-5 text-success money" id="cartTotal_display">Rp 0</span>
                            </div>
                        </div>

                    <div class="row g-3">
                        <div class="col-7">
                            <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                   value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold">Jam <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="jam" name="jam"
                                   value="{{ date('H:i') }}" required>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSimpanPenjualan">
                    <i class="bi bi-check2 me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── TOAST CONTAINER ─────────────────────────────────────── -->
<div id="toast-container"></div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
/* ─── CSRF setup ─────────────────────────────────────────── */
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

function apiCall(url, method = 'GET', data = null) {
    const opts = {
        method,
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
    };
    if (data) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(data);
    }
    return fetch(url, opts).then(r => r.json());
}

/* ─── TOAST ─────────────────────────────────────────────── */
function showToast(msg, type = 'success') {
    const icons = { success:'check-circle-fill', error:'x-circle-fill', warning:'exclamation-triangle-fill', info:'info-circle-fill' };
    const el = document.createElement('div');
    el.className = `app-toast toast-${type}`;
    el.innerHTML = `<i class="bi bi-${icons[type]||icons.info}" style="font-size:18px;flex-shrink:0;"></i><span>${msg}</span>`;
    document.getElementById('toast-container').appendChild(el);
    setTimeout(() => {
        el.classList.add('hiding');
        setTimeout(() => el.remove(), 320);
    }, 3500);
}

/* ─── DARK MODE ─────────────────────────────────────────── */
function applyTheme(dark) {
    document.documentElement.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
    document.querySelectorAll('.theme-toggle').forEach(b => b.classList.toggle('active', dark));
    localStorage.setItem('theme', dark ? 'dark' : 'light');
}

const savedThemeValue = localStorage.getItem('theme');
const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
const initialTheme = savedThemeValue ? savedThemeValue === 'dark' : prefersDark;
applyTheme(initialTheme);

document.querySelectorAll('.theme-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        applyTheme(document.documentElement.getAttribute('data-bs-theme') !== 'dark');
    });
});

/* ─── SIDEBAR MOBILE ─────────────────────────────────────── */
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebar-overlay');
const toggler  = document.getElementById('sidebarToggle');

toggler?.addEventListener('click', () => {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
});
overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
});

/* ─── PENJUALAN MODAL ────────────────────────────────────── */
const voucherSel   = document.getElementById('voucher_id');
const hargaDisplay = document.getElementById('harga_display');
const jumlahInput  = document.getElementById('jumlah');
const totalDisplay = document.getElementById('total_display');
const cartBody     = document.getElementById('cartBody');
const cartTotal    = document.getElementById('cartTotal_display');
const btnTambahItem= document.getElementById('btnTambahItem');

let cartItems = [];

function updateTotal() {
    const opt    = voucherSel?.options[voucherSel.selectedIndex];
    const harga  = parseFloat(opt?.dataset.harga || 0);
    const jumlah = parseInt(jumlahInput?.value || 0);
    const total  = harga * jumlah;
    if (hargaDisplay) hargaDisplay.value = harga.toLocaleString('id-ID');
    if (totalDisplay) totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function renderCart() {
    if (!cartBody) return;
    cartBody.innerHTML = '';
    if (cartItems.length === 0) {
        cartBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Belum ada item.</td></tr>';
        if (cartTotal) cartTotal.textContent = 'Rp 0';
        return;
    }

    let grandTotal = 0;
    cartItems.forEach((item, index) => {
        grandTotal += item.total;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.nama_voucher_snapshot}</td>
            <td class="money">Rp ${item.harga_saat_dijual.toLocaleString('id-ID')}</td>
            <td>${item.jumlah}</td>
            <td class="money">Rp ${item.total.toLocaleString('id-ID')}</td>
            <td><button type="button" class="btn btn-sm btn-outline-danger" data-index="${index}">Hapus</button></td>
        `;
        cartBody.appendChild(row);
    });
    if (cartTotal) cartTotal.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

function addItemToCart() {
    const selected = voucherSel?.options[voucherSel.selectedIndex];
    const voucherId = voucherSel?.value;
    const jumlah = parseInt(jumlahInput?.value || 0);
    const harga = parseFloat(selected?.dataset.harga || 0);
    const nama = selected?.textContent?.trim() ?? '';

    if (!voucherId) {
        return showToast('Pilih voucher atau produk terlebih dahulu.', 'warning');
    }
    if (!jumlah || jumlah < 1) {
        return showToast('Masukkan jumlah minimal 1.', 'warning');
    }

    cartItems.push({
        voucher_id: parseInt(voucherId),
        nama_voucher_snapshot: nama.split(' (')[0],
        harga_saat_dijual: harga,
        jumlah,
        total: harga * jumlah,
    });

    renderCart();
    jumlahInput.value = '';
    totalDisplay.textContent = 'Rp 0';
}

cartBody?.addEventListener('click', (event) => {
    if (event.target.matches('button[data-index]')) {
        const index = parseInt(event.target.dataset.index, 10);
        cartItems.splice(index, 1);
        renderCart();
    }
});

btnTambahItem?.addEventListener('click', addItemToCart);

voucherSel?.addEventListener('change', updateTotal);
jumlahInput?.addEventListener('input', updateTotal);

/* ─── SIMPAN PENJUALAN ───────────────────────────────────── */
document.getElementById('btnSimpanPenjualan')?.addEventListener('click', async () => {
    const id       = document.getElementById('penjualan_id')?.value;
    const isEdit   = !!id;
    const url      = isEdit ? `/penjualan/${id}` : '/penjualan';
    const method   = isEdit ? 'PUT' : 'POST';

    const payload = {
        items:      cartItems.map(item => ({ voucher_id: item.voucher_id, jumlah: item.jumlah })),
        tanggal:    document.getElementById('tanggal')?.value,
        jam:        document.getElementById('jam')?.value,
    };

    if (payload.items.length === 0) {
        return showToast('Tambahkan minimal satu item sebelum menyimpan.', 'warning');
    }

    try {
        const res = await apiCall(url, method, payload);
        if (res.success) {
            showToast(res.message);
            bootstrap.Modal.getInstance(document.getElementById('modalPenjualan'))?.hide();
            setTimeout(() => location.reload(), 800);
        } else {
            const errs = res.errors ? Object.values(res.errors).flat().join('<br>') : res.message;
            showToast(errs, 'error');
        }
    } catch (e) {
        showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
    }
});

/* Reset modal on close */
document.getElementById('modalPenjualan')?.addEventListener('hidden.bs.modal', () => {
    document.getElementById('formPenjualan')?.reset();
    document.getElementById('penjualan_id').value = '';
    document.getElementById('modalPenjualanLabel').innerHTML =
        '<i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Penjualan';
        cartItems = [];
        renderCart();
    if (hargaDisplay) hargaDisplay.value = '';
    if (totalDisplay) totalDisplay.textContent = 'Rp 0';
});

/* ─── EXPORT PNG ─────────────────────────────────────────── */
function downloadPNG(selector, filename) {
    const el = document.querySelector(selector);
    if (!el) return showToast('Element tidak ditemukan', 'error');

    html2canvas(el, {
        scale: 2,
        useCORS: true,
        backgroundColor: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? '#0f172a' : '#ffffff',
    }).then(canvas => {
        const a = document.createElement('a');
        a.download = (filename || 'laporan') + '_' + new Date().toISOString().slice(0,10) + '.png';
        a.href = canvas.toDataURL('image/png');
        a.click();
        showToast('PNG berhasil diunduh!');
    });
}

window.downloadPNG = downloadPNG;
</script>

@stack('scripts')
</body>
</html>
