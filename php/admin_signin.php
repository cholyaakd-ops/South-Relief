<?php
session_start();
require_once 'config.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = 'Email and password are required.';
        $message_type = 'error';
    } else {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT id, username, password_hash, role FROM users WHERE email = ? AND role = 'admin'");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                if (password_verify($password, $user['password_hash'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $email;
                    $_SESSION['role'] = $user['role'];
                    
                    // Log admin login
                    $logStmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, description) VALUES (?, ?, ?)");
                    $logStmt->execute([$user['id'], 'LOGIN', 'Admin logged in']);
                    
                    header('Location: admin_dashboard.php');
                    exit();
                } else {
                    $message = 'Invalid email or password.';
                    $message_type = 'error';
                }
            } else {
                $message = 'Invalid email or password.';
                $message_type = 'error';
            }
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - South Sudan Relief</title>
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
            <h2>Admin Login</h2>
            <form method="post" action="">
                <label>Email: <input type="email" name="email" required></label>
                <label>Password: <input type="password" name="password" required></label>
                <button type="submit">Login</button>
            </form>
            <?php if ($message): ?>
                <p class="<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>
            <p>Don't have an admin account? <a href="admin_signup.php">Create one here</a></p>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 South Sudan Relief. All rights reserved.</p>
        <p>Contact us: info@southsudanrelief.org</p>
    </footer>
    <script src="../js/validation.js"></script>
</body>
</html>
