<?php
session_start();
require_once 'config.php';

// Check if test mode
$isTest = isset($_GET['test']) || isset($_SESSION['transaction_data']['test_mode']);
$amount = $_GET['amount'] ?? ($_SESSION['transaction_data']['amount'] ?? 0);
$name = $_GET['name'] ?? ($_SESSION['transaction_data']['name'] ?? '');
$registrationId = $_GET['reg_id'] ?? ($_SESSION['transaction_data']['registration_id'] ?? '');

// If no registration ID, generate one and save to DB
if (empty($registrationId)) {
    $registrationId = 'VKM' . date('Ymd') . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
    
    // Save to database if we have session data
    if (isset($_SESSION['registration_data'])) {
        try {
            $pdo = getDBConnection();
            if ($pdo) {
                $regData = $_SESSION['registration_data'];
                $stmt = $pdo->prepare("INSERT INTO registrations 
                    (registration_id, name, gender, age, category, hometown, address, district, pincode, tshirt_size, amount, payment_status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'success', NOW())");
                
                $stmt->execute([
                    $registrationId,
                    $regData['name'] ?? $name,
                    $regData['gender'] ?? '',
                    $regData['age'] ?? 0,
                    $regData['category'] ?? '',
                    $regData['hometown'] ?? '',
                    $regData['address'] ?? '',
                    $regData['district'] ?? '',
                    $regData['pincode'] ?? '',
                    $regData['tshirt'] ?? '',
                    $amount
                ]);
            }
        } catch (Exception $e) {
            error_log("Database save error: " . $e->getMessage());
        }
    }
}

// Try to get full registration details from database
$fullRegistration = null;
try {
    $pdo = getDBConnection();
    if ($pdo && !empty($registrationId)) {
        $stmt = $pdo->prepare("SELECT * FROM registrations WHERE registration_id = ?");
        $stmt->execute([$registrationId]);
        $fullRegistration = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    error_log("Database fetch error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful - Vellakovil Marathon</title>
    <style>
        /* Your existing CSS remains the same */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #003366; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { background: #fff; max-width: 700px; width: 100%; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); text-align: center; }
        .success-icon { font-size: 100px; color: #4CAF50; margin-bottom: 20px; }
        h1 { color: #4CAF50; margin-bottom: 10px; }
        .registration-id { font-size: 24px; font-weight: bold; color: #003366; margin: 20px 0; padding: 15px; background: #f0f8ff; border-radius: 8px; border-left: 4px solid #003366; }
        .details { background: #f9f9f9; padding: 25px; border-radius: 10px; margin: 25px 0; text-align: left; border: 2px dashed #4CAF50; }
        .test-notice { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .btn { background: #003366; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px; font-weight: bold; border: none; cursor: pointer; }
        .btn-success { background: #4CAF50; }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>Registration Successful!</h1>
        
        <div class="registration-id">
            Registration ID: <?php echo htmlspecialchars($registrationId); ?>
        </div>
        
        <?php if ($isTest): ?>
        <div class="test-notice">
            <strong>TEST MODE:</strong> This is a demonstration. In production, payment would be processed via PhonePe.
        </div>
        <?php endif; ?>
        
        <div class="details">
            <h3>Registration Details:</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Amount Paid:</strong> ₹<?php echo number_format($amount, 2); ?></p>
            <p><strong>Status:</strong> <span style="color: #4CAF50;">Confirmed</span></p>
            <p><strong>Registration ID:</strong> <?php echo htmlspecialchars($registrationId); ?></p>
            <p><strong>Date:</strong> <?php echo date('d M Y, h:i A'); ?></p>
            
            <?php if ($fullRegistration): ?>
            <hr style="margin: 15px 0;">
            <p><strong>Category:</strong> <?php echo htmlspecialchars($fullRegistration['category']); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($fullRegistration['gender']); ?></p>
            <p><strong>Age:</strong> <?php echo htmlspecialchars($fullRegistration['age']); ?> years</p>
            <p><strong>T-Shirt Size:</strong> <?php echo htmlspecialchars($fullRegistration['tshirt_size']); ?></p>
            <?php endif; ?>
        </div>
        
        <p><strong>Important:</strong> Please save your Registration ID. You'll need it for the marathon event.</p>
        
        <div style="margin-top: 30px;">
            <a href="index.html" class="btn">Register Another Person</a>
            <a href="https://vellakovilmarathon.com" class="btn btn-success">Back to Website</a>
        </div>
        
        <?php if ($isTest): ?>
        <div style="margin-top: 20px; font-size: 12px; color: #666;">
            <p>PhonePe Integration Status: <strong style="color: orange;">Pending</strong> - Credentials need verification</p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>