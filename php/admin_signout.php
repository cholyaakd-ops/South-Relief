<?php
session_start();
session_destroy();
?>

<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    try {
        $pdo = getDBConnection();
        // Log admin logout
        $logStmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, description) VALUES (?, ?, ?)");
        $logStmt->execute([$_SESSION['user_id'], 'LOGOUT', 'Admin logged out']);
    } catch (PDOException $e) {
        // Log error silently
    }
}

// Destroy session
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign Out - South Sudan Relief</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>South Sudan Relief</h1>
        <nav>
            <a href="../Index.html">Home</a>
            <a href="donor_register.php">Donor Registration</a>
            <a href="donor_signin.php">Donor Sign In</a>
            <a href="admin_signup.php">Admin Signup</a>
            <a href="donate.php">Make a Donation</a>
        </nav>
    </header>
    <main>
        <section>
            <h2>Admin Signed Out</h2>
            <p>You have been signed out successfully.</p>
            <p><a href="../Index.html">Return to Home</a></p>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 South Sudan Relief. All rights reserved.</p>
        <p>Contact us: info@southsudanrelief.org</p>
    </footer>
</body>
</html>