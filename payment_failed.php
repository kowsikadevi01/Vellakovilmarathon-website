<?php
session_start();
$error = $_SESSION['payment_error'] ?? 'Unknown error';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - Vellakovil Marathon</title>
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
            max-width: 600px;
            width: 100%;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
            text-align: center;
        }
        .error-icon {
            font-size: 80px;
            color: #f44336;
            margin-bottom: 20px;
        }
        h1 {
            color: #f44336;
            margin-bottom: 20px;
        }
        .button-container {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            padding: 15px 30px;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            flex: 1;
            font-weight: bold;
        }
        .retry-btn {
            background: #f44336;
            color: white;
        }
        .retry-btn:hover {
            background: #d32f2f;
        }
        .home-btn {
            background: #003366;
            color: white;
        }
        .home-btn:hover {
            background: #002244;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">✗</div>
        <h1>Payment Failed</h1>
        <p>We're sorry, but your payment could not be processed.</p>
        <p><strong>Error:</strong> <?php echo htmlspecialchars($error); ?></p>
        <p>Please try again or contact support if the problem persists.</p>
        
        <div class="button-container">
            <a href="checkout.php" class="btn retry-btn">Try Again</a>
            <a href="index.html" class="btn home-btn">Back to Home</a>
        </div>
    </div>
</body>
</html>