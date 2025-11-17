<?php
session_start();

// DEBUG: Check what's in session
error_log("=== CHECKOUT DEBUG ===");
error_log("Session registration_data: " . print_r($_SESSION['registration_data'], true));
error_log("Session ID: " . session_id());
error_log("=== END DEBUG ===");

// Check if we're receiving POST data directly
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
    $_SESSION['registration_data'] = $_POST;
    error_log("Data saved to session from POST");
    header("Location: checkout.php");
    exit;
}


// Check if registration data exists in session
if (!isset($_SESSION['registration_data'])) {
    // Try to get from localStorage via JavaScript
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Loading Registration...</title>
        <style>
            body { 
                font-family: Arial, sans-serif; 
                background: #003366; 
                color: white; 
                display: flex; 
                justify-content: center; 
                align-items: center; 
                min-height: 100vh; 
                margin: 0; 
            }
            .loading-container {
                text-align: center;
                background: white;
                color: #003366;
                padding: 30px;
                border-radius: 10px;
            }
        </style>
    </head>
    <body>
        <div class="loading-container">
            <h2>Loading Your Registration...</h2>
            <p>Please wait while we process your information.</p>
        </div>
        
        <script>
            console.log("Checking localStorage for registration data...");
            const registrationData = localStorage.getItem("registrationData");
            
            if (registrationData) {
                console.log("Data found in localStorage, submitting to server...");
                
                // Create and submit form to pass data to server
                const form = document.createElement("form");
                form.method = "POST";
                form.action = "checkout.php";
                
                const data = JSON.parse(registrationData);
                for (const key in data) {
                    const input = document.createElement("input");
                    input.type = "hidden";
                    input.name = key;
                    input.value = data[key];
                    form.appendChild(input);
                }
                
                document.body.appendChild(form);
                console.log("Submitting form with data:", data);
                form.submit();
            } else {
                console.log("No registration data found in localStorage");
                alert("No registration data found. Please fill the form again.");
                window.location.href = "index.html";
            }
        </script>
    </body>
    </html>
    <?php
    exit;
}

// If we reach here, we have session data
$data = $_SESSION['registration_data'];

// Debug: Check what data we have
echo "<!-- Debug: Session Data: " . print_r($data, true) . " -->";

// Category prices
$prices = [
    '4Km(NT)' => 1,
    '5Km(NT)' => 1,
    '5Km(T)' => 600,
    '10Km(T)' => 700,
    '21Km(T)' => 800
];

$category = $data['category'] ?? 'Not selected';
$amount = $prices[$category] ?? 0;
$name = $data['name'] ?? 'Not provided';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Vellakovil Marathon</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #003366;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #fff;
            max-width: 700px;
            width: 100%;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        }
        h1, h2 {
            text-align: center;
            color: #003366;
        }
        .order-summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #003366;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .total {
            font-size: 1.2em;
            font-weight: bold;
            color: #003366;
            border-top: 2px solid #003366;
            padding-top: 10px;
        }
        button {
            background-color: #003366;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            display: block;
            width: 100%;
            margin-top: 20px;
        }
        button:hover {
            background-color: #002244;
        }
        .button-container {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .back-btn {
            padding: 15px 30px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            flex: 1;
        }
        .back-btn:hover {
            background: #388E3C;
        }
        .pay-btn {
            flex: 2;
        }
        .loading {
            display: none;
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            color: #856404;
        }
        .payment-methods {
            text-align: center;
            margin: 20px 0;
        }
        .phonepe-logo {
            font-size: 24px;
            font-weight: bold;
            color: #6c3c97;
            margin: 10px 0;
        }
        .debug-info {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Debug info (remove in production) -->
        <div class="debug-info">
            <strong>Debug:</strong> Session working | Data loaded successfully
        </div>
        
        <h1>Complete Your Registration</h1>
        
        <div class="order-summary">
            <h2>Registration Details</h2>
            <div class="summary-item">
                <span><strong>Category:</strong></span>
                <span><?php echo htmlspecialchars($category); ?></span>
            </div>
            <div class="summary-item">
                <span><strong>Name:</strong></span>
                <span><?php echo htmlspecialchars($name); ?></span>
            </div>
            <div class="summary-item">
                <span><strong>Gender:</strong></span>
                <span><?php echo htmlspecialchars($data['gender'] ?? 'Not provided'); ?></span>
            </div>
            <div class="summary-item">
                <span><strong>Age:</strong></span>
                <span><?php echo htmlspecialchars($data['age'] ?? 'Not provided'); ?> years</span>
            </div>
            <div class="summary-item">
                <span><strong>T-Shirt Size:</strong></span>
                <span><?php echo htmlspecialchars($data['tshirt'] ?? 'Not provided'); ?></span>
            </div>
            <div class="summary-item">
                <span><strong>Location:</strong></span>
                <span><?php echo htmlspecialchars($data['hometown'] ?? '') . ', ' . htmlspecialchars($data['district'] ?? ''); ?></span>
            </div>
            <div class="summary-item total">
                <span><strong>Total Amount:</strong></span>
                <span>₹<?php echo number_format($amount, 2); ?></span>
            </div>
        </div>

<div class="payment-methods">
    <div class="phonepe-logo">PhonePe <span style="background: orange; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;">TEST MODE</span></div>
    <p>Test payment powered by PhonePe Sandbox</p>
    <p style="font-size: 12px; color: #666; background: #fff3cd; padding: 8px; border-radius: 4px;">
        <strong>Test Mode Active:</strong> Using PhonePe test credentials. No real money will be charged.
    </p>
</div>

        <div class="loading" id="loading">
            <p>🔄 Initiating payment... Please wait.</p>
            <p><small>Do not refresh or close this page</small></p>
        </div>

        <div class="button-container">
            <a href="index.html" class="back-btn" onclick="clearData()">← Edit Registration</a>
            <button class="pay-btn" onclick="initiatePayment()">Pay ₹<?php echo number_format($amount, 2); ?> with PhonePe</button>
        </div>
    </div>

    <script>
        // Clear localStorage and session data when going back
        function clearData() {
            localStorage.removeItem('registrationData');
            // Optionally clear session via AJAX
            fetch('clear_session.php').catch(err => console.error(err));
        }

        async function initiatePayment() {
            const loading = document.getElementById('loading');
            const payBtn = document.querySelector('.pay-btn');
            
            // Show loading
            loading.style.display = 'block';
            payBtn.disabled = true;
            payBtn.textContent = 'Processing...';
            
            try {
                const response = await fetch('process_payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        amount: <?php echo $amount; ?>,
                        category: '<?php echo $category; ?>',
                        name: '<?php echo $name; ?>'
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Redirect to PhonePe payment page
                    console.log('Redirecting to:', result.paymentUrl);
                    window.location.href = result.paymentUrl;
                } else {
                    alert('Payment initiation failed: ' + result.message);
                    loading.style.display = 'none';
                    payBtn.disabled = false;
                    payBtn.textContent = 'Pay ₹<?php echo number_format($amount, 2); ?> with PhonePe';
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while initiating payment. Please try again.');
                loading.style.display = 'none';
                payBtn.disabled = false;
                payBtn.textContent = 'Pay ₹<?php echo number_format($amount, 2); ?> with PhonePe';
            }
        }

        // Clear localStorage after successful data transfer
        localStorage.removeItem('registrationData');
        console.log("LocalStorage cleared, data transferred to server session");
    </script>
</body>
</html>