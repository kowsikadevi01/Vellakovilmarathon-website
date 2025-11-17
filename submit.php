<?php
// Database configuration
$host = 'localhost';
$dbname = 'u772690577_marathon_db';
$username = 'u772690577_marathon_db';
$password = 'Developer@2025';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get form data
    $registration_id = $_POST['registration_id']; // Pass this from registration
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $order_notes = $_POST['order_notes'];
    $coupon_code = $_POST['coupon_code'];
    $discount_amount = $_POST['discount_amount'] ?? 0;
    $subtotal = $_POST['subtotal'];
    $final_amount = $_POST['final_amount'];
    $payment_method = $_POST['payment_method'];
    
    // Insert into orders table
    $sql = "INSERT INTO orders (registration_id, phone, email, order_notes, coupon_code, discount_amount, subtotal, final_amount, payment_method) 
            VALUES (:registration_id, :phone, :email, :order_notes, :coupon_code, :discount_amount, :subtotal, :final_amount, :payment_method)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':registration_id' => $registration_id,
        ':phone' => $phone,
        ':email' => $email,
        ':order_notes' => $order_notes,
        ':coupon_code' => $coupon_code,
        ':discount_amount' => $discount_amount,
        ':subtotal' => $subtotal,
        ':final_amount' => $final_amount,
        ':payment_method' => $payment_method
    ]);
    
    $order_id = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Order created successfully. Proceeding to payment...'
    ]);
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>