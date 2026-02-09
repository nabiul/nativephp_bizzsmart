<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports - BizzSmart</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: #f5f5f5;
            color: #1a1a1a;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-slideUp { animation: slideUp 0.6s ease-out forwards; }
        .animate-slideInLeft { animation: slideInLeft 0.6s ease-out forwards; }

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

        .header {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            padding: 20px;
        }

        .header-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .date-range {
            display: flex;
            gap: 8px;
            font-size: 12px;
        }

        .date-btn {
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .date-btn.active {
            background: rgba(255, 255, 255, 0.3);
        }

        .date-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 3px;
        }

        /* KPI Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .kpi-card {
            background: white;
            padding: 16px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
        }

        .kpi-label {
            font-size: 12px;
            color: #999;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kpi-value {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .kpi-change {
            font-size: 11px;
            font-weight: 600;
        }

        .kpi-change.positive {
            color: #10b981;
        }

        .kpi-change.negative {
            color: #ef4444;
        }

        /* Charts */
        .chart-section {
            background: white;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
        }

        .chart-title {
            font-weight: 700;
            margin-bottom: 16px;
            font-size: 14px;
            color: #1a1a1a;
        }

        .chart-container {
            position: relative;
            height: 250px;
            margin-bottom: 16px;
        }

        /* Statistics Table */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
        }

        .stats-table th {
            background: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #666;
            border-bottom: 1px solid #e0e0e0;
        }

        .stats-table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .stats-table tr:hover {
            background: #fafafa;
        }

        .product-name {
            font-weight: 600;
            color: #1a1a1a;
        }

        .product-bar {
            width: 100%;
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            margin-top: 4px;
            overflow: hidden;
        }

        .product-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #8b5cf6 0%, #7c3aed 100%);
            border-radius: 3px;
        }

        /* Performance Indicators */
        .performance-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .performance-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            background: white;
            border-radius: 10px;
            border: 1px solid #f0f0f0;
            cursor: pointer;
            transition: all 0.2s;
        }

        .performance-item:hover {
            background: #f9f9f9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .performance-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .performance-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .performance-info {
            flex: 1;
        }

        .performance-name {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .performance-detail {
            font-size: 11px;
            color: #999;
        }

        .performance-value {
            font-weight: 700;
            font-size: 14px;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 14px;
            color: #1a1a1a;
        }

        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 12px;
        }

        .tab {
            padding: 8px 16px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            color: #999;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .tab.active {
            color: #8b5cf6;
            border-bottom-color: #8b5cf6;
        }

        .tab:hover {
            color: #1a1a1a;
        }

        .export-btn {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }
    </style>
</head>
<body>
    <div class="mobile-container">
        <!-- Header -->
        <div class="header animate-slideUp" style="animation-delay: 0s;">
            <div class="header-title">📊 Reports & Analytics</div>
            <div class="date-range">
                <button class="date-btn active">Today</button>
                <button class="date-btn">Week</button>
                <button class="date-btn">Month</button>
                <button class="date-btn">Year</button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- KPI Cards -->
            <div class="kpi-grid animate-slideUp" style="animation-delay: 0.1s;">
                <div class="kpi-card">
                    <div class="kpi-label">Total Revenue</div>
                    <div class="kpi-value">$12,450</div>
                    <div class="kpi-change positive">↑ 12% vs yesterday</div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-label">Total Orders</div>
                    <div class="kpi-value">248</div>
                    <div class="kpi-change positive">↑ 8% vs yesterday</div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-label">Avg Order Value</div>
                    <div class="kpi-value">$50.20</div>
                    <div class="kpi-change positive">↑ 5% vs yesterday</div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-label">Customers</div>
                    <div class="kpi-value">156</div>
                    <div class="kpi-change negative">↓ 3% vs yesterday</div>
                </div>
            </div>

            <!-- Sales Chart -->
            <div class="chart-section animate-slideUp" style="animation-delay: 0.15s;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div class="chart-title">Sales Overview</div>
                    <button class="export-btn">📥 Export</button>
                </div>
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Top Products -->
            <div class="chart-section animate-slideUp" style="animation-delay: 0.2s;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div class="chart-title">Top Selling Products</div>
                </div>
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Sales</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="product-name">Pizza</td>
                            <td>45 sold</td>
                            <td>
                                <div class="product-bar">
                                    <div class="product-bar-fill" style="width: 100%;"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="product-name">Burger</td>
                            <td>38 sold</td>
                            <td>
                                <div class="product-bar">
                                    <div class="product-bar-fill" style="width: 84%;"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="product-name">Salad</td>
                            <td>32 sold</td>
                            <td>
                                <div class="product-bar">
                                    <div class="product-bar-fill" style="width: 71%;"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="product-name">Coffee</td>
                            <td>28 sold</td>
                            <td>
                                <div class="product-bar">
                                    <div class="product-bar-fill" style="width: 62%;"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="product-name">Desserts</td>
                            <td>22 sold</td>
                            <td>
                                <div class="product-bar">
                                    <div class="product-bar-fill" style="width: 49%;"></div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- HR Analytics -->
            <div class="chart-section animate-slideUp" style="animation-delay: 0.25s;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div class="chart-title">Employee Performance</div>
                </div>
                <div class="performance-list">
                    <div class="performance-item">
                        <div class="performance-left">
                            <div class="performance-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">👤</div>
                            <div class="performance-info">
                                <div class="performance-name">John Doe</div>
                                <div class="performance-detail">Sales Manager - 24 transactions</div>
                            </div>
                        </div>
                        <div class="performance-value" style="color: #10b981;">⭐ 4.8</div>
                    </div>

                    <div class="performance-item">
                        <div class="performance-left">
                            <div class="performance-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">👤</div>
                            <div class="performance-info">
                                <div class="performance-name">Sarah Miller</div>
                                <div class="performance-detail">Sales Associate - 18 transactions</div>
                            </div>
                        </div>
                        <div class="performance-value" style="color: #10b981;">⭐ 4.6</div>
                    </div>

                    <div class="performance-item">
                        <div class="performance-left">
                            <div class="performance-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">👤</div>
                            <div class="performance-info">
                                <div class="performance-name">Michael Chen</div>
                                <div class="performance-detail">Cashier - 15 transactions</div>
                            </div>
                        </div>
                        <div class="performance-value" style="color: #10b981;">⭐ 4.4</div>
                    </div>
                </div>
            </div>

            <!-- Hourly Revenue -->
            <div class="chart-section animate-slideUp" style="animation-delay: 0.3s;">
                <div class="chart-title">Hourly Revenue Breakdown</div>
                <div class="chart-container">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="chart-section animate-slideUp" style="animation-delay: 0.35s;">
                <div class="chart-title">Payment Methods</div>
                <div class="chart-container">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>

            <div style="height: 20px;"></div>
        </div>
    </div>

    <script>
        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f0f0f0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        };

        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['12 AM', '4 AM', '8 AM', '12 PM', '4 PM', '8 PM', '12 AM'],
                datasets: [{
                    label: 'Sales',
                    data: [1200, 1900, 3200, 4500, 3800, 4200, 2800],
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#8b5cf6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: chartOptions
        });

        // Demo chart with sample data
        const labels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
        const data = [1200, 1900, 1700, 1300, 2100, 1600, 2200];

        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Sales',
                    data,
                    backgroundColor: '#2563eb'
                }]
            }
        });

        // Hourly Chart
        const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
        new Chart(hourlyCtx, {
            type: 'bar',
            data: {
                labels: ['8 AM', '10 AM', '12 PM', '2 PM', '4 PM', '6 PM', '8 PM'],
                datasets: [{
                    label: 'Revenue ($)',
                    data: [450, 520, 890, 1200, 950, 1100, 800],
                    backgroundColor: [
                        '#8b5cf6',
                        '#7c3aed',
                        '#8b5cf6',
                        '#7c3aed',
                        '#8b5cf6',
                        '#7c3aed',
                        '#8b5cf6'
                    ],
                    borderRadius: 6
                }]
            },
            options: chartOptions
        });

        // Payment Methods Chart
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Cash', 'Card', 'Digital Wallet'],
                datasets: [{
                    data: [45, 35, 20],
                    backgroundColor: [
                        '#8b5cf6',
                        '#7c3aed',
                        '#a78bfa'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 12, family: "'Instrument Sans', system-ui, sans-serif" },
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                }
            }
        });

        // Date range buttons
        document.querySelectorAll('.date-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.date-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
