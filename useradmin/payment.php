<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Paystack requires a customer email. If not in session, we use a placeholder.
$user_email = $_SESSION['user_email'] ?? 'customer@waketours.com'; 
$amount_to_pay = $_GET['amount'] ?? 0; 
$service_name = $_GET['service'] ?? "Travel Package";

// Paystack amounts are in kobo/cents, so we multiply by 100 for KES
$paystack_amount = $amount_to_pay * 100; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&family=Poly&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .payment-container {
            max-width: 550px;
            margin: 40px auto;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-top: 8px solid #38bdf8;
        }
        .pay-header {
            padding: 40px;
            text-align: center;
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
        }
        .pay-body { padding: 40px; text-align: center; }
        .amount-hero {
            font-family: 'Bricolage Grotesque';
            font-size: 3rem;
            color: #0f172a;
            margin: 10px 0;
        }
        .btn-paystack {
            background: #09a5db; /* Paystack Signature Blue */
            color: white;
            padding: 20px;
            border: none;
            border-radius: 15px;
            width: 100%;
            font-family: 'Bricolage Grotesque';
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-paystack:hover {
            background: #0784b0;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(9, 165, 219, 0.2);
        }
        .trust-badges {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 15px;
            opacity: 0.6;
        }
    </style>
</head>
<body class="admin-body">

    <?php include 'includes/header.php'; ?>

    <aside id="sidebar">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <main id="content">
        <div class="payment-container">
            <div class="pay-header">
                <div style="font-size: 3rem; margin-bottom: 10px;">🛡️</div>
                <h2 style="font-family:'Bricolage Grotesque'; margin:0; color:#0f172a;">Secure Checkout</h2>
                <p style="color:#64748b; margin:10px 0 0 0;">Review your booking details below</p>
            </div>

            <div class="pay-body">
                <h4 style="text-transform:uppercase; font-size:0.75rem; letter-spacing:2px; color:#38bdf8; margin:0;">Total Amount Due</h4>
                <div class="amount-hero">Ksh <?php echo number_format($amount_to_pay, 2); ?></div>
                <p style="font-family:'Poly'; font-size:1.2rem; color:#1e293b;">
                    Booking for: <strong><?php echo htmlspecialchars($service_name); ?></strong>
                </p>

                <div style="margin: 40px 0;">
                    <button type="button" class="btn-paystack" onclick="payWithPaystack()">
                        <span>💳</span> Pay with Paystack
                    </button>
                    <p style="font-size: 0.8rem; color:#94a3b8; margin-top: 15px;">
                        Supports M-Pesa, Card, and Bank Transfer
                    </p>
                </div>

                <div class="trust-badges">
                    <small>SSL Encrypted</small> • <small>PCI-DSS Compliant</small>
                </div>
            </div>
        </div>
    </main>

    <script src="https://js.paystack.co/v1/inline.js"></script> 

    <script>
        function payWithPaystack() {
            let handler = PaystackPop.setup({
                /* STEP 1: UPDATE YOUR KEY HERE 
                   Replace 'pk_test_xxxx' with your actual Paystack Public Key 
                */
                key: 'pk_test_9030d36640098efbe5772f691381739c90ca7375', 
                email: '<?php echo $user_email; ?>',
                amount: <?php echo $paystack_amount; ?>,
                currency: 'KES',
                ref: 'WAKE_' + Math.floor((Math.random() * 1000000000) + 1),
                onClose: function(){
                    alert('Transaction cancelled.');
                },
                callback: function(response){
    window.location.href = "processpay.php?reference=" + response.reference + 
                           "&amount=<?php echo $amount_to_pay; ?>" + 
                           "&service=<?php echo urlencode($service_name); ?>";
}
            });

            handler.openIframe();
        }
    </script>
    <script src="assets/js/admin.js"></script>
</body>
</html>