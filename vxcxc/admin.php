<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | BookHub Management</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="dashboard-body">
    <div class="background-container">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-user-shield"></i>
            <span>AdminHub</span>
        </div>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active" id="analyticsTab">
                <i class="fas fa-chart-line"></i>
                <span>Analytics</span>
            </a>
            <a href="dashboard.php" class="nav-item">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Store</span>
            </a>
            <div class="nav-divider"></div>
            <a href="#" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <main class="dashboard-main animate-fade-in">
        <header class="dashboard-header animate-fade-in delay-1">
            <div class="header-title">
                <h1>Management Overview</h1>
                <p>Track sales, inventory and system performance</p>
            </div>
            <div class="header-user">
                <div class="user-avatar admin-badge">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
            <!-- Circulation Chart -->
            <div class="glass-card chart-container">

        </header>

        <section class="admin-stats-grid animate-fade-in delay-2"
            style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.2); color: #10b981;">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Income</h3>
                    <p id="totalIncome">$0.00</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e;">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Expenses</h3>
                    <p id="totalExpenses">$0.00</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-exchange-alt"></i></div>
                <div class="stat-info">
                    <h3>Active Borrows</h3>
                    <p id="activeBorrows">0</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(99, 102, 241, 0.2); color: #6366f1;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Net Profit</h3>
                    <p id="totalProfit">$0.00</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-info">
                    <h3>Total Inventory</h3>
                    <p id="inventoryCount">0</p>
                </div>
            </div>
        </section>

        <section class="admin-charts-section animate-fade-in delay-3" style="margin-bottom: 40px;">
            <div class="glass-card" style="padding: 30px; margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3>Revenue Trend</h3>
                    <select
                        style="background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); padding: 8px 12px; border-radius: 12px; color: #fff;">
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                    </select>
                </div>
                <div style="height: 300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
                <div class="glass-card" style="padding: 24px;">
                    <h3>Book Circulation</h3>
                    <div style="height: 250px; display: flex; justify-content: center;">
                        <canvas id="inventoryChart"></canvas>
                    </div>
                </div>
                <div class="glass-card" style="padding: 24px;">
                    <h3>Stock Distribution</h3>
                    <div style="height: 250px;">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <section class="admin-table-section glass-card" style="margin-bottom: 40px;">
            <div class="section-header">
                <h2>User Management</h2>
            </div>
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        <!-- User data injected here -->
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-table-section glass-card">
            <div class="section-header">
                <h2>Inventory Status</h2>
                <div class="table-actions">
                    <button class="action-btn buy"><i class="fas fa-file-export"></i> Export</button>
                </div>
            </div>
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Book ID</th>
                            <th>Title & Author</th>
                            <th>Entry Date</th>
                            <th>In Stock</th>
                            <th>Sold</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="inventoryTableBody">
                        <!-- Inventory data injected here -->
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="db.js"></script>
    <script src="admin.js"></script>
</body>

</html>