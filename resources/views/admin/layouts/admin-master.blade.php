<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }
        
        .sidebar-header h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin: 10px 0 5px;
        }
        
        .sidebar-header p {
            font-size: 0.7rem;
            opacity: 0.8;
            margin: 0;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            margin: 5px 15px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .sidebar-menu a i {
            width: 25px;
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.25);
            color: white;
            font-weight: 600;
        }
        
        .sidebar-menu .menu-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 15px;
            color: rgba(255,255,255,0.5);
            margin-top: 15px;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: 280px;
            padding: 20px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        
        .top-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .top-bar h5 {
            margin: 0;
            font-weight: 600;
            color: #1E293B;
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-name {
            font-weight: 600;
            color: #1E293B;
        }
        
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        
        /* Card Styles */
        .card {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 15px 20px;
            border-radius: 20px 20px 0 0 !important;
            font-weight: 600;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Table Styles */
        .table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            border-bottom: none;
            padding: 12px;
        }
        
        .table td {
            padding: 12px;
            vertical-align: middle;
        }
        
        /* Badge Styles */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .badge-pending { background: #ffc107; color: #856404; }
        .badge-approved { background: #28a745; color: white; }
        .badge-rejected { background: #dc3545; color: white; }
        .badge-active { background: #28a745; color: white; }
        .badge-completed { background: #17a2b8; color: white; }
        
        /* Button Styles */
        .btn-sm {
            padding: 5px 12px;
            font-size: 0.75rem;
            border-radius: 8px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .sidebar-header h3,
            .sidebar .sidebar-header p,
            .sidebar .menu-header,
            .sidebar-menu a span {
                display: none;
            }
            .sidebar-menu a i {
                margin-right: 0;
            }
            .sidebar-menu a {
                justify-content: center;
                padding: 12px;
            }
            .main-content {
                margin-left: 70px;
            }
        }
        
        /* Scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 5px;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-hard-hat" style="font-size: 40px;"></i>
            <h3>HOC Admin</h3>
            <p>Mining Platform</p>
        </div>
        
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li>
                <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="menu-header">Financial</li>
            <li>
                <a href="/admin/recharge-requests" class="{{ request()->is('admin/recharge-requests') ? 'active' : '' }}">
                    <i class="fas fa-wallet"></i>
                    <span>Recharge Requests</span>
                </a>
            </li>
            <li>
                <a href="/admin/withdrawals" class="{{ request()->is('admin/withdrawals') ? 'active' : '' }}">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>Withdrawal Requests</span>
                </a>
            </li>
            
            <li class="menu-header">Earnings</li>
            <li>
                <a href="/admin/daily-earnings" class="{{ request()->is('admin/daily-earnings') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Daily Earnings</span>
                </a>
            </li>
            <li>
                <a href="/admin/daily-earnings-history" class="{{ request()->is('admin/daily-earnings-history') ? 'active' : '' }}">
                    <i class="fas fa-history"></i>
                    <span>Earnings History</span>
                </a>
            </li>
            
            <li class="menu-header">Reports</li>
            <li>
                <a href="/admin/users-report" class="{{ request()->is('admin/users-report') ? 'active' : '' }}" onclick="showToast('Coming Soon', 'info')">
                    <i class="fas fa-users"></i>
                    <span>Users Report</span>
                </a>
            </li>
            <li>
                <a href="/admin/investments-report" class="{{ request()->is('admin/investments-report') ? 'active' : '' }}" onclick="showToast('Coming Soon', 'info')">
                    <i class="fas fa-chart-pie"></i>
                    <span>Investments</span>
                </a>
            </li>
            
            <li class="menu-header">Settings</li>
            <li>
                <a href="/admin/profile" class="{{ request()->is('admin/profile') ? 'active' : '' }}" onclick="showToast('Coming Soon', 'info')">
                    <i class="fas fa-user-cog"></i>
                    <span>Profile Settings</span>
                </a>
            </li>
            <li>
                <a href="/admin/logout" onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h5><i class="fas fa-chart-line"></i> @yield('title')</h5>
            <div class="admin-info">
                <span class="admin-name">
                    <i class="fas fa-user-circle"></i> {{ session('admin_username', 'Admin') }}
                </span>
                <a href="/admin/logout" class="logout-btn btn btn-danger btn-sm" onclick="return confirm('Logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        @yield('content')
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <script>
        function showToast(message, type = 'success') {
            // Create toast element if not exists
            if (!$('#toastMsg').length) {
                $('body').append('<div id="toastMsg" style="position:fixed;bottom:30px;left:50%;transform:translateX(-50%);background:#28a745;color:white;padding:12px 24px;border-radius:50px;font-size:0.9rem;z-index:10001;display:none;"></div>');
            }
            var toast = $('#toastMsg');
            toast.text(message);
            toast.css('background', type === 'error' ? '#dc3545' : '#28a745');
            toast.fadeIn(300);
            setTimeout(function() {
                toast.fadeOut(300);
            }, 3000);
        }
    </script>
    
    @stack('scripts')
</body>
</html>