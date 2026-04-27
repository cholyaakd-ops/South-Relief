<?php
session_start();
require_once 'config.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_signin.php');
    exit();
}

try {
    $pdo = getDBConnection();
    
    // Get donation statistics
    $donationStats = $pdo->query("
        SELECT 
            COUNT(*) as total_donations,
            SUM(amount) as total_raised,
            AVG(amount) as avg_donation,
            COUNT(DISTINCT user_id) as total_donors
        FROM donations
    ")->fetch();
    
    // Get recent donations
    $recentDonations = $pdo->query("
        SELECT d.id, d.amount, d.payment_method, d.status, d.created_at, u.username, u.email
        FROM donations d
        JOIN users u ON d.user_id = u.id
        ORDER BY d.created_at DESC
        LIMIT 10
    ")->fetchAll();
    
    // Get donation by payment method
    $paymentMethods = $pdo->query("
        SELECT payment_method, COUNT(*) as count, SUM(amount) as total
        FROM donations
        GROUP BY payment_method
    ")->fetchAll();
    
    // Get total users
    $userStats = $pdo->query("
        SELECT 
            (SELECT COUNT(*) FROM users WHERE role = 'donor') as total_donors,
            (SELECT COUNT(*) FROM users WHERE role = 'admin') as total_admins
        FROM users LIMIT 1
    ")->fetch();
    
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - South Sudan Relief</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .dashboard-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            opacity: 0.9;
        }
        
        .stat-card .value {
            font-size: 28px;
            font-weight: 700;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        table thead {
            background: #333;
            color: white;
        }
        
        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        table tbody tr:hover {
            background: #f9f9f9;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-failed {
            background: #f8d7da;
            color: #721c24;
        }
        
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <header>
        <h1>South Sudan Relief</h1>
        <nav>
            <a href="../Index.html">Home</a>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_signout.php">Logout</a>
        </nav>
    </header>
    <main>
        <section>
            <h2>Admin Dashboard</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
            
            <?php if (isset($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            
            <h3>Donation Overview</h3>
            <div class="dashboard-container">
                <div class="stat-card">
                    <h3>Total Donations</h3>
                    <div class="value"><?php echo $donationStats['total_donations'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Raised</h3>
                    <div class="value">$<?php echo number_format($donationStats['total_raised'] ?? 0, 2); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Average Donation</h3>
                    <div class="value">$<?php echo number_format($donationStats['avg_donation'] ?? 0, 2); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Donors</h3>
                    <div class="value"><?php echo $donationStats['total_donors'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Registered Users</h3>
                    <div class="value"><?php echo ($userStats['total_donors'] ?? 0) + ($userStats['total_admins'] ?? 0); ?></div>
                </div>
            </div>
            
            <h3>Payment Method Breakdown</h3>
            <table>
                <thead>
                    <tr>
                        <th>Payment Method</th>
                        <th>Count</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paymentMethods as $method): ?>
                        <tr>
                            <td><strong><?php echo ucfirst($method['payment_method']); ?></strong></td>
                            <td><?php echo $method['count']; ?></td>
                            <td>$<?php echo number_format($method['total'] ?? 0, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <h3>Recent Donations</h3>
            <table>
                <thead>
                    <tr>
                        <th>Donor</th>
                        <th>Email</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentDonations as $donation): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($donation['username']); ?></td>
                            <td><?php echo htmlspecialchars($donation['email']); ?></td>
                            <td><strong>$<?php echo number_format($donation['amount'], 2); ?></strong></td>
                            <td><?php echo ucfirst($donation['payment_method']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $donation['status']; ?>">
                                    <?php echo ucfirst($donation['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y H:i', strtotime($donation['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <a href="admin_signout.php" class="logout-btn">Logout</a>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 South Sudan Relief. All rights reserved.</p>
        <p>Contact us: info@southsudanrelief.org</p>
    </footer>
</body>
</html>
