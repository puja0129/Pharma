<?php
require_once '../includes/config.php';
requireAdmin();

// Set CSV Headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=PharmaPlus_Orders_' . date('Y-m-d') . '.csv');

// Open PHP temp output stream
$output = fopen('php://output', 'w');

// CSV Column Headers
fputcsv($output, ['Order ID', 'Date', 'Customer Name', 'Email', 'Phone', 'Items', 'Total Amount', 'Status']);

// Fetch Orders
$stmt = $pdo->query("
    SELECT o.id, o.created_at, u.name as customer_name, u.email, u.phone, o.total_amount, o.status,
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        'ORD-' . str_pad($row['id'], 6, '0', STR_PAD_LEFT),
        date('Y-m-d H:i', strtotime($row['created_at'])),
        $row['customer_name'] ?? 'Guest',
        $row['email'] ?? 'N/A',
        $row['phone'] ?? 'N/A',
        $row['items_count'] . ' Items',
        'INR ' . number_format($row['total_amount'], 2),
        $row['status']
    ]);
}

fclose($output);
exit;
