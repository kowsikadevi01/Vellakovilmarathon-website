<?php
// admin.php - Simple admin panel
require_once 'config.php';

$pdo = getDBConnection();
$registrations = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT * FROM registrations ORDER BY created_at DESC");
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Registrations</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #003366; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Marathon Registrations (Total: <?php echo count($registrations); ?>)</h1>
    
    <table>
        <tr>
            <th>Reg ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Status</th>
        </tr>
        <?php foreach ($registrations as $reg): ?>
        <tr>
            <td><?php echo htmlspecialchars($reg['registration_id']); ?></td>
            <td><?php echo htmlspecialchars($reg['name']); ?></td>
            <td><?php echo htmlspecialchars($reg['category']); ?></td>
            <td>₹<?php echo number_format($reg['amount'], 2); ?></td>
            <td><?php echo $reg['created_at']; ?></td>
            <td><?php echo htmlspecialchars($reg['payment_status']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>