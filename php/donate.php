<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    header('Location: donor_signin.php');
    exit();
}
require_once 'config.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = trim($_POST['amount'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $card_number = trim($_POST['card_number'] ?? '');
    $expiry = trim($_POST['expiry'] ?? '');
    $cvv = trim($_POST['cvv'] ?? '');

    // Validation
    if (empty($amount) || $amount <= 0) {
        $message = 'Please enter a valid donation amount.';
        $message_type = 'error';
    } else {
        try {
            $pdo = getDBConnection();
            
            // Save donation to database
            $stmt = $pdo->prepare("
                INSERT INTO donations (user_id, amount, payment_method, phone, card_number, expiry, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
            ");
            
            if ($stmt->execute([$_SESSION['user_id'], $amount, $payment_method, $phone, $card_number, $expiry])) {
                $message = "Thank you! Your donation of $" . htmlspecialchars($amount) . " via " . htmlspecialchars($payment_method) . " has been recorded.";
                $message_type = 'success';
            } else {
                $message = 'Error processing donation. Please try again.';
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
    <title>Make a Donation - South Sudan Relief</title>
    <link rel="stylesheet" href="../css/style.css">
    <!-- PayPal SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=YOUR_PAYPAL_CLIENT_ID&currency=USD"></script>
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
            <h2>Make a Donation</h2>
            <p>Thank you for supporting South Sudan Relief.</p>
            <form method="post" action="">
                <label>Amount (USD): <input type="number" name="amount" min="1" required></label>
                <label>Payment Method:</label><br>
                <input type="radio" name="payment_method" value="paypal" checked> PayPal<br>
                <input type="radio" name="payment_method" value="momo"> Momo<br>
                <input type="radio" name="payment_method" value="credit_card"> Credit Card<br>
                <input type="radio" name="payment_method" value="visa"> Visa<br>
                <div id="paypal-button-container"></div>
                <div id="momo-fields" style="display:none;">
                    <label>Phone Number: <input type="text" name="phone"></label>
                </div>
                <div id="card-fields" style="display:none;">
                    <label>Card Number: <input type="text" name="card_number"></label>
                    <label>Expiry (MM/YY): <input type="text" name="expiry"></label>
                    <label>CVV: <input type="text" name="cvv"></label>
                </div>
                <button type="submit" id="donate-btn">Donate</button>
            </form>
            <?php if ($message): ?>
                <p class="<?php echo $message_type; ?>"><?php echo $message; ?></p>
            <?php endif; ?>
            <a href="donor_logout.php">Logout</a>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 South Sudan Relief. All rights reserved.</p>
        <p>Contact us: info@southsudanrelief.org</p>
    </footer>
    <script src="../js/validation.js"></script>
    <script>
        const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
        const paypalContainer = document.getElementById('paypal-button-container');
        const momoFields = document.getElementById('momo-fields');
        const cardFields = document.getElementById('card-fields');
        const donateBtn = document.getElementById('donate-btn');

        function showFields() {
            paypalContainer.style.display = 'none';
            momoFields.style.display = 'none';
            cardFields.style.display = 'none';
            donateBtn.style.display = 'block';
            const selected = document.querySelector('input[name="payment_method"]:checked').value;
            if (selected === 'paypal') {
                paypalContainer.style.display = 'block';
                donateBtn.style.display = 'none';
                paypal.Buttons({
                    createOrder: function(data, actions) {
                        const amount = document.querySelector('input[name="amount"]').value;
                        return actions.order.create({
                            purchase_units: [{ amount: { value: amount } }]
                        });
                    },
                    onApprove: function(data, actions) {
                        return actions.order.capture().then(function(details) {
                            alert('Transaction completed by ' + details.payer.name.given_name + '. Thank you for your donation!');
                        });
                    }
                }).render('#paypal-button-container');
            } else if (selected === 'momo') {
                momoFields.style.display = 'block';
            } else {
                cardFields.style.display = 'block';
            }
        }

        paymentMethods.forEach(method => {
            method.addEventListener('change', showFields);
        });
        showFields(); // Initial
    </script>
</body>
</html>
    <script>
        const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
        const paypalContainer = document.getElementById('paypal-button-container');
        const momoFields = document.getElementById('momo-fields');
        const cardFields = document.getElementById('card-fields');
        const donateBtn = document.getElementById('donate-btn');

        function showFields() {
            paypalContainer.style.display = 'none';
            momoFields.style.display = 'none';
            cardFields.style.display = 'none';
            donateBtn.style.display = 'block';
            const selected = document.querySelector('input[name="payment_method"]:checked').value;
            if (selected === 'paypal') {
                paypalContainer.style.display = 'block';
                donateBtn.style.display = 'none';
                paypal.Buttons({
                    createOrder: function(data, actions) {
                        const amount = document.querySelector('input[name="amount"]').value;
                        return actions.order.create({
                            purchase_units: [{ amount: { value: amount } }]
                        });
                    },
                    onApprove: function(data, actions) {
                        return actions.order.capture().then(function(details) {
                            alert('Transaction completed by ' + details.payer.name.given_name + '. Thank you for your donation!');
                        });
                    }
                }).render('#paypal-button-container');
            } else if (selected === 'momo') {
                momoFields.style.display = 'block';
            } else {
                cardFields.style.display = 'block';
            }
        }

        paymentMethods.forEach(method => {
            method.addEventListener('change', showFields);
        });
        showFields(); // Initial
    </script>
</body>
</html>