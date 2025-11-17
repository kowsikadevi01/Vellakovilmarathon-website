<?php
session_start();
require_once 'config.php';

// PhonePe Config
$merchantId = PHONEPE_MERCHANT_ID;
$saltKey    = PHONEPE_SALT_KEY;
$saltIndex  = PHONEPE_SALT_INDEX;

function verifyCallback($base64Response, $checksum, $saltKey, $saltIndex) {
    $string = $base64Response . $saltKey;
    $sha256 = hash('sha256', $string);
    $generatedChecksum = $sha256 . "###" . $saltIndex;
    return $generatedChecksum === $checksum;
}

if ($_POST) {
    $base64Response = $_POST['response'] ?? '';
    $checksum       = $_POST['checksum'] ?? '';

    if (!$base64Response || !$checksum) {
        $_SESSION['payment_error'] = "MISSING_RESPONSE_OR_CHECKSUM";
        header("Location: payment_failed.php");
        exit;
    }

    // Verify checksum
    if (verifyCallback($base64Response, $checksum, $saltKey, $saltIndex)) {
        $decodedResponse = base64_decode($base64Response, true);
        $paymentData = json_decode($decodedResponse, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $_SESSION['payment_error'] = "INVALID_JSON_RESPONSE";
            header("Location: payment_failed.php");
            exit;
        }

        // Example decoded response structure
        // {
        //   "success": true,
        //   "code": "PAYMENT_SUCCESS",
        //   "data": {
        //       "merchantTransactionId": "TEST_xxx",
        //       "transactionId": "P123456789",
        //       "amount": 100,
        //       "state": "COMPLETED"
        //   }
        // }

        if (isset($paymentData['code']) && $paymentData['code'] === 'PAYMENT_SUCCESS') {
            $merchantTransactionId = $paymentData['data']['merchantTransactionId'] ?? '';
            $transactionId = $paymentData['data']['transactionId'] ?? '';
            $amount = ($paymentData['data']['amount'] ?? 0) / 100;

            // Store success in session (or DB)
            $_SESSION['payment_success'] = [
                'transactionId' => $transactionId,
                'merchantTransactionId' => $merchantTransactionId,
                'amount' => $amount,
                'timestamp' => time()
            ];

            header("Location: payment_success.php");
            exit;
        } else {
            // Payment failed
            $_SESSION['payment_error'] = $paymentData['code'] ?? "UNKNOWN_ERROR";
            header("Location: payment_failed.php");
            exit;
        }
    } else {
        // Invalid checksum
        $_SESSION['payment_error'] = "INVALID_CHECKSUM";
        header("Location: payment_failed.php");
        exit;
    }
} else {
    // No POST data
    $_SESSION['payment_error'] = "NO_POST_DATA";
    header("Location: payment_failed.php");
    exit;
}
?>
