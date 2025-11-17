<?php
session_start();
$error = isset($_GET['error']) ? $_GET['error'] : 'unknown';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - Marathon Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .error-icon {
            color: #e74c3c;
            font-size: 48px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">✗</div>
        <h2>Payment Failed</h2>
        
        <?php
        $messages = [
            'payment_failed' => 'The payment could not be processed. Please try again.',
            'signature' => 'Security verification failed. Please contact support.',
            'database' => 'Database error occurred. Please contact support.',
            'invalid_request' => 'Invalid request. Please try again.',
            'unknown' => 'An unknown error occurred. Please try again.'
        ];
        ?>
        
        <p><?php echo $messages[$error] ?? $messages['unknown']; ?></p>
        
        <a href="checkout.php" class="btn">Try Again</a>
        <a href="vellakovil.php" class="btn">Back to Home</a>
        
        <p style="margin-top: 20px; font-size: 14px; color: #666;">
            If the problem persists, please contact support with transaction details.
        </p>
    </div>
</body>
</html>