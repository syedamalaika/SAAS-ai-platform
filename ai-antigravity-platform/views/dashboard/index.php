<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | AI Anti-Gravity</title>
    <link rel="stylesheet" href="../../public/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
        }
        body {
            display: flex;
            background: #0b0f1a;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-card);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            padding: 30px 20px;
            position: fixed;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px;
            min-height: 100vh;
        }
        .side-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        .side-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        .side-link.active, .side-link:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: var(--bg-card);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .stat-card h4 {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .stat-card .value {
            font-size: 1.8rem;
            font-weight: 800;
        }
        .stat-card .trend {
            font-size: 0.8rem;
            margin-top: 5px;
        }
        .trend.up { color: var(--success); }
        .data-table {
            width: 100%;
            background: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        th {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-muted);
            font-weight: 600;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo" style="margin-bottom: 40px;">ANTI-GRAVITY <span style="font-weight: 400">AI</span></div>
        
        <a href="index.php" class="side-link active"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="../simulation/new.php" class="side-link"><i class="fas fa-plus-circle"></i> New Simulation</a>
        <a href="../simulation/history.php" class="side-link"><i class="fas fa-history"></i> Simulation History</a>
        <a href="../analytics/reports.php" class="side-link"><i class="fas fa-chart-line"></i> Analytics</a>
        
        <div style="margin-top: auto; padding-top: 40px; border-top: 1px solid rgba(255, 255, 255, 0.05);">
            <a href="settings.php" class="side-link"><i class="fas fa-cog"></i> Settings</a>
            <a href="../../app/Controllers/AuthController.php?action=logout" class="side-link" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 1.8rem; margin-bottom: 5px;">Welcome back, <?php echo $_SESSION['username'] ?? 'User'; ?></h1>
                <p style="color: var(--text-muted);">Overview of your gravitational optimization projects.</p>
            </div>
            <a href="../simulation/new.php" class="btn-primary"><i class="fas fa-plus"></i> Run New Simulation</a>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Simulations</h4>
                <div class="value">124</div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> 12% from last month</div>
            </div>
            <div class="stat-card">
                <h4>Avg. Force Reduction</h4>
                <div class="value">34.2%</div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> 5.4% optimization gain</div>
            </div>
            <div class="stat-card">
                <h4>Energy Saved</h4>
                <div class="value">1.4 MW</div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> 210 kW this week</div>
            </div>
            <div class="stat-card">
                <h4>Active Nodes</h4>
                <div class="value">18</div>
                <p style="font-size: 0.8rem; color: var(--text-muted);">IoT Sensor feedback active</p>
            </div>
        </div>

        <h3 style="margin-bottom: 20px;">Recent Simulations</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Simulation ID</th>
                    <th>Project Name</th>
                    <th>Date</th>
                    <th>Efficiency</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#SIM-8921</td>
                    <td>Satellite Launch Pod A</td>
                    <td>Oct 24, 2026</td>
                    <td><span style="color: var(--success)">+42.1%</span></td>
                    <td><span class="badge badge-success">Completed</span></td>
                    <td><a href="#" style="color: var(--primary); text-decoration: none;">View Report</a></td>
                </tr>
                <tr>
                    <td>#SIM-8920</td>
                    <td>High-G Testing Rig</td>
                    <td>Oct 23, 2026</td>
                    <td><span style="color: var(--success)">+28.5%</span></td>
                    <td><span class="badge badge-success">Completed</span></td>
                    <td><a href="#" style="color: var(--primary); text-decoration: none;">View Report</a></td>
                </tr>
                <tr>
                    <td>#SIM-8919</td>
                    <td>MagLev Track Beta</td>
                    <td>Oct 22, 2026</td>
                    <td>--</td>
                    <td><span class="badge badge-warning">Processing</span></td>
                    <td><a href="#" style="color: var(--text-muted); text-decoration: none;">Running...</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
