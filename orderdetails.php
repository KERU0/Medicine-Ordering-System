<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';
require_admin_login();

$orderId = (int)($_GET['id'] ?? 0);
if ($orderId <= 0) {
    header('Location: orders.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT o.*, c.full_name, c.email, c.phone, c.address
     FROM orders o
     INNER JOIN customers c ON o.customer_id = c.customer_id
     WHERE o.order_id = :id
     LIMIT 1'
);
$stmt->execute([':id' => $orderId]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

$itemsStmt = $pdo->prepare(
    'SELECT oi.quantity, oi.unit_price, oi.subtotal, p.product_name, p.medicine_code
     FROM order_items oi
     INNER JOIN products p ON oi.product_id = p.product_id
     WHERE oi.order_id = :order_id'
);
$itemsStmt->execute([':order_id' => $orderId]);
$items = $itemsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - <?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Order Details: <?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8') ?></h1>
        <a href="orders.php" class="btn btn-outline-secondary">&larr; Back to Orders</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="h6 text-uppercase text-muted">Customer Information</h2>
                    <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($order['full_name'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($order['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-0"><strong>Address:</strong> <?= htmlspecialchars($order['address'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="col-md-6">
                    <h2 class="h6 text-uppercase text-muted">Order Information</h2>
                    <p class="mb-1"><strong>Order Date:</strong> <?= htmlspecialchars($order['order_date'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Fulfillment:</strong> <?= htmlspecialchars($order['fulfillment_type'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Delivery / Pickup Notes:</strong> <?= htmlspecialchars($order['delivery_details'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-0"><strong>Current Status:</strong> <span class="badge bg-primary"><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?></span></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Ordered Medicines</div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Medicine</th>
                        <th>Code</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($item['medicine_code'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center"><?= (int)$item['quantity'] ?></td>
                            <td class="text-end">PHP <?= number_format((float)$item['unit_price'], 2) ?></td>
                            <td class="text-end">PHP <?= number_format((float)$item['subtotal'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Grand Total</td>
                        <td class="text-end fw-bold">PHP <?= number_format((float)$order['total_amount'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</body>
</html>
