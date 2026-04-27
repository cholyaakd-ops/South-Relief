<?php
session_start();
require_once 'config.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = 'All fields are required.';
        $message_type = 'error';
    } elseif ($password !== $confirm_password) {
        $message = 'Passwords do not match.';
        $message_type = 'error';
    } elseif (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email format.';
        $message_type = 'error';
    } else {
        try {
            $pdo = getDBConnection();
            
            // Check if email already exists
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkStmt->execute([$email]);
            
            if ($checkStmt->rowCount() > 0) {
                $message = 'Email already exists. Please use a different email.';
                $message_type = 'error';
            } else {
                // Hash password and insert
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role, created_at) VALUES (?, ?, ?, 'donor', NOW())");
                
                if ($stmt->execute([$username, $email, $hashed_password])) {
                    $message = 'Registration successful! You can now <a href="donor_signin.php">login here</a>.';
                    $message_type = 'success';
                } else {
                    $message = 'Error creating account. Please try again.';
                    $message_type = 'error';
                }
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
    <title>Donor Registration - South Sudan Relief</title>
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
            <h2>Donor Registration</h2>
            <form method="post" action="">
                <label>Username: <input type="text" name="username" required></label>
                <label>Email: <input type="email" name="email" required></label>
                <label>Password: <input type="password" name="password" required></label>
                <label>Confirm Password: <input type="password" name="confirm_password" required></label>
                <button type="submit">Register</button>
            </form>
            <?php if ($message): ?>
                <p class="<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 South Sudan Relief. All rights reserved.</p>
        <p>Contact us: info@southsudanrelief.org</p>
    </footer>
    <script src="../js/validation.js"></script>
</body>
</html>