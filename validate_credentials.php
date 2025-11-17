<?php
// validate_credentials.php
echo "<h2>PhonePe Credentials Validation</h2>";

// Test with different credential formats
$testCredentials = [
    [
        'name' => 'Your Current Credentials',
        'merchantId' => 'SU2509301724316272215234',
        'saltKey' => '0fbd2067-f0a1-4d72-b8d5-3a3db15c4e76',
        'env' => 'UAT'
    ],
    // Add more test cases if you have alternative credentials
];

foreach ($testCredentials as $cred) {
    echo "<h3>Testing: {$cred['name']}</h3>";
    
    $merchantId = $cred['merchantId'];
    $saltKey = $cred['saltKey'];
    $env = $cred['env'];
    
    echo "Merchant ID: $merchantId<br>";
    echo "Salt Key: " . substr($saltKey, 0, 8) . "...<br>";
    echo "Environment: $env<br>";
    
    // Test payload
    $testPayload = [
        "merchantId" => $merchantId,
        "merchantTransactionId" => "TEST_" . uniqid(),
        "merchantUserId" => "TEST_USER_123",
        "amount" => 100,
        "redirectUrl" => "https://yourdomain.com/callback",
        "redirectMode" => "POST",
        "callbackUrl" => "https://yourdomain.com/webhook",
        "mobileNumber" => "9999999999",
        "paymentInstrument" => ["type" => "PAY_PAGE"]
    ];
    
    $base64Payload = base64_encode(json_encode($testPayload));
    $string = $base64Payload . '/pg/v1/pay' . $saltKey;
    $sha256 = hash('sha256', $string);
    $checksum = $sha256 . '###1';
    
    $apiUrl = $env === 'PROD' 
        ? 'https://api.phonepe.com/apis/hermes/pg/v1/pay'
        : 'https://api-preprod.phonepe.com/apis/hermes/pg/v1/pay';
    
    // Make actual API call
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
        CURLOPT_TIMEOUT => 10,
        CURLOPT_VERBOSE => true,
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    echo "HTTP Code: $httpCode<br>";
    
    if ($httpCode === 200) {
        $responseData = json_decode($response, true);
        echo "<p style='color: green;'>✅ SUCCESS - Credentials are valid!</p>";
        echo "Response: " . print_r($responseData, true) . "<br>";
    } else {
        echo "<p style='color: red;'>❌ FAILED - HTTP $httpCode</p>";
        echo "Response: " . htmlspecialchars($response) . "<br>";
        
        if (strpos($response, 'invalid') !== false) {
            echo "<p><strong>Likely Issue:</strong> Invalid merchant credentials</p>";
        } elseif (strpos($response, 'merchant') !== false) {
            echo "<p><strong>Likely Issue:</strong> Merchant account problem</p>";
        }
    }
    echo "<hr>";
}
?>