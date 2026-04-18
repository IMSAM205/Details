<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus HRM - @yield('title', 'Dashboard')</title>
    <!-- Modern Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Ionicons for modern minimal icons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --gradient-1: #667eea;
            --gradient-2: #764ba2;
            --sidebar-width: 280px;
            --header-height: 80px;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --bg-color: #f3f4f6;
            --glass-bg: rgba(255, 255, 255, 0.82);
            --glass-border: rgba(255, 255, 255, 0.5);
            --glass-shadow: 0 10px 40px -10px rgba(31, 38, 135, 0.1);
            --transition-smooth: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --section-gap: 2.5rem;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
            background-attachment: fixed;
        }

        /* Layout Structure */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            transition: var(--transition-smooth);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary);
            gap: 0.5rem;
        }

        .sidebar-menu {
            padding: 1.5rem 1rem;
            flex: 1;
            overflow-y: auto;
        }

        .menu-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 0.75rem;
            padding-left: 0.5rem;
            font-weight: 600;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 0.5rem;
            transition: var(--transition-smooth);
            font-weight: 500;
            gap: 0.75rem;
        }

        .menu-item ion-icon {
            font-size: 1.25rem;
            color: var(--text-muted);
            transition: var(--transition-smooth);
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.9);
            color: var(--primary);
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            transform: translateX(4px);
        }

        .menu-item:hover ion-icon, .menu-item.active ion-icon {
            color: var(--primary);
        }

        /* Main Content Wrapper */
        .main-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: var(--transition-smooth);
        }

        /* Top Header */
        .top-header {
            height: var(--header-height);
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .header-search {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.5);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            width: 300px;
        }

        .header-search input {
            border: none;
            background: transparent;
            outline: none;
            margin-left: 0.5rem;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .icon-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-muted);
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
            transition: var(--transition-smooth);
        }
        
        .icon-btn:hover { color: var(--primary); }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* Content Area */
        .content-area {
            padding: var(--section-gap);
            flex: 1;
        }

        /* Utility Glass Cards */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: var(--glass-shadow);
            padding: 2.25rem;
            animation: fadeIn 0.6s ease-out forwards;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: var(--section-gap);
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: #111827;
        }

        /* Standard Button */
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition-smooth);
            text-decoration: none;
            font-size: 0.875rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--gradient-2) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .btn-danger {
            background: #ef4444; color: white;
        }
        .btn-danger:hover { background: #dc2626; transform: translateY(-1px); }

        /* Standard Table Design */
        .standard-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .standard-table th {
            padding: 1.25rem 1rem;
            background: rgba(255,255,255,0.4);
            color: var(--text-muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-bottom: 2px solid var(--glass-border);
        }

        .standard-table td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid var(--glass-border);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .standard-table tbody tr:last-child td { border-bottom: none; }
        .standard-table tbody tr:hover { background: rgba(255,255,255,0.3); }

        /* Status Badges */
        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-active, .status-present, .status-paid { background: #dcfce7; color: #166534; }
        .status-inactive, .status-late, .status-pending { background: #fef9c3; color: #854d0e; }
        .status-terminated, .status-absent, .status-unpaid, .status-cancelled { background: #fee2e2; color: #991b1b; }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Metrics & Gaps */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: var(--section-gap);
        }
        
        .metric-card {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .metric-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.25rem;
            color: white;
            flex-shrink: 0;
        }
        
        .icon-blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .icon-purple { background: linear-gradient(135deg, #c471ed 0%, #f64f59 100%); }
        .icon-green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .icon-orange { background: linear-gradient(135deg, #f12711 0%, #f5af19 100%); }

        .metric-info h3 { margin: 0; font-size: 2.25rem; font-weight: 800; color: #111827; line-height: 1; }
        .metric-info p { margin: 0.5rem 0 0 0; color: var(--text-muted); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-wrapper { margin-left: 0; }
            .sidebar.show { transform: translateX(0); }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <ion-icon name="business"></ion-icon> Nexus HRM
            </div>
            <div class="sidebar-menu">
                <div class="menu-label">Performance Monitor</div>
                <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <ion-icon name="speedometer-outline"></ion-icon> Primary Dashboard
                </a>
                
                <div class="menu-label" style="margin-top: 1.5rem;">Human Capital (HRM)</div>
                <div class="sub-menu-group">
                    <a href="/employees" class="menu-item {{ request()->is('employees*') ? 'active' : '' }}">
                        <ion-icon name="people-outline"></ion-icon> Staff Directory
                    </a>
                    <a href="/employees/create" class="menu-item" style="font-size: 0.8rem; padding-left: 2.75rem; opacity: 0.8;">
                        + Onboard New Member
                    </a>
                </div>
                <a href="/departments" class="menu-item {{ request()->is('departments*') ? 'active' : '' }}">
                    <ion-icon name="business-outline"></ion-icon> Organizations
                </a>
                <a href="/roles" class="menu-item {{ request()->is('roles*') ? 'active' : '' }}">
                    <ion-icon name="ribbon-outline"></ion-icon> Designation & Pay
                </a>

                <div class="menu-label" style="margin-top: 1.5rem;">Time & Presence</div>
                <a href="/attendances" class="menu-item {{ request()->is('attendance*') ? 'active' : '' }}">
                    <ion-icon name="calendar-number-outline"></ion-icon> Presence Logs
                </a>
                <a href="/fingerprints" class="menu-item {{ request()->is('fingerprint*') ? 'active' : '' }}">
                    <ion-icon name="scan-outline"></ion-icon> Biometric Hub
                </a>

                <div class="menu-label" style="margin-top: 1.5rem;">CRM & Sales Engine</div>
                <a href="/agents" class="menu-item {{ request()->is('agents*') ? 'active' : '' }}">
                    <ion-icon name="medal-outline"></ion-icon> Field Agents
                </a>
                <a href="/clients" class="menu-item {{ request()->is('clients*') ? 'active' : '' }}">
                    <ion-icon name="wallet-outline"></ion-icon> Client Accounts
                </a>
                <a href="/data-entries" class="menu-item {{ request()->is('data-entries*') ? 'active' : '' }}">
                    <ion-icon name="cloud-upload-outline"></ion-icon> Data Records
                </a>

                <div class="menu-label" style="margin-top: 1.5rem;">Capital & Stock</div>
                <a href="/billing" class="menu-item {{ request()->is('billing*') ? 'active' : '' }}">
                    <ion-icon name="receipt-outline"></ion-icon> Billing & Invoices
                </a>
                <a href="/inventory" class="menu-item {{ request()->is('inventory*') ? 'active' : '' }}">
                    <ion-icon name="layers-outline"></ion-icon> Stock & Supply
                </a>
                <a href="/marketing" class="menu-item {{ request()->is('marketing*') ? 'active' : '' }}">
                    <ion-icon name="flash-outline"></ion-icon> Ad Campaigns
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-wrapper">
            <!-- Topbar -->
            <header class="top-header">
                <div class="header-left">
                    <button class="icon-btn d-lg-none" id="toggleSidebar" style="display: none;">
                        <ion-icon name="menu-outline"></ion-icon>
                    </button>
                    <div class="header-search">
                        <ion-icon name="search-outline"></ion-icon>
                        <input type="text" placeholder="Search anything...">
                    </div>
                </div>
                <div class="header-right">
                    <button class="icon-btn">
                        <ion-icon name="notifications-outline"></ion-icon>
                    </button>
                    <div class="user-profile">
                        <div class="user-avatar">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</div>
                        <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger" style="margin-left: 1rem; padding: 0.3rem 0.6rem; font-size: 0.75rem;">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="content-area">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Layout Scripts -->
    <script>
        // Simple sidebar toggle for small screens (if enabled)
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        if(toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
