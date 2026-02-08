<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - BizzSmart POS & HRM</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
            color: #1a1a1a;
        }

        /* Smooth animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        .animate-slideUp {
            animation: slideUp 0.6s ease-out forwards;
        }

        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out forwards;
        }

        .animate-slideInLeft {
            animation: slideInLeft 0.6s ease-out forwards;
        }

        .animate-pulse {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Mobile container */
        .mobile-container {
            max-width: 440px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header styles */
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 20px;
            padding-top: 15px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header-greeting {
            font-size: 24px;
            font-weight: 700;
        }

        .header-icons {
            display: flex;
            gap: 12px;
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .icon-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        /* Status bar */
        .status-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .status-item {
            flex: 1;
            background: rgba(255, 255, 255, 0.15);
            padding: 12px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-item-value {
            font-size: 18px;
            font-weight: 700;
        }

        .status-item-label {
            font-size: 11px;
            opacity: 0.9;
            margin-top: 4px;
        }

        /* Main content */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-track {
            background: transparent;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 3px;
        }

        /* Section title */
        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1a1a1a;
        }

        /* Card grid */
        .card-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .card-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .card-title {
            font-size: 12px;
            color: #666;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-value {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
        }

        /* List section */
        .list-section {
            margin-bottom: 20px;
        }

        .list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            background: white;
            border-radius: 12px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .list-item:hover {
            background: #f9f9f9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .list-item-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .list-item-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }

        .list-item-content {
            flex: 1;
        }

        .list-item-name {
            font-weight: 600;
            font-size: 14px;
            color: #1a1a1a;
        }

        .list-item-detail {
            font-size: 12px;
            color: #999;
            margin-top: 2px;
        }

        .list-item-action {
            font-size: 14px;
            color: #2563eb;
            cursor: pointer;
        }

        /* Bottom navigation */
        .bottom-nav {
            display: flex;
            justify-content: space-around;
            align-items: center;
            background: white;
            border-top: 1px solid #f0f0f0;
            padding: 10px 0;
            position: sticky;
            bottom: 0;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
            color: #999;
            font-size: 12px;
        }

        .nav-item.active {
            color: #2563eb;
            background: #e0e7ff;
        }

        .nav-item:hover {
            color: #2563eb;
        }

        .nav-icon {
            font-size: 24px;
        }

        /* Button styles */
        .btn {
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #1a1a1a;
            border: 1px solid #e0e0e0;
        }

        .btn-secondary:hover {
            background: #f0f0f0;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .alert-info {
            background: #dbeafe;
            color: #075985;
            border-left: 4px solid #0284c7;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #eab308;
        }
    </style>
</head>
<body>
    <div class="mobile-container">
        <!-- Header -->
        <div class="header animate-slideUp" style="animation-delay: 0s;">
            <div class="header-top">
                <div>
                    <div class="header-greeting">Hello, Admin</div>
                    <div style="font-size: 12px; opacity: 0.9; margin-top: 4px;">{{ \Carbon\Carbon::now()->format('l, M d') }}</div>
                </div>
                <div class="header-icons">
                    <button class="icon-btn">🔔</button>
                    <button class="icon-btn">⚙️</button>
                </div>
            </div>

            <!-- Status Bar -->
            <div class="status-bar">
                <div class="status-item">
                    <div class="status-item-value">24</div>
                    <div class="status-item-label">Orders Today</div>
                </div>
                <div class="status-item">
                    <div class="status-item-value">18</div>
                    <div class="status-item-label">Employees</div>
                </div>
                <div class="status-item">
                    <div class="status-item-value">$2.5K</div>
                    <div class="status-item-label">Revenue</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Alert -->
            <div class="alert alert-info animate-slideUp" style="animation-delay: 0.1s;">
                <span>📊</span>
                <div>Weekly sales report is ready for review</div>
            </div>

            <!-- Quick Actions -->
            <div class="animate-slideUp" style="animation-delay: 0.15s;">
                <div class="section-title">Quick Actions</div>
                <div class="card-grid">
                    <div class="card">
                        <div class="card-icon">💳</div>
                        <div class="card-title">New Sale</div>
                        <div class="card-value">Quick</div>
                    </div>
                    <div class="card">
                        <div class="card-icon">👥</div>
                        <div class="card-title">Staff</div>
                        <div class="card-value">View</div>
                    </div>
                    <div class="card">
                        <div class="card-icon">📊</div>
                        <div class="card-title">Reports</div>
                        <div class="card-value">Today</div>
                    </div>
                    <div class="card">
                        <div class="card-icon">📦</div>
                        <div class="card-title">Inventory</div>
                        <div class="card-value">Check</div>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="animate-slideUp" style="animation-delay: 0.25s;">
                <div class="section-title">Recent Transactions</div>
                <div class="list-section">
                    <div class="list-item">
                        <div class="list-item-left">
                            <div class="list-item-avatar" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">JD</div>
                            <div class="list-item-content">
                                <div class="list-item-name">John Doe</div>
                                <div class="list-item-detail">Sale - $250.00</div>
                            </div>
                        </div>
                        <span class="badge badge-success">Completed</span>
                    </div>

                    <div class="list-item">
                        <div class="list-item-left">
                            <div class="list-item-avatar" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">SM</div>
                            <div class="list-item-content">
                                <div class="list-item-name">Sarah Miller</div>
                                <div class="list-item-detail">Refund - $45.00</div>
                            </div>
                        </div>
                        <span class="badge badge-warning">Pending</span>
                    </div>

                    <div class="list-item">
                        <div class="list-item-left">
                            <div class="list-item-avatar" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">MC</div>
                            <div class="list-item-content">
                                <div class="list-item-name">Michael Chen</div>
                                <div class="list-item-detail">Sale - $180.50</div>
                            </div>
                        </div>
                        <span class="badge badge-success">Completed</span>
                    </div>
                </div>
            </div>

            <!-- Team Members -->
            <div class="animate-slideUp" style="animation-delay: 0.35s;">
                <div class="section-title">Team Members</div>
                <div class="list-section">
                    <div class="list-item">
                        <div class="list-item-left">
                            <div class="list-item-avatar" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">AK</div>
                            <div class="list-item-content">
                                <div class="list-item-name">Alex Kumar</div>
                                <div class="list-item-detail">Manager - Online</div>
                            </div>
                        </div>
                        <span style="color: #10b981; font-size: 12px;">● Active</span>
                    </div>

                    <div class="list-item">
                        <div class="list-item-left">
                            <div class="list-item-avatar" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">RP</div>
                            <div class="list-item-content">
                                <div class="list-item-name">Rachel Park</div>
                                <div class="list-item-detail">Cashier - Offline</div>
                            </div>
                        </div>
                        <span style="color: #ef4444; font-size: 12px;">● Away</span>
                    </div>
                </div>
            </div>

            <div style="height: 20px;"></div>
        </div>

        <!-- Bottom Navigation -->
        <div class="bottom-nav">
            <div class="nav-item active">
                <div class="nav-icon">🏠</div>
                <span>Home</span>
            </div>
            <div class="nav-item">
                <div class="nav-icon">💰</div>
                <span>Sales</span>
            </div>
            <div class="nav-item">
                <div class="nav-icon">👥</div>
                <span>Staff</span>
            </div>
            <div class="nav-item">
                <div class="nav-icon">⚙️</div>
                <span>Settings</span>
            </div>
        </div>
    </div>

    <script>
        // Interactive functionality
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 100);
            });
        });

        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        document.querySelectorAll('.icon-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.style.transform = 'rotate(20deg) scale(1.1)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 300);
            });
        });
    </script>
</body>
</html>
