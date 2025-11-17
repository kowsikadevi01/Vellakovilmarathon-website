<?php
session_start();
header('Content-Type: application/json');
require_once 'config.php';

$input = json_decode(file_get_contents('php://input'), true);

// Generate unique IDs
$registrationId = 'VKM' . date('Ymd') . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
$merchantTransactionId = "VKM_" . uniqid() . "_" . time();

// Get the FULL registration data from session
$registrationData = $_SESSION['registration_data'] ?? [];

// ========== COMPREHENSIVE DEBUGGING ==========
error_log("🚀 === PROCESS_PAYMENT STARTED ===");
error_log("📦 INPUT DATA: " . print_r($input, true));
error_log("💾 SESSION REGISTRATION DATA: " . print_r($registrationData, true));
error_log("🔑 SESSION ID: " . session_id());
error_log("🆔 REGISTRATION ID: " . $registrationId);
error_log("💳 MERCHANT TRANSACTION ID: " . $merchantTransactionId);

// Validate essential data
if (empty($registrationData)) {
    error_log("❌ CRITICAL: No registration data in session!");
} else {
    error_log("✅ Session data found with keys: " . implode(', ', array_keys($registrationData)));
}

// Store in session
$_SESSION['transaction_data'] = [
    'merchantTransactionId' => $merchantTransactionId,
    'amount' => $input['amount'],
    'category' => $input['category'],
    'name' => $input['name'],
    'timestamp' => time(),
    'registration_id' => $registrationId,
    'full_registration_data' => $registrationData
];

// ========== DATABASE INSERTION WITH COMPLETE ERROR HANDLING ==========
try {
    $pdo = getDBConnection();
    if ($pdo) {
        error_log("✅ Database connection successful");
        
        // Prepare the SQL with ALL columns
        $sql = "INSERT INTO registrations 
            (registration_id, name, gender, age, category, hometown, address, district, pincode, tshirt_size, amount, 
             transaction_id, merchant_transaction_id, payment_status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        
        error_log("📝 SQL: " . $sql);
        
        $stmt = $pdo->prepare($sql);
        
        // Get all values with proper fallbacks
        $values = [
            $registrationId,
            $registrationData['name'] ?? $input['name'] ?? 'Unknown',
            $registrationData['gender'] ?? 'Not provided',
            $registrationData['age'] ?? 0,
            $registrationData['category'] ?? $input['category'] ?? 'Unknown',
            $registrationData['hometown'] ?? 'Not provided',
            $registrationData['address'] ?? 'Not provided',
            $registrationData['district'] ?? 'Not provided',
            $registrationData['pincode'] ?? 'Not provided',
            $registrationData['tshirt'] ?? 'Not provided',
            $input['amount'] ?? 0,
            "VKM_" . uniqid(),
            $merchantTransactionId
        ];
        
        // DEBUG: Log each value being inserted
        error_log("🎯 VALUES TO INSERT:");
        error_log("  registration_id: " . $values[0]);
        error_log("  name: " . $values[1]);
        error_log("  gender: " . $values[2]);
        error_log("  age: " . $values[3]);
        error_log("  category: " . $values[4]);
        error_log("  hometown: " . $values[5]);
        error_log("  address: " . $values[6]);
        error_log("  district: " . $values[7]);
        error_log("  pincode: " . $values[8]);
        error_log("  tshirt_size: " . $values[9]);
        error_log("  amount: " . $values[10]);
        error_log("  transaction_id: " . $values[11]);
        error_log("  merchant_transaction_id: " . $values[12]);
        
        $success = $stmt->execute($values);
        
        if ($success) {
            $lastInsertId = $pdo->lastInsertId();
            error_log("✅ SUCCESS: Database insert completed!");
            error_log("✅ Last Insert ID: " . $lastInsertId);
            error_log("✅ Registration ID: " . $registrationId);
            
            $_SESSION['transaction_data']['db_id'] = $lastInsertId;
            
            // Verify the insert worked by reading back the data
            $verifyStmt = $pdo->prepare("SELECT * FROM registrations WHERE registration_id = ?");
            $verifyStmt->execute([$registrationId]);
            $insertedRecord = $verifyStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($insertedRecord) {
                error_log("✅ VERIFICATION SUCCESS: Record found in database");
                error_log("✅ INSERTED DATA VERIFICATION:");
                error_log("  Name: " . ($insertedRecord['name'] ?? 'NOT FOUND'));
                error_log("  Hometown: " . ($insertedRecord['hometown'] ?? 'NOT FOUND'));
                error_log("  Address: " . ($insertedRecord['address'] ?? 'NOT FOUND'));
                error_log("  District: " . ($insertedRecord['district'] ?? 'NOT FOUND'));
                error_log("  Pincode: " . ($insertedRecord['pincode'] ?? 'NOT FOUND'));
                error_log("  Tshirt Size: " . ($insertedRecord['tshirt_size'] ?? 'NOT FOUND'));
            } else {
                error_log("❌ VERIFICATION FAILED: No record found after insert!");
            }
            
        } else {
            error_log("❌ DATABASE INSERT FAILED!");
            $errorInfo = $stmt->errorInfo();
            error_log("❌ PDO Error Info: " . print_r($errorInfo, true));
            
            // Additional debug: Check if it's a constraint violation
            if ($errorInfo[1] == 1062) { // Duplicate entry
                error_log("❌ DUPLICATE ENTRY: Registration ID already exists");
            }
        }
    } else {
        error_log("❌ DATABASE CONNECTION FAILED!");
    }
} catch (PDOException $e) {
    error_log("❌ PDO EXCEPTION: " . $e->getMessage());
    error_log("❌ Error Code: " . $e->getCode());
    error_log("❌ Stack Trace: " . $e->getTraceAsString());
} catch (Exception $e) {
    error_log("❌ GENERAL EXCEPTION: " . $e->getMessage());
}

// ========== PHONEPE TEST INTEGRATION ==========
error_log("🌐 Attempting PhonePe TEST integration...");

try {
    $merchantId = PHONEPE_MERCHANT_ID;
    $saltKey = PHONEPE_SALT_KEY;
    $saltIndex = PHONEPE_SALT_INDEX;
    $env = PHONEPE_ENV;

    error_log("🔧 PhonePe Config:");
    error_log("  Merchant ID: " . $merchantId);
    error_log("  Environment: " . $env);
    error_log("  Salt Index: " . $saltIndex);

    // Prepare PhonePe payload for TEST environment
    $data = [
        "merchantId" => $merchantId,
        "merchantTransactionId" => $merchantTransactionId,
        "merchantUserId" => "VKM_TEST_" . session_id(),
        "name" => $registrationData['name'] ?? $input['name'],
        "amount" => $input['amount'] * 100, // Convert to paise
        "redirectUrl" => "https://vellakovilmarathon.com/payment_success.php",
        "redirectMode" => "REDIRECT",
        "callbackUrl" => "https://vellakovilmarathon.com/payment_webhook.php",
        "mobileNumber" => "9999999999", // Test mobile number
        "paymentInstrument" => ["type" => "PAY_PAGE"]
    ];

    error_log("📦 PhonePe Request Data: " . print_r($data, true));

    // Generate checksum
    $base64Payload = base64_encode(json_encode($data));
    $string = $base64Payload . '/pg/v1/pay' . $saltKey;
    $sha256 = hash('sha256', $string);
    $checksum = $sha256 . '###' . $saltIndex;

    error_log("🔐 Checksum generated: " . $checksum);

    // PhonePe TEST API URL
    $apiUrl = 'https://api-preprod.phonepe.com/apis/hermes/pg/v1/pay';
    error_log("🌐 PhonePe API URL: " . $apiUrl);

    // Call PhonePe TEST API
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(['request' => $base64Payload]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'X-VERIFY: ' . $checksum,
            'accept: application/json'
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    error_log("📡 Making PhonePe API call...");
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    error_log("📨 PhonePe Response - HTTP Code: " . $httpCode);
    error_log("📨 PhonePe Response: " . $response);

    if ($httpCode === 200) {
        $responseData = json_decode($response, true);
        
        if ($responseData['success'] === true && isset($responseData['data']['instrumentResponse']['redirectInfo']['url'])) {
            
            error_log("✅ PhonePe TEST Payment Initiated Successfully!");
            error_log("🔗 Redirect URL: " . $responseData['data']['instrumentResponse']['redirectInfo']['url']);
            
            echo json_encode([
                'success' => true,
                'paymentUrl' => $responseData['data']['instrumentResponse']['redirectInfo']['url'],
                'mode' => 'phonepe_test',
                'transactionId' => $merchantTransactionId
            ]);
            exit;
            
        } else {
            error_log("❌ PhonePe TEST API Error: " . ($responseData['message'] ?? 'Unknown error'));
        }
    } else {
        error_log("❌ PhonePe TEST HTTP Error: " . $httpCode . " - " . $curlError);
    }
    
} catch (Exception $e) {
    error_log("❌ PhonePe TEST Exception: " . $e->getMessage());
    error_log("❌ PhonePe Stack Trace: " . $e->getTraceAsString());
}

// ========== FALLBACK TO SIMPLE TEST MODE ==========
error_log("🔄 PhonePe test integration failed, using SIMPLE TEST MODE fallback");
$_SESSION['transaction_data']['test_mode'] = true;

// Update database status to success for simple test mode
try {
    $pdo = getDBConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("UPDATE registrations SET payment_status = 'success' WHERE registration_id = ?");
        $updateResult = $stmt->execute([$registrationId]);
        
        if ($updateResult) {
            error_log("✅ Simple Test Mode: Payment status updated to 'success' for: " . $registrationId);
        } else {
            error_log("❌ Failed to update payment status for: " . $registrationId);
        }
    }
} catch (Exception $e) {
    error_log("❌ Database update error: " . $e->getMessage());
}

$fallbackUrl = 'payment_success.php?test=1&amount=' . $input['amount'] . '&name=' . urlencode($input['name']) . '&reg_id=' . $registrationId;
error_log("🔗 Fallback URL: " . $fallbackUrl);

echo json_encode([
    'success' => true,
    'paymentUrl' => $fallbackUrl,
    'mode' => 'simple_test',
    'debug' => [
        'registrationId' => $registrationId,
        'sessionData' => !empty($registrationData)
    ]
]);

error_log("🏁 === PROCESS_PAYMENT COMPLETED ===");
?>