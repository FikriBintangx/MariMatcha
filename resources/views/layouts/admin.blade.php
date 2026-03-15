<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') | MariMatcha</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #1B5E20; /* Deep, rich forest matcha green */
            --primary-light: #E8F5E9;
            --primary-hover: #144d18;
            --secondary: #2E7D32;
            --accent: #4CAF50;
            --bg: #F8FAF9;
            --surface: #ffffff;
            --surface-hover: #F3F4F6;
            --white: #ffffff;
            --sidebar-expanded: 260px;
            --sidebar-collapsed: 80px;
            --text-main: #111827;
            --text-muted: #6B7280;
            --border: #E5E7EB;
            --danger: #EF4444;
            --success: #10B981;
            --radius-2xl: 24px;
            --radius-xl: 18px;
            --radius-lg: 14px;
            --radius-md: 10px;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(46 125 50 / 0.08), 0 2px 4px -2px rgb(46 125 50 / 0.08); /* Soft Matcha Shadow */
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-premium: 0 20px 25px -5px rgb(0 0 0 / 0.05), 0 8px 10px -6px rgb(0 0 0 / 0.05);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        :root[data-theme="dark"] {
            --primary: #2E7D32; /* Rich dark matcha green, darker than before */
            --primary-light: rgba(46, 125, 50, 0.2);
            --primary-hover: #1B5E20;
            --bg: #111315; /* Premium true-dark charcoal, no blue tint */
            --surface: #1C1F22; /* Elevated elements */
            --surface-hover: #262A2E; /* Interactive elements */
            --white: #1C1F22; /* Replaces pure white on cards */
            --text-main: #F1F3F5; /* Off-white for less eye strain */
            --text-muted: #868E96;
            --border: #2C3136;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-main);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            transition: background-color 0.3s, color 0.3s;
        }


        /* Utility Classes */
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-4 { gap: 4px; }
        .gap-8 { gap: 8px; }
        .gap-12 { gap: 12px; }
        .gap-16 { gap: 16px; }
        .gap-20 { gap: 20px; }
        .gap-24 { gap: 24px; }
        .mb-24 { margin-bottom: 24px; }
        .mb-32 { margin-bottom: 32px; }
        .p-0 { padding: 0 !important; }
        .p-16 { padding: 16px; }
        .p-20 { padding: 20px; }
        .p-24 { padding: 24px; }
        .p-32 { padding: 32px; }
        .py-40 { padding-top: 40px; padding-bottom: 40px; }
        .w-full { width: 100%; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .ml-4 { margin-left: 4px; }
        .opacity-50 { opacity: 0.5; }
        .border-bottom { border-bottom: 1px solid var(--border); }
        .table-container { width: 100%; overflow-x: auto; }
        .text-xs { font-size: 11px; }
        .text-sm { font-size: 13px; }
        .text-muted { color: var(--text-muted); }
        .font-bold { font-weight: 700; }
        .font-black { font-weight: 900; }
        .uppercase { text-transform: uppercase; }
        .tracking-wider { letter-spacing: 0.05em; }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-expanded);
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--border);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 32px 16px 20px;
            position: sticky;
            top: 0;
            background: var(--white);
            z-index: 10;
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 0 16px 32px;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-menu::-webkit-scrollbar-thumb {
            background-color: var(--border);
            border-radius: 4px;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }
        .sidebar.collapsed .sidebar-header, .sidebar.collapsed .sidebar-menu {
            padding-left: 14px;
            padding-right: 14px;
        }
        .sidebar.collapsed .branch-text-info {
            display: none !important;
        }
        .sidebar.collapsed .user-profile {
            justify-content: center !important;
            padding: 10px !important;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 40px;
            padding: 0 12px;
            text-decoration: none;
            color: var(--primary);
            overflow: hidden;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 22px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
        }

        .logo-text {
            font-weight: 900;
            font-size: 22px;
            letter-spacing: -1px;
            white-space: nowrap;
            transition: var(--transition);
        }

        .sidebar.collapsed .logo-text {
            opacity: 0;
            visibility: hidden;
            width: 0;
            transform: translateX(-10px);
        }

        .nav-group { margin-bottom: 32px; }
        
        .nav-label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 12px;
            padding-left: 14px;
            transition: var(--transition);
            opacity: 0.6;
        }

        .sidebar.collapsed .nav-label {
            opacity: 0;
            visibility: hidden;
            height: 0;
            margin: 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
            transition: var(--transition);
            position: relative;
        }

        .nav-item i {
            width: 22px;
            text-align: center;
            font-size: 19px;
            transition: var(--transition);
        }

        .nav-item:hover {
            color: var(--primary);
            background: var(--surface-hover);
            padding-left: 20px;
        }

        .nav-item:active, .btn:active, .btn-quick-create:active {
            transform: scale(0.97); /* Bouncy micro-interaction */
        }

        .nav-item.active {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
        }

        .nav-item.active i { color: var(--white); }
        .nav-item.active:hover { padding-left: 16px; transform: none; }

        .sidebar.collapsed .nav-item {
            justify-content: center;
            padding: 14px;
        }

        .sidebar.collapsed .nav-item span {
            display: none;
        }

        .sidebar.collapsed .nav-item:hover {
            padding-left: 14px;
            background: var(--primary-light);
        }

        /* Tooltip */
        .sidebar.collapsed .nav-item:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            margin-left: 20px;
            padding: 8px 14px;
            background: #111827;
            color: white;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            z-index: 1001;
            box-shadow: var(--shadow-lg);
            pointer-events: none;
        }

        /* Main Content wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-expanded);
            transition: var(--transition);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-wrapper.shifted {
            margin-left: var(--sidebar-collapsed);
        }

        /* Top Bar Styling */
        .topbar {
            height: 80px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            position: sticky;
            top: 0;
            z-index: 900;
            transition: var(--transition);
        }

        :root[data-theme="dark"] .topbar {
            background: rgba(30, 41, 59, 0.75);
        }

        .topbar-left { display: flex; align-items: center; gap: 24px; flex: 1; }

        .menu-toggle {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .menu-toggle:hover {
            color: var(--primary);
            border-color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .search-bar {
            background: rgba(255, 255, 255, 0.5); /* Glass effect */
            border-radius: 99px; /* Pill shape */
            width: 100%;
            max-width: 440px;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--border);
            transition: var(--transition);
        }
        
        :root[data-theme="dark"] .search-bar {
            background: rgba(0, 0, 0, 0.15); /* Sleek dark glass */
        }

        .search-bar:focus-within {
            background: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light), 0 4px 12px rgba(0,0,0,0.05);
            transform: translateY(-1px);
        }

        .search-bar input {
            background: transparent;
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }
        
        .search-shortcut {
            background: var(--surface-hover);
            border: 1px solid var(--border);
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        .topbar-right { display: flex; align-items: center; gap: 16px; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 11px 22px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
            text-decoration: none;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
            border-radius: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: #ffffff; /* Explicitly white for dark mode combat */
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(46, 125, 50, 0.3);
        }

        .btn-outline {
            background: var(--surface);
            border-color: var(--border);
            color: var(--text-main);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--surface-hover);
        }

        /* Cards Styling */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
            border-color: rgba(46, 125, 50, 0.15);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            transition: var(--transition);
        }

        .stat-card:hover .stat-icon {
            background: var(--primary);
            color: var(--white);
            transform: scale(1.1) rotate(5deg);
        }

        .stat-info .label {
            font-size: 12px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 4px;
        }

        .stat-info .value {
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: var(--text-main);
        }

        .trend {
            font-size: 12px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: 8px;
        }

        .trend-up { color: var(--success); }
        .trend-down { color: var(--danger); }

        /* Tables and Extras */
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th {
            background: var(--surface-hover);
            padding: 16px 24px;
            text-align: left;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        td { padding: 18px 24px; border-bottom: 1px solid var(--border); font-size: 14px; font-weight: 600; color: var(--text-main); }
        tr:hover td { background: var(--surface-hover); }

        .badge {
            padding: 6px 12px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .badge-success { background: rgba(16, 185, 129, 0.15); color: #10B981; }
        .badge-warning { background: rgba(245, 158, 11, 0.15); color: #F59E0B; }
        .badge-danger { background: rgba(239, 68, 68, 0.15); color: #EF4444; }
        .badge-info { background: rgba(56, 184, 253, 0.15); color: #38bdf8; }

        /* Skeleton Loading */
        .skeleton {
            background: linear-gradient(90deg, var(--surface-hover) 25%, var(--border) 50%, var(--surface-hover) 75%);
            background-size: 200% 100%;
            animation: loadingSkeleton 1.5s infinite;
            border-radius: 8px;
            color: transparent !important;
        }
        @keyframes loadingSkeleton { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

        /* Realtime Liveness Indicator */
        .live-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            color: var(--success);
            padding: 6px 12px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 99px;
        }
        .live-dot {
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            animation: pulse-green 2s infinite;
        }
        @keyframes pulse-green {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Breadcrumbs */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 24px;
        }
        .breadcrumb a { color: var(--text-muted); text-decoration: none; transition: var(--transition); }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb span { color: var(--text-main); font-weight: 700; }
        .breadcrumb i { font-size: 10px; opacity: 0.5; }

        /* Command Palette Modal */
        .cmd-palette-overlay {
            position: fixed; top: 0; left: 0; w-full; height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: flex-start;
            padding-top: 10vh;
            opacity: 0;
            width: 100%;
            transition: opacity 0.2s ease;
        }
        .cmd-palette-box {
            background: var(--surface);
            width: 100%;
            max-width: 600px;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-premium);
            overflow: hidden;
            transform: scale(0.95);
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--border);
        }
        .cmd-palette-overlay.active { display: flex; opacity: 1; }
        .cmd-palette-overlay.active .cmd-palette-box { transform: scale(1); }
        .cmd-input { width: 100%; padding: 20px 24px; font-size: 18px; border: none; outline: none; background: transparent; color: var(--text-main); border-bottom: 1px solid var(--border); font-weight: 600; }
        .cmd-list { max-height: 350px; overflow-y: auto; padding: 12px; }
        .cmd-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: var(--radius-md); font-weight: 600; color: var(--text-main); text-decoration: none; transition: var(--transition); }
        .cmd-item.selected, .cmd-item:hover { background: var(--primary); color: white; }
        .cmd-item .cmd-icon { width: 32px; height: 32px; background: var(--surface-hover); color: var(--text-muted); border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .cmd-item.selected .cmd-icon, .cmd-item:hover .cmd-icon { background: rgba(255,255,255,0.2); color: white; }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            bottom: 32px;
            right: 32px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .toast {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 16px 20px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 700;
            font-size: 14px;
            transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            max-width: 400px;
        }
        .toast.show { transform: translateX(0); }
        .toast-success i { color: var(--success); font-size: 20px; }
        .toast-error i { color: var(--danger); font-size: 20px; }

        /* Custom Topbar UI actions */
        .topbar-right { display: flex; align-items: center; gap: 12px; }

        .icon-action-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--surface);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            position: relative;
            transition: var(--transition);
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }
        .icon-action-btn:hover { background: var(--surface-hover); color: var(--primary); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(46,125,50,0.1); }
        .notif-dot { position: absolute; top: 10px; right: 12px; width: 10px; height: 10px; background: var(--danger); border: 2px solid var(--surface); border-radius: 50%; }
        
        .user-pill {
            display: flex; align-items: center; gap: 10px;
            padding: 4px 14px 4px 4px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 99px;
            cursor: pointer; transition: var(--transition);
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
            height: 44px; /* Force uniform height with icons */
        }
        .user-pill:hover { background: var(--surface-hover); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .user-pill-avatar {
            width: 34px; height: 34px;
            border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%); color: white;
            display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;
        }

        /* Notification Drawer */
        .drawer-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100vh;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }
        .drawer-overlay.active { opacity: 1; visibility: visible; }
        .drawer-panel {
            position: fixed;
            top: 0; right: -400px;
            width: 400px; height: 100vh;
            background: var(--surface);
            box-shadow: -10px 0 30px rgba(0,0,0,0.1);
            z-index: 10001;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }
        .drawer-panel.active { transform: translateX(-400px); }
        .drawer-header {
            padding: 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .drawer-content {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }
        .notif-card {
            padding: 16px;
            border-radius: 16px;
            background: var(--surface-hover);
            margin-bottom: 16px;
            display: flex;
            gap: 16px;
            transition: var(--transition);
            border: 1px solid transparent;
        }
        .notif-card:hover { border-color: var(--border); background: var(--surface); box-shadow: var(--shadow-sm); }
        .notif-card-icon {
            width: 40px; height: 40px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 18px;
        }
        .notif-content h4 { font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
        .notif-content p { font-size: 13px; color: var(--text-muted); line-height: 1.4; margin-bottom: 8px; }
        .notif-content span { font-size: 11px; font-weight: 700; color: var(--text-muted); opacity: 0.7; }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 6px 6px 14px;
            background: #F3F4F6;
            border-radius: 16px;
            cursor: pointer;
            transition: var(--transition);
        }
        .user-profile:hover { background: var(--white); box-shadow: var(--shadow-sm); }
        .user-avatar { width: 32px; height: 32px; background: var(--primary); color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; }

        .btn-quick-create {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
        }
        .btn-quick-create:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(46, 125, 50, 0.25);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 10px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            width: 220px;
            display: none;
            flex-direction: column;
            padding: 8px;
            z-index: 1000;
        }

        .dropdown-item {
            padding: 10px 14px;
            border-radius: var(--radius-md);
            color: var(--text-main);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
            color: var(--text-muted);
        }

        .dropdown-item:hover {
            background: var(--bg);
            color: var(--primary);
        }

        .dropdown-item:hover i {
            color: var(--primary);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar:not(.mobile-show) { width: var(--sidebar-collapsed); }
            .sidebar:not(.mobile-show) .logo-text, .sidebar:not(.mobile-show) .nav-label, .sidebar:not(.mobile-show) .nav-item span { display: none; }
            .sidebar:not(.mobile-show) .branch-text-info { display: none !important; }
            .sidebar:not(.mobile-show) .user-profile { justify-content: center !important; padding: 10px !important; }
            .sidebar:not(.mobile-show) .sidebar-header, .sidebar:not(.mobile-show) .sidebar-menu { padding-left: 14px; padding-right: 14px; }
            .main-wrapper { margin-left: var(--sidebar-collapsed); }
        }
        @media (max-width: 768px) {
            .sidebar { left: -100%; width: 260px !important; }
            .sidebar.mobile-show { left: 0; box-shadow: 20px 0 60px rgba(0,0,0,0.15); }
            .main-wrapper { margin-left: 0 !important; }
        }

        /* --- MICRO-ANIMATIONS & FLAIR --- */
        
        /* 1. Page Entrance Fade & Slide Up */
        @keyframes slideUpFade {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .main-wrapper > main > * {
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        /* 2. Staggered Delays for Grid Elements */
        .main-wrapper > main > *:nth-child(1) { animation-delay: 0.1s; }
        .main-wrapper > main > *:nth-child(2) { animation-delay: 0.2s; }
        .main-wrapper > main > *:nth-child(3) { animation-delay: 0.3s; }
        .main-wrapper > main > *:nth-child(4) { animation-delay: 0.4s; }
        .main-wrapper > main > *:nth-child(5) { animation-delay: 0.5s; }

        /* 3. Smooth Dropdown Entrance */
        @keyframes dropIn {
            0% { opacity: 0; transform: translateY(-10px) scale(0.95); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        
        .dropdown-menu {
            transform-origin: top center;
            animation: dropIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* 4. Interactive Pulse on Hover */
        .btn-primary:hover, .logo-icon:hover {
            animation: softPulse 1.5s infinite;
        }

        @keyframes softPulse {
            0% { box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2); }
            50% { box-shadow: 0 4px 25px rgba(46, 125, 50, 0.4); transform: translateY(-2px) scale(1.02); }
            100% { box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2); }
        }

        /* --- DYNAMIC PREVIEW TOOLTIPS --- */
        .nav-item[data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            background: rgba(15, 23, 42, 0.95);
            color: #fff;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
            letter-spacing: 0.5px;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 9999;
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }
        :root[data-theme="dark"] .nav-item[data-tooltip]::after {
            background: rgba(220, 224, 228, 0.95); color: #111; border-color: rgba(0,0,0,0.2);
        }
        
        /* Tooltip: Sidebar (Default & Collapsed) */
        html:not([data-layout="floating"]):not([data-layout="navbar"]) .nav-item[data-tooltip]::after {
            left: calc(100% + 15px); top: 50%; transform: translateY(-50%) translateX(-10px);
        }
        html:not([data-layout="floating"]):not([data-layout="navbar"]) .sidebar.collapsed .nav-item[data-tooltip]:hover::after {
            opacity: 1; visibility: visible; transform: translateY(-50%) translateX(0);
        }
        /* Show tooltip only when collapsed or specifically requested in default sidebar */
        html:not([data-layout="floating"]):not([data-layout="navbar"]) .sidebar:not(.collapsed) .nav-item[data-tooltip]:hover::after {
            opacity: 1; visibility: visible; transform: translateY(-50%) translateX(0);
        }

        /* Tooltip: Floating Dock */
        html[data-layout="floating"] .nav-item[data-tooltip]::after {
            left: 50%; top: auto; bottom: calc(100% + 15px); transform: translateX(-50%) translateY(10px);
        }
        html[data-layout="floating"] .nav-item[data-tooltip]:hover::after {
            opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0);
        }

        /* Tooltip: Top Navbar */
        html[data-layout="navbar"] .nav-item[data-tooltip]::after {
            left: 50%; top: calc(100% + 15px); bottom: auto; transform: translateX(-50%) translateY(-10px);
            /* Navbar already has text, but let's show an extra neat tooltip as requested */
            font-size: 10px; padding: 6px 12px;
        }
        html[data-layout="navbar"] .nav-item[data-tooltip]:hover::after {
            opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0);
        }

        /* --- LAYOUT SWITCHING LOGIC --- */
        
        /* 1. Layout: Floating Bottom Dock */
        html[data-layout="floating"] .sidebar {
            position: fixed; top: auto; bottom: 32px; left: 50%; transform: translateX(-50%);
            width: max-content !important; height: auto; min-height: 56px;
            flex-direction: row; border-radius: 999px; background: rgba(255,255,255,0.7);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15); border: 1px solid rgba(255,255,255,0.4);
            padding: 8px 16px; align-items: center; z-index: 1000;
            backdrop-filter: blur(25px);
        }
        html[data-theme="dark"][data-layout="floating"] .sidebar {
            background: rgba(10, 12, 14, 0.75); border-color: rgba(255,255,255,0.06);
            box-shadow: 0 20px 50px rgba(0,0,0,0.8), inset 0 1px 0 rgba(255,255,255,0.05);
        }
        html[data-layout="floating"] .sidebar-header { display: none; }
        html[data-layout="floating"] .branch-selector { display: none; }
        html[data-layout="floating"] .sidebar-menu { 
            padding: 0; flex-direction: row; align-items: center; justify-content: center; overflow: visible;
            gap: 8px; height: 100%;
        }
        html[data-layout="floating"] .nav-group { margin: 0; display: flex; flex-direction: row; gap: 8px; align-items: center; }
        html[data-layout="floating"] .nav-label { display: none; }
        html[data-layout="floating"] .nav-item { 
            margin: 0 !important; padding: 0 !important; width: 44px; height: 44px; justify-content: center;
            border-radius: 50%; white-space: nowrap; position: relative;
        }
        html[data-layout="floating"] .nav-item span { display: none; }
        html[data-layout="floating"] .nav-item i { margin: 0; font-size: 18px; text-align: center; }
        html[data-layout="floating"] .nav-item:hover { transform: translateY(-8px) scale(1.1); background: var(--surface-hover); color: var(--primary); }
        html[data-layout="floating"] .nav-item.active { background: var(--primary); color: white; box-shadow: 0 8px 20px rgba(46,125,50,0.3); transform: translateY(-4px); }
        html[data-layout="floating"] .main-wrapper { margin-left: 0 !important; }
        html[data-layout="floating"] main { padding-bottom: 120px !important; }
        html[data-layout="floating"] #menu-toggle { display: none; }
        html[data-layout="floating"] .topbar-logo { display: flex !important; margin-left: 12px; }
        html[data-layout="floating"] #layout-menu { bottom: 100% !important; left: 50% !important; transform: translateX(-50%); top: auto !important; margin-bottom: 16px; }

        /* 2. Layout: Top Navbar */
        html[data-layout="navbar"] .sidebar {
            position: fixed; top: 80px; left: 0; width: 100% !important; height: 64px; 
            flex-direction: row; border-right: none; border-bottom: 1px solid var(--border); 
            z-index: 899; background: var(--surface); padding: 0 40px; box-shadow: var(--shadow-sm);
        }
        html[data-layout="navbar"] .sidebar-header { display: none; }
        html[data-layout="navbar"] .sidebar-menu { 
            padding: 0; flex-direction: row; overflow-x: auto; overflow-y: hidden;
            align-items: center; justify-content: flex-start; gap: 8px;
        }
        html[data-layout="navbar"] .nav-group { margin: 0; display: flex; flex-direction: row; gap: 8px; }
        html[data-layout="navbar"] .nav-label { display: none; }
        html[data-layout="navbar"] .nav-item { margin: 0 !important; padding: 10px 16px; border-radius: 99px; white-space: nowrap; }
        html[data-layout="navbar"] .nav-item:hover { transform: none; padding-left: 16px; background: var(--surface-hover); }
        html[data-layout="navbar"] .nav-item.active { padding-left: 16px; }
        html[data-layout="navbar"] .main-wrapper { margin-left: 0 !important; }
        html[data-layout="navbar"] .topbar-logo { display: flex !important; }
        html[data-layout="navbar"] #menu-toggle { display: none !important; }
        html[data-layout="navbar"] main { padding-top: 100px !important; }
        html[data-layout="navbar"] #layout-menu { top: 100% !important; bottom: auto !important; }

    </style>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
                <div class="logo-icon"><i class="fas fa-leaf" style="color: var(--white);"></i></div>
                <div class="logo-text">MariMatcha</div>
            </a>
            
            <div class="branch-selector" style="position: relative; margin-top: 24px;">
                @php
                    $branches = \App\Models\Branch::where('is_active', true)->get();
                    $activeBranch = $branches->firstWhere('is_main', true) ?? $branches->first() ?? (object)['name' => 'Pusat (Jkt)'];
                @endphp
                <div class="user-profile" style="background: var(--surface-hover); padding: 10px; border-radius: 14px; gap: 14px; margin-left: 0; justify-content: space-between;" onclick="document.getElementById('branchMenu').style.display = document.getElementById('branchMenu').style.display === 'flex' ? 'none' : 'flex'">
                    <div class="flex items-center gap-12">
                        <div style="width: 32px; height: 32px; background: var(--primary-light); color: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-store"></i>
                        </div>
                        <div style="display: flex; flex-direction: column;" class="branch-text-info">
                            <span style="font-size: 10px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">Cabang Aktif</span>
                            <span style="font-size: 13px; font-weight: 700; color: var(--text-main); white-space: nowrap;">{{ $activeBranch->name }}</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down branch-text-info" style="font-size: 12px; color: var(--text-muted);"></i>
                </div>
                
                <div class="dropdown-menu" id="branchMenu" style="width: 100%; top: calc(100% + 8px); left: 0; border: 1px solid var(--border);">
                    @forelse($branches as $b)
                    <a href="#" class="dropdown-item" {!! $b->id == ($activeBranch->id ?? null) ? 'style="background: var(--primary-light); color: var(--primary);"' : '' !!}>
                        <i class="fas {{ $b->is_main ? 'fa-store' : 'fa-store-alt' }}" {!! $b->id == ($activeBranch->id ?? null) ? 'style="color: var(--primary);"' : '' !!}></i> 
                        <span {!! $b->id == ($activeBranch->id ?? null) ? 'style="color: var(--primary);"' : '' !!}>{{ $b->name }}</span>
                    </a>
                    @empty
                    <a href="#" class="dropdown-item" style="background: var(--primary-light); color: var(--primary);"><i class="fas fa-store" style="color: var(--primary);"></i> <span style="color: var(--primary);">Pusat (Jkt)</span></a>
                    @endforelse
                    
                    <hr style="border: 0; border-top: 1px solid var(--border); margin: 6px 0;">
                    <a href="{{ route('admin.branches.index') }}" class="dropdown-item"><i class="fas fa-plus-circle"></i> Kelola Cabang</a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="nav-group">
                <div class="nav-label">Main Analytics</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" data-tooltip="Dashboard">
                <i class="fas fa-chart-line"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" data-tooltip="Orders">
                <i class="fas fa-shopping-bag"></i> <span>Daftar Pesanan</span>
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Katalog & Stok</div>
            <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" data-tooltip="Products">
                <i class="fas fa-box"></i> <span>Semua Produk</span>
            </a>
            <a href="{{ route('admin.stocks.index') }}" class="nav-item {{ request()->routeIs('admin.stocks.*') ? 'active' : '' }}" data-tooltip="Inventory">
                <i class="fas fa-warehouse"></i> <span>Manajemen Stok</span>
            </a>
            <a href="{{ route('admin.promos.index') }}" class="nav-item {{ request()->routeIs('admin.promos.*') ? 'active' : '' }}" data-tooltip="Promotions">
                <i class="fas fa-tags"></i> <span>Promo & Kupon</span>
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Procurement</div>
            <a href="{{ route('admin.suppliers.index') }}" class="nav-item {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}" data-tooltip="Suppliers">
                <i class="fas fa-truck-fast"></i> <span>Mitra Supplier</span>
            </a>
            <a href="{{ route('admin.purchase-orders.index') }}" class="nav-item {{ request()->routeIs('admin.purchase-orders.*') ? 'active' : '' }}" data-tooltip="Purchase Orders">
                <i class="fas fa-file-contract"></i> <span>Purchase Orders</span>
            </a>
            <a href="{{ route('admin.goods-receipts.index') }}" class="nav-item {{ request()->routeIs('admin.goods-receipts.*') ? 'active' : '' }}" data-tooltip="Receipts">
                <i class="fas fa-file-on-box"></i> <span>Penerimaan Barang</span>
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Customer Relations</div>
            <a href="{{ route('admin.customers.index') }}" class="nav-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" data-tooltip="Customers">
                <i class="fas fa-users"></i> <span>Database Pelanggan</span>
            </a>
        </div>

        <div class="nav-group" style="margin-top: auto;">
            <div class="nav-label">Konfigurasi</div>
            <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" data-tooltip="Reports">
                <i class="fas fa-file-chart-pie"></i> <span>Laporan Analytics</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" data-tooltip="Settings">
                <i class="fas fa-cog"></i> <span>Pengaturan Sistem</span>
            </a>
            <div class="nav-item" id="theme-toggle" style="cursor: pointer; margin-top: 12px;" data-tooltip="Tema Warna">
                <i class="fas fa-moon"></i> <span>Ubah Tema</span>
            </div>
            
            <div style="position: relative;" id="layout-toggle-item">
                <div class="nav-item" id="layout-toggle-btn" style="cursor: pointer; margin-top: 4px;" data-tooltip="Ubah Layout">
                    <i class="fas fa-layer-group"></i> <span>Ubah Layout</span>
                </div>
                <!-- Layout Menu popup -->
                <div class="dropdown-menu" id="layout-menu" style="top: auto; bottom: 100%; right: auto; left: 10px; width: 220px; box-shadow: var(--shadow-premium);">
                    <div style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">Pilih Tampilan</div>
                    <a href="#" class="dropdown-item layout-option" data-val="sidebar"><i class="fas fa-columns" style="width: 20px;"></i> Sidebar Kiri (Default)</a>
                    <a href="#" class="dropdown-item layout-option" data-val="navbar"><i class="fas fa-window-maximize" style="width: 20px;"></i> Atas (Navbar)</a>
                    <a href="#" class="dropdown-item layout-option" data-val="floating"><i class="fas fa-arrows-alt-v" style="width: 20px;"></i> Bawah (Floating Desktop)</a>
                </div>
            </div>
        </div>
        </div>
    </aside>

    <div class="main-wrapper" id="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <a href="{{ route('admin.dashboard') }}" class="topbar-logo" style="display:none; align-items:center; gap:12px; margin-right:24px; text-decoration:none; color:var(--primary); font-weight:900; font-size:20px;">
                    <div class="logo-icon" style="width:38px; height:38px; border-radius:10px; font-size:18px;"><i class="fas fa-leaf" style="color:white;"></i></div>
                    <span style="letter-spacing: -0.5px;">MariMatcha</span>
                </a>
                <button class="menu-toggle" id="menu-toggle">
                    <i class="fas fa-bars-staggered"></i>
                </button>
                <div class="search-bar" onclick="openCmdPalette()">
                    <i class="fas fa-search text-muted" style="font-size: 16px;"></i>
                    <input type="text" placeholder="Cari order, produk..." readonly style="cursor: pointer;">
                    <div class="search-shortcut">Ctrl K</div>
                </div>
            </div>

            <div class="topbar-right">
                <div class="live-indicator tooltip" data-tooltip="Sistem tersambung & sinkron" style="background: var(--surface); border: 1px solid var(--border); height: 44px; border-radius: 99px; font-weight: 800; padding: 0 16px;">
                    <div class="live-dot"></div>
                    <span style="color: var(--text-main);">Data Sync</span>
                </div>
                
                <button class="btn btn-primary" onclick="openCmdPalette()" style="height: 44px; border-radius: 99px; font-size: 13px; letter-spacing: 0.3px; padding: 0 24px;">
                    <i class="fas fa-plus"></i> Quick Action
                </button>
                
                <!-- Layout Menu in Topbar -->
                <div class="icon-action-btn tooltip" id="toplayout-toggle-btn" data-tooltip="Tampilan Layar">
                    <i class="fas fa-layer-group text-muted"></i>
                    <div class="dropdown-menu" id="toplayout-menu" style="width: 240px; right: 0; left: auto; top: calc(100% + 12px);">
                        <div style="padding: 10px 14px; font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">Tampilan Admin</div>
                        <a href="#" class="dropdown-item layout-option" data-val="sidebar"><i class="fas fa-columns" style="width:20px;"></i> Sidebar Kiri </a>
                        <a href="#" class="dropdown-item layout-option" data-val="navbar"><i class="fas fa-window-maximize" style="width:20px;"></i> Navigasi Atas </a>
                        <a href="#" class="dropdown-item layout-option" data-val="floating"><i class="fas fa-clone" style="width:20px;"></i> Dock Melayang Bawah </a>
                    </div>
                </div>

                <div class="icon-action-btn tooltip" id="openNotificationDrawer" data-tooltip="Notifikasi">
                    <i class="fas fa-bell"></i>
                    <div class="notif-dot"></div>
                </div>

                <div class="user-pill tooltip" id="user-menu-btn" data-tooltip="Akun & Setting">
                    <div class="user-pill-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    <span class="user-name" style="font-size: 13px; font-weight: 700; color: var(--text-main);">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <i class="fas fa-chevron-down text-muted" style="font-size: 10px;"></i>
                    
                    <div class="dropdown-menu" id="user-menu">
                        <a href="{{ route('admin.settings.index') }}" class="dropdown-item"><i class="fas fa-id-card"></i> Profile & Akun</a>
                        <a href="{{ route('admin.settings.index') }}" class="dropdown-item"><i class="fas fa-user-shield"></i> Pengaturan Sistem</a>
                        <hr style="border: none; border-top: 1px solid var(--border); margin: 6px 0;">
                        <form action="{{ route('shop.logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item w-full text-left" style="background:none; border:none; width:100%; cursor:pointer; color: var(--danger);">
                                <i class="fas fa-power-off"></i> Keluar Sesi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main style="padding: 40px 40px 60px 40px;">
            <!-- Removed standard alert cards, we will render toasts via JS -->
            <div style="display: none;" id="session-success">{{ session('success') }}</div>
            <div style="display: none;" id="session-error">{{ session('error') }}</div>

            @yield('content')
        </main>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- Command Palette -->
    <div class="cmd-palette-overlay" id="cmd-palette">
        <div class="cmd-palette-box">
            <input type="text" class="cmd-input" id="cmd-input" placeholder="Cari apapun di MariMatcha..." autocomplete="off">
            <div class="cmd-list" id="cmd-list">
                <div class="text-xs text-muted mb-12 uppercase font-black" style="padding: 0 16px;">Saran Aksi Cepat</div>
                <a href="{{ route('admin.products.create') }}" class="cmd-item">
                    <div class="cmd-icon"><i class="fas fa-box-open"></i></div>
                    <div>Tambah Produk Baru</div>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="cmd-item">
                    <div class="cmd-icon"><i class="fas fa-shopping-bag"></i></div>
                    <div>Lihat Semua Pesanan</div>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="cmd-item">
                    <div class="cmd-icon"><i class="fas fa-cog"></i></div>
                    <div>Pengaturan Sistem</div>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="cmd-item">
                    <div class="cmd-icon"><i class="fas fa-file-chart-pie"></i></div>
                    <div>Cetak Laporan Penjualan</div>
                </a>
            </div>
        </div>
    </div>

    <!-- Notification Drawer HTML -->
    <div class="drawer-overlay" id="notificationOverlay"></div>
    <div class="drawer-panel" id="notificationDrawer">
        <div class="drawer-header">
            <h3 style="font-size: 18px; font-weight: 800; display:flex; align-items:center; gap:8px;">
                <i class="fas fa-bell text-primary"></i> Notifikasi 
                <span class="badge badge-danger" style="font-size: 10px;">2 BARU</span>
            </h3>
            <button id="closeNotificationDrawer" style="background:none; border:none; cursor:pointer; font-size:18px; color:var(--text-muted);"><i class="fas fa-times"></i></button>
        </div>
        <div class="drawer-content">
            <div class="notif-card" style="border-left: 4px solid var(--danger);">
                <div class="notif-card-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);"><i class="fas fa-box-open"></i></div>
                <div class="notif-content">
                    <h4>Stok Menipis (Pusat Jkt)</h4>
                    <p>Produk <b>Ceremonial Grade Matcha</b> tersisa 2 Unit di gudang utama.</p>
                    <span class="flex items-center gap-4"><i class="far fa-clock"></i> Baru Saja</span>
                </div>
            </div>

            <div class="notif-card" style="border-left: 4px solid var(--primary);">
                <div class="notif-card-icon" style="background: rgba(46, 125, 50, 0.1); color: var(--primary);"><i class="fas fa-shopping-bag"></i></div>
                <div class="notif-content">
                    <h4>Pesanan Baru Masuk</h4>
                    <p>Order <b>#ORD-9921</b> senilai Rp 150.000 menunggu konfirmasi pembayaran.</p>
                    <span class="flex items-center gap-4"><i class="far fa-clock"></i> 5 Menit Lalu</span>
                </div>
            </div>

            <div class="notif-card">
                <div class="notif-card-icon" style="background: rgba(107, 114, 128, 0.1); color: var(--text-muted);"><i class="fas fa-check-circle"></i></div>
                <div class="notif-content">
                    <h4 style="color: var(--text-muted);">Laporan Harian Siap</h4>
                    <p>Ringkasan performa cabang kemarin telah selesai di-generate oleh sistem.</p>
                    <span class="flex items-center gap-4"><i class="far fa-clock"></i> 8 Jam Lalu</span>
                </div>
            </div>
        </div>
        <div style="padding: 16px; border-top: 1px solid var(--border);">
            <button class="btn btn-outline" style="width: 100%;"><i class="fas fa-check-double"></i> Tandai Semua Dibaca</button>
        </div>
    </div>

    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const mainWrapper = document.getElementById('main-wrapper');
        const menuToggle = document.getElementById('menu-toggle');

        menuToggle.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-show');
            } else {
                sidebar.classList.toggle('collapsed');
                mainWrapper.classList.toggle('shifted');
            }
        });

        // Theme Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const htmlRoot = document.documentElement;
        
        // Load saved theme & Layout
        const savedTheme = localStorage.getItem('marimatcha-theme') || 'light';
        const savedLayout = localStorage.getItem('marimatcha-layout') || 'sidebar';

        if (savedTheme === 'dark') {
            htmlRoot.setAttribute('data-theme', 'dark');
            if(themeToggle) themeToggle.querySelector('i').className = 'fas fa-sun';
        }
        
        if (savedLayout !== 'sidebar') {
            htmlRoot.setAttribute('data-layout', savedLayout);
        }

        themeToggle.addEventListener('click', () => {
            const currentTheme = htmlRoot.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                htmlRoot.removeAttribute('data-theme');
                localStorage.setItem('marimatcha-theme', 'light');
                themeToggle.querySelector('i').className = 'fas fa-moon';
                showToast('Tema terang aktif ✨', 'success');
            } else {
                htmlRoot.setAttribute('data-theme', 'dark');
                localStorage.setItem('marimatcha-theme', 'dark');
                themeToggle.querySelector('i').className = 'fas fa-sun';
                showToast('Tema gelap aktif 🌙', 'success');
            }
            
            // Re-render chart if function exists globally (can be handled in dashboard)
            if (typeof window.updateChartTheme === 'function') {
                window.updateChartTheme(currentTheme === 'dark' ? 'light' : 'dark');
            }
        });

        // Layout Toggle
        setupDropdown('layout-toggle-btn', 'layout-menu');
        setupDropdown('toplayout-toggle-btn', 'toplayout-menu');
        
        document.querySelectorAll('.layout-option').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const val = e.currentTarget.getAttribute('data-val');
                htmlRoot.setAttribute('data-layout', val);
                localStorage.setItem('marimatcha-layout', val);
                document.getElementById('layout-menu').style.display = 'none';
                document.getElementById('toplayout-menu').style.display = 'none';
                showToast('Layout berhasil diubah 🎨', 'success');
                
                // Jump animation for sidebar if floating mode
                if(val === 'floating' && window.innerWidth > 768) {
                    const sb = document.getElementById('sidebar');
                    sb.style.transform = 'translateX(-50%) translateY(20px)';
                    setTimeout(() => sb.style.transform = 'translateX(-50%) translateY(0)', 300);
                }

                // Add tiny timeout to realign chart if it exists
                setTimeout(() => {
                    if (typeof window.updateChartTheme === 'function') { window.updateChartTheme(); }
                }, 300);
            });
        });

        // Dropdowns
        function setupDropdown(btnId, menuId) {
            const btn = document.getElementById(btnId);
            const menu = document.getElementById(menuId);
            if(btn && menu) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = menu.style.display === 'flex';
                    document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
                    menu.style.display = isOpen ? 'none' : 'flex';
                });
            }
        }

        setupDropdown('quick-create-btn', 'quick-create-menu');
        setupDropdown('user-menu-btn', 'user-menu');

        document.addEventListener('click', () => {
            document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('mobile-show');
            }
        });

        sidebar.addEventListener('click', (e) => e.stopPropagation());

        // Command Palette Logic
        const cmdPalette = document.getElementById('cmd-palette');
        const cmdInput = document.getElementById('cmd-input');
        
        function openCmdPalette() {
            cmdPalette.classList.add('active');
            setTimeout(() => cmdInput.focus(), 100);
        }

        function closeCmdPalette() {
            cmdPalette.classList.remove('active');
            cmdInput.value = '';
        }

        cmdPalette.addEventListener('click', (e) => {
            if(e.target === cmdPalette) closeCmdPalette();
        });

        // --- Notification Drawer Logic ---
        const notifDrawer = document.getElementById('notificationDrawer');
        const notifOverlay = document.getElementById('notificationOverlay');
        const notifOpenBtn = document.getElementById('openNotificationDrawer');
        const notifCloseBtn = document.getElementById('closeNotificationDrawer');

        function toggleDrawer() {
            notifDrawer.classList.toggle('active');
            notifOverlay.classList.toggle('active');
        }

        notifOpenBtn.addEventListener('click', toggleDrawer);
        notifCloseBtn.addEventListener('click', toggleDrawer);
        notifOverlay.addEventListener('click', toggleDrawer);

        // Keydown shortcuts
        document.addEventListener('keydown', (e) => {
            // Command Palette Toggle (Ctrl+K or Cmd+K)
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                cmdPalette.classList.contains('active') ? closeCmdPalette() : openCmdPalette();
            }
            
            // Escape to close active modales
            if (e.key === 'Escape') {
                if(cmdPalette.classList.contains('active')) closeCmdPalette();
                if(notifDrawer.classList.contains('active')) toggleDrawer();
            }
        });

        cmdInput.addEventListener('keydown', (e) => {
            const items = document.querySelectorAll('.cmd-item');
            if (e.key === 'Enter' && items.length > 0) {
                window.location.href = items[0].getAttribute('href');
            }
        });

        // Toast Notification System
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            toast.innerHTML = `<i class="fas ${icon}"></i> <div>${message}</div>`;
            
            container.appendChild(toast);
            
            // Animate in
            setTimeout(() => toast.classList.add('show'), 100);
            
            // Auto dismiss
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }, 3500);
        }

        // Fire toast for session flashes
        const succMsg = document.getElementById('session-success').innerText.trim();
        const errMsg = document.getElementById('session-error').innerText.trim();
        if(succMsg) showToast(succMsg, 'success');
        if(errMsg) showToast(errMsg, 'error');
    </script>
    @stack('scripts')
</body>
</html>