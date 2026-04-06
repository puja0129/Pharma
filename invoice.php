<?php
require_once 'includes/config.php';
requireLogin('invoice.php');

$order_id = (int) ($_GET['id'] ?? 0);
if (!$order_id)
    die("Invalid Order ID");

$user = getUser();

// Fetch order details
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? 
    LIMIT 1
");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order)
    die("Order not found.");

// Access Control: Only admin or owner can view the invoice
$is_owner = (int)$order['user_id'] === (int)$user['id'];
if (!isAdmin() && !$is_owner) {
    // If you are developing and need to see any invoice, you can temporarily comment out the next line
    die("Access Denied. This order belongs to another user.");
}

// Fetch items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

$subtotal = $order['total_amount'];
$delivery = ($subtotal > 499) ? 0 : 50;
$mrp_sum = 0;
foreach ($items as $item) {
    $mrp_sum += ($item['price'] * 1.25) * $item['quantity'];
}
$savings = $mrp_sum - ($order['total_amount'] - $delivery);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice ORD-<?= sprintf('%06d', $order_id) ?> - PharmaPlus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Inter', sans-serif;
        }

        .invoice-box {
            max-width: 800px;
            margin: 40px auto;
            padding: 40px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }

        .header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            color: #10b981;
        }

        .logo span {
            color: #064e3b;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: 800;
            text-transform: uppercase;
            color: #334155;
        }

        .table thead th {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            color: #64748b;
        }

        .font-monospace {
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        }

        @media print {
            body {
                background: none;
                margin: 0;
            }

            .invoice-box {
                box-shadow: none;
                margin: 0;
                width: 100%;
                max-width: 100%;
                border-radius: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="container no-print mt-4 text-center">
        <button onclick="window.print()" class="btn btn-primary px-4 py-2 fw-800 shadow-sm"><i
                class="fas fa-print me-2"></i> Print This Invoice</button>
    </div>

    <div class="invoice-box">
        <div class="header d-flex justify-content-between align-items-center">
            <div class="logo">Pharma<span>Plus</span></div>
            <div class="text-end">
                <h1 class="invoice-title mb-0">Invoice</h1>
                <p class="text-muted small mb-0">ORD-<?= sprintf('%06d', $order_id) ?></p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-6">
                <h6 class="text-uppercase text-muted small fw-800 mb-3">Billed To:</h6>
                <h5 class="fw-800 mb-1"><?= htmlspecialchars($order['customer_name']) ?></h5>
                <p class="text-secondary small mb-0"><?= htmlspecialchars($order['customer_email']) ?></p>
                <p class="text-secondary small"><?= htmlspecialchars($order['customer_phone']) ?></p>
            </div>
            <div class="col-6 text-end">
                <h6 class="text-uppercase text-muted small fw-800 mb-3">Order Details:</h6>
                <p class="mb-1"><strong>Order Date:</strong> <?= date('d M Y', strtotime($order['created_at'])) ?></p>
                <p class="mb-1"><strong>Status:</strong> <span
                        class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><?= $order['status'] ?></span>
                </p>
                <p class="mb-0"><strong>Payment:</strong> Prepaid (Razorpay)</p>
            </div>
        </div>

        <table class="table table-borderless align-middle">
            <thead>
                <tr>
                    <th width="50%">Description</th>
                    <th class="text-center">Rate</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr class="border-bottom">
                        <td class="py-3">
                            <strong class="d-block text-dark"><?= htmlspecialchars($item['product_name']) ?></strong>
                            <span class="text-muted small">HSN: 30049099</span>
                        </td>
                        <td class="text-center">₹<?= number_format($item['price'], 2) ?></td>
                        <td class="text-center"><?= $item['quantity'] ?></td>
                        <td class="text-end fw-700">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="row justify-content-end mt-4">
            <div class="col-md-5">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-600">Subtotal</span>
                    <span class="fw-700 text-dark">₹<?= number_format($subtotal - $delivery, 2) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-600">Delivery Fee</span>
                    <span
                        class="fw-700 text-dark"><?= $delivery > 0 ? '₹' . number_format($delivery, 2) : 'FREE' ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <span class="text-secondary fw-600">Taxes (IGST 12%)</span>
                    <span class="fw-700 text-dark">Included</span>
                </div>
                <div class="d-flex justify-content-between">
                    <h4 class="fw-800 text-dark">Total</h4>
                    <h4 class="fw-800 text-primary">₹<?= number_format($order['total_amount'], 2) ?></h4>
                </div>

                <?php if ($savings > 0): ?>
                    <div class="alert alert-success mt-4 py-2 text-center small fw-700">
                        You saved ₹<?= number_format($savings, 2) ?> on this order!
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-5 pt-4 border-top text-center">
            <p class="text-muted small mb-1">Generated by PharmaPlus Marketplace. This is a computer-generated invoice.
            </p>
            <p class="text-dark fw-700 small">Registered Pharmacy: License No. 20-21/MH-EZ-100234</p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>

</html>