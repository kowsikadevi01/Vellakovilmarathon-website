<?php
// payment_webhook.php - PhonePe Test Webhook
require_once 'config.php';

error_log("=== PHONEPE TEST WEBHOOK CALLED ===");
error_log("Webhook Raw Data: " . file_get_contents('php://input'));

$input = json_decode(file_get_contents('php://input'), true);

if ($input && isset($input['response'])) {
    $decodedResponse = base64_decode($input['response']);
    $responseData = json_decode($decodedResponse, true);
    
    error_log("Decoded Test Webhook Data: " . print_r($responseData, true));
    
    if (isset($responseData['data']['merchantTransactionId'])) {
        $merchantTransactionId = $responseData['data']['merchantTransactionId'];
        
        // For TEST environment, auto-success
        $status = 'success';
        
        // Update database
        try {
            $pdo = getDBConnection();
            if ($pdo) {
                $stmt = $pdo->prepare("UPDATE registrations SET payment_status = ? WHERE merchant_transaction_id = ?");
                $stmt->execute([$status, $merchantTransactionId]);
                error_log("Test Webhook: Updated payment status to '$status' for: " . $merchantTransactionId);
            }
        } catch (Exception $e) {
            error_log("Test Webhook Database Error: " . $e->getMessage());
        }
    }
}

// Always return success to PhonePe
http_response_code(200);
echo json_encode(['success' => true]);
?>