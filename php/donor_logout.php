<?php
session_start();
session_destroy();
?>

<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Logout - South Sudan Relief</title>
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
            <h2>Donor Logged Out</h2>
            <p>You have been logged out successfully. Thank you for your support!</p>
            <p><a href="../Index.html">Return to Home</a></p>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 South Sudan Relief. All rights reserved.</p>
        <p>Contact us: info@southsudanrelief.org</p>
    </footer>
</body>
</html>