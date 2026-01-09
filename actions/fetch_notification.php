<?php
// actions/fetch_notifications.php
header('Content-Type: application/json');

// Include your database connection
include "../includes/database.php"; 

$today = date('Y-m-d');
$oneMonthAway = date('Y-m-d', strtotime('+1 month'));

try {
    $stmt = $pdo->prepare("
        SELECT 
            si.stock_in_id,
            si.expiration_date,
            si.quantity,
            m.medicine_name,
            m.measurement,
            DATEDIFF(si.expiration_date, :today) AS days_until_expiry
        FROM stock_in si
        JOIN medicines m 
            ON si.medicine_id = m.medicine_id
        WHERE 
            si.expiration_date <= :oneMonthAway
        ORDER BY 
            si.expiration_date ASC
        LIMIT 100
    ");

    $stmt->execute([
        ':today' => $today,
        ':oneMonthAway' => $oneMonthAway
    ]);

    $criticalItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $notifications = [];

    foreach ($criticalItems as $item) {
        $days = (int)$item['days_until_expiry'];
        $quantity = (int)$item['quantity'];
        $medicineName = htmlspecialchars(
            $item['medicine_name'] . ' (' . $item['measurement'] . ')'
        );

        if ($days < 0) {
            $status = 'Expired';
            $message = "🚫 **ALREADY EXPIRED:** {$medicineName} ({$quantity} units) expired on " .
                       date('M j, Y', strtotime($item['expiration_date'])) . ".";
        } elseif ($days === 0) {
            $status = 'Expiring Today';
            $message = "⚠️ **EXPIRING TODAY!** {$medicineName} ({$quantity} units).";
        } elseif ($days <= 30) {
            $status = 'Expiring Soon';
            $message = "🔔 **Expiring Soon:** {$medicineName} ({$quantity} units) expires in {$days} days.";
        } else {
            continue; // Safety fallback
        }

        $notifications[] = [
            'id' => $item['stock_in_id'],
            'status' => $status,
            'message' => $message,
            'date' => $item['expiration_date']
        ];
    }

    echo json_encode([
        'success' => true,
        'count' => count($notifications),
        'notifications' => $notifications
    ]);

} catch (PDOException $e) {
    error_log("Notification Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error.'
    ]);
}
?>