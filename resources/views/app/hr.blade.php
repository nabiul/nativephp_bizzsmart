<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HR Management - BizzSmart</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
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

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .animate-slideUp { animation: slideUp 0.6s ease-out forwards; }
        .animate-slideDown { animation: slideDown 0.6s ease-out forwards; }
        .animate-fadeIn { animation: fadeIn 0.6s ease-out forwards; }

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
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 20px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .header-title {
            font-size: 20px;
            font-weight: 700;
        }

        .header-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .header-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            opacity: 0.8;
        }

        .tab.active {
            border-bottom-color: white;
            opacity: 1;
        }

        .tab:hover {
            opacity: 1;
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

        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 12px;
            opacity: 0.9;
        }

        .stat-card.yellow {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .stat-card.red {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        /* Search Bar */
        .search-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }

        .search-input {
            flex: 1;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }

        .search-input:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        /* Employee List */
        .employee-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .employee-card {
            background: white;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .employee-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .employee-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 18px;
            flex-shrink: 0;
        }

        .employee-info {
            flex: 1;
        }

        .employee-name {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .employee-detail {
            font-size: 12px;
            color: #999;
            margin-bottom: 4px;
        }

        .employee-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-online {
            background: #d1fae5;
            color: #065f46;
        }

        .status-offline {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-on-leave {
            background: #fef3c7;
            color: #92400e;
        }

        .employee-action {
            font-size: 18px;
            cursor: pointer;
            opacity: 0.6;
            transition: all 0.2s;
        }

        .employee-action:hover {
            opacity: 1;
            transform: scale(1.2);
        }

        /* Attendance Modal */
        .attendance-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .attendance-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .attendance-row:last-child {
            margin-bottom: 0;
        }

        .attendance-label {
            opacity: 0.9;
        }

        .attendance-time {
            font-weight: 700;
        }

        /* Clock In/Out Buttons */
        .clock-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .clock-btn {
            padding: 16px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .clock-in {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .clock-in:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        .clock-out {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .clock-out:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 14px;
            color: #1a1a1a;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 24px;
            max-width: 400px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease-out;
        }

        .modal-header {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 13px;
            color: #1a1a1a;
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #1a1a1a;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-manager {
            background: #dbeafe;
            color: #075985;
        }

        .badge-staff {
            background: #ddd6fe;
            color: #4f46e5;
        }
    </style>
</head>
<body>
    <div class="mobile-container">
        <!-- Header -->
        <div class="header animate-slideDown" style="animation-delay: 0s;">
            <div class="header-top">
                <div class="header-title">👥 HR Management</div>
                <button class="header-btn">➕</button>
            </div>
            <div class="tabs">
                <div class="tab active" onclick="switchTab('dashboard')">Dashboard</div>
                <div class="tab" onclick="switchTab('attendance')">Attendance</div>
                <div class="tab" onclick="switchTab('employees')">Employees</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Dashboard Tab -->
            <div id="dashboard-tab" class="animate-slideUp" style="animation-delay: 0.1s;">
                <!-- Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">18</div>
                        <div class="stat-label">Total Staff</div>
                    </div>
                    <div class="stat-card yellow">
                        <div class="stat-value">15</div>
                        <div class="stat-label">Online Today</div>
                    </div>
                    <div class="stat-card green">
                        <div class="stat-value">12h 30m</div>
                        <div class="stat-label">Avg Hours</div>
                    </div>
                    <div class="stat-card red">
                        <div class="stat-value">2</div>
                        <div class="stat-label">On Leave</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="section-title">Quick Actions</div>
                <div class="clock-buttons">
                    <button class="clock-btn clock-in" onclick="showNotification('✓ Clocked In at 09:00 AM')">
                        ✓ Clock In
                    </button>
                    <button class="clock-btn clock-out" onclick="showNotification('✗ Clocked Out at 05:30 PM')">
                        ✗ Clock Out
                    </button>
                </div>

                <!-- Recent Staff -->
                <div class="section-title">Your Team</div>
                <div class="employee-list">
                    <div class="employee-card" onclick="viewEmployee('John Doe')">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">JD</div>
                        <div class="employee-info">
                            <div class="employee-name">John Doe</div>
                            <div class="employee-detail">Senior Manager</div>
                            <span class="employee-status status-online">Online</span>
                            <span class="badge badge-manager">Manager</span>
                        </div>
                        <div class="employee-action">›</div>
                    </div>

                    <div class="employee-card" onclick="viewEmployee('Sarah Miller')">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">SM</div>
                        <div class="employee-info">
                            <div class="employee-name">Sarah Miller</div>
                            <div class="employee-detail">Sales Associate</div>
                            <span class="employee-status status-online">Online</span>
                            <span class="badge badge-staff">Staff</span>
                        </div>
                        <div class="employee-action">›</div>
                    </div>

                    <div class="employee-card" onclick="viewEmployee('Mike Johnson')">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">MJ</div>
                        <div class="employee-info">
                            <div class="employee-name">Mike Johnson</div>
                            <div class="employee-detail">Cashier</div>
                            <span class="employee-status status-on-leave">On Leave</span>
                            <span class="badge badge-staff">Staff</span>
                        </div>
                        <div class="employee-action">›</div>
                    </div>
                </div>
            </div>

            <!-- Attendance Tab -->
            <div id="attendance-tab" style="display: none; animation-delay: 0.1s;">
                <div class="section-title">Today's Attendance</div>

                <div class="attendance-card">
                    <div class="attendance-row">
                        <span class="attendance-label">Clock In</span>
                        <span class="attendance-time">09:00 AM</span>
                    </div>
                    <div class="attendance-row">
                        <span class="attendance-label">Last Break</span>
                        <span class="attendance-time">01:30 PM</span>
                    </div>
                    <div class="attendance-row">
                        <span class="attendance-label">Hours Worked</span>
                        <span class="attendance-time">6h 45m</span>
                    </div>
                </div>

                <div class="section-title">Recent Attendance Records</div>
                <div class="employee-list">
                    <div class="employee-card">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">AK</div>
                        <div class="employee-info">
                            <div class="employee-name">Alex Kumar</div>
                            <div class="employee-detail">Check In: 8:55 AM</div>
                            <div class="employee-detail">Check Out: 5:45 PM</div>
                        </div>
                        <span class="employee-status status-online">Present</span>
                    </div>

                    <div class="employee-card">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">RP</div>
                        <div class="employee-info">
                            <div class="employee-name">Rachel Park</div>
                            <div class="employee-detail">Check In: 9:30 AM</div>
                            <div class="employee-detail">Check Out: 6:00 PM</div>
                        </div>
                        <span class="employee-status status-online">Present</span>
                    </div>

                    <div class="employee-card">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">TC</div>
                        <div class="employee-info">
                            <div class="employee-name">Tom Clark</div>
                            <div class="employee-detail">Absent</div>
                        </div>
                        <span class="employee-status status-offline">Absent</span>
                    </div>
                </div>
            </div>

            <!-- Employees Tab -->
            <div id="employees-tab" style="display: none; animation-delay: 0.1s;">
                <div class="search-bar">
                    <input type="text" class="search-input" placeholder="Search employees...">
                    <button style="background: #f59e0b; color: white; border: none; width: 40px; height: 40px; border-radius: 8px; cursor: pointer;">🔍</button>
                </div>

                <div class="section-title">All Employees</div>
                <div class="employee-list">
                    <div class="employee-card" onclick="openModal('editEmployee')">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">AK</div>
                        <div class="employee-info">
                            <div class="employee-name">Alex Kumar</div>
                            <div class="employee-detail">alex@company.com</div>
                            <div class="employee-detail">Sales Manager</div>
                        </div>
                        <div class="employee-action">›</div>
                    </div>

                    <div class="employee-card" onclick="openModal('editEmployee')">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">RP</div>
                        <div class="employee-info">
                            <div class="employee-name">Rachel Park</div>
                            <div class="employee-detail">rachel@company.com</div>
                            <div class="employee-detail">Cashier</div>
                        </div>
                        <div class="employee-action">›</div>
                    </div>

                    <div class="employee-card" onclick="openModal('editEmployee')">
                        <div class="employee-avatar" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">TC</div>
                        <div class="employee-info">
                            <div class="employee-name">Tom Clark</div>
                            <div class="employee-detail">tom@company.com</div>
                            <div class="employee-detail">Stock Manager</div>
                        </div>
                        <div class="employee-action">›</div>
                    </div>
                </div>
            </div>

            <div style="height: 20px;"></div>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <div id="editEmployee" class="modal">
        <div class="modal-content animate-slideUp">
            <div class="modal-header">
                <span>Edit Employee</span>
                <button class="modal-close" onclick="closeModal('editEmployee')">✕</button>
            </div>

            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-input" placeholder="John Doe" value="John Doe">
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-input" placeholder="john@company.com" value="john@company.com">
            </div>

            <div class="form-group">
                <label class="form-label">Position</label>
                <select class="form-select">
                    <option selected>Manager</option>
                    <option>Sales Associate</option>
                    <option>Cashier</option>
                    <option>Stock Manager</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" class="form-input" placeholder="+1 (555) 000-0000">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-select">
                    <option selected>Active</option>
                    <option>On Leave</option>
                    <option>Inactive</option>
                </select>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('editEmployee')">Cancel</button>
                <button class="btn btn-primary" onclick="closeModal('editEmployee'); showNotification('✓ Changes saved successfully')">Save</button>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('[id$="-tab"]').forEach(tab => {
                tab.style.display = 'none';
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').style.display = 'block';
            document.getElementById(tabName + '-tab').classList.add('animate-slideUp');

            // Update active tab
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function viewEmployee(name) {
            showNotification(`Viewing ${name}'s profile...`);
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: #f59e0b;
                color: white;
                padding: 12px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
                z-index: 2000;
                animation: slideUp 0.3s ease-out;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideUp 0.3s ease-out reverse forwards';
                setTimeout(() => notification.remove(), 300);
            }, 2500);
        }

        // Close modal when clicking outside
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this.id);
                }
            });
        });
    </script>
</body>
</html>
