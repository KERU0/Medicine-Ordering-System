<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/layout.php';

$lastOrder = $_SESSION['last_order'] ?? null;
unset($_SESSION['last_order']);

$order = null;
$items = [];

if ($lastOrder && !empty($lastOrder['order_number'])) {
    $stmt = $pdo->prepare(
        'SELECT o.*, c.full_name, c.email, c.phone, c.address
         FROM orders o
         INNER JOIN customers c ON o.customer_id = c.customer_id
         WHERE o.order_number = :order_number
         LIMIT 1'
    );
    $stmt->execute([':order_number' => $lastOrder['order_number']]);
    $order = $stmt->fetch();

    if ($order) {
        $itemStmt = $pdo->prepare(
            'SELECT oi.quantity, oi.unit_price, oi.subtotal, p.product_name, p.medicine_code
             FROM order_items oi
             INNER JOIN products p ON oi.product_id = p.product_id
             WHERE oi.order_id = :order_id'
        );
        $itemStmt->execute([':order_id' => (int)$order['order_id']]);
        $items = $itemStmt->fetchAll();
    }
}

$cartCount = isset($_SESSION['cart']) && is_array($_SESSION['cart'])
    ? array_sum(array_map('intval', $_SESSION['cart']))
    : 0;

render_header('Order Confirmation', $cartCount);
?>

<?php if (!$order): ?>
    <div class="alert alert-warning">
        No recent order confirmation was found in this session.
    </div>
    <a href="index.php" class="btn btn-primary">Return to Medicine Catalog</a>
<?php else: ?>
    <div class="alert alert-success">
        <strong>Order Saved:</strong> Your order has been recorded in the database under reference
        <strong><?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8') ?></strong>.
    </div>

    <?php if (!empty($lastOrder['email_sent'])): ?>
        <div class="alert alert-info">
            <strong>Email Notification Sent:</strong> <?= htmlspecialchars($lastOrder['email_message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            <strong>Email Notification Notice:</strong> <?= htmlspecialchars($lastOrder['email_message'] ?? 'Your order is saved in the database, but the confirmation email could not be delivered.', ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            Order Summary &mdash; <?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Customer:</strong> <?= htmlspecialchars($order['full_name'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($order['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-0"><strong>Contact:</strong> <?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Order Date:</strong> <?= htmlspecialchars($order['order_date'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Fulfillment:</strong> <?= htmlspecialchars($order['fulfillment_type'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($order['delivery_details'] ?? '', ENT_QUOTES, 'UTF-8') ?>)</p>
                    <p class="mb-0"><strong>Status:</strong> <span class="badge bg-secondary"><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?></span></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Medicine</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?>
                                    <small class="text-muted">(<?= htmlspecialchars($item['medicine_code'], ENT_QUOTES, 'UTF-8') ?>)</small>
                                </td>
                                <td class="text-center"><?= (int)$item['quantity'] ?></td>
                                <td class="text-end">PHP <?= number_format((float)$item['unit_price'], 2) ?></td>
                                <td class="text-end">PHP <?= number_format((float)$item['subtotal'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Amount</td>
                            <td class="text-end fw-bold">PHP <?= number_format((float)$order['total_amount'], 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <a href="index.php" class="btn btn-primary">Place Another Order</a>
<?php endif; ?>

<?php render_footer(); ?><?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/layout.php';

$lastOrder = $_SESSION['last_order'] ?? null;
unset($_SESSION['last_order']);

$order = null;
$items = [];

if ($lastOrder && !empty($lastOrder['order_number'])) {
    $stmt = $pdo->prepare(
        'SELECT o.*, c.full_name, c.email, c.phone, c.address
         FROM orders o
         INNER JOIN customers c ON o.customer_id = c.customer_id
         WHERE o.order_number = :order_number
         LIMIT 1'
    );
    $stmt->execute([':order_number' => $lastOrder['order_number']]);
    $order = $stmt->fetch();

    if ($order) {
        $itemStmt = $pdo->prepare(
            'SELECT oi.quantity, oi.unit_price, oi.subtotal, p.product_name, p.medicine_code
             FROM order_items oi
             INNER JOIN products p ON oi.product_id = p.product_id
             WHERE oi.order_id = :order_id'
        );
        $itemStmt->execute([':order_id' => (int)$order['order_id']]);
        $items = $itemStmt->fetchAll();
    }
}

$cartCount = isset($_SESSION['cart']) && is_array($_SESSION['cart'])
    ? array_sum(array_map('intval', $_SESSION['cart']))
    : 0;

render_header('Order Confirmation', $cartCount);
?>

<?php if (!$order): ?>
    <div class="alert alert-warning">
        No recent order confirmation was found in this session.
    </div>
    <a href="index.php" class="btn btn-primary">Return to Medicine Catalog</a>
<?php else: ?>
    <div class="alert alert-success">
        <strong>Order Saved:</strong> Your order has been recorded in the database under reference
        <strong><?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8') ?></strong>.
    </div>

    <?php if (!empty($lastOrder['email_sent'])): ?>
        <div class="alert alert-info">
            <strong>Email Notification Sent:</strong> <?= htmlspecialchars($lastOrder['email_message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            <strong>Email Notification Notice:</strong> <?= htmlspecialchars($lastOrder['email_message'] ?? 'Your order is saved in the database, but the confirmation email could not be delivered.', ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            Order Summary &mdash; <?= htmlspecialchars($order['order_number'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Customer:</strong> <?= htmlspecialchars($order['full_name'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($order['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-0"><strong>Contact:</strong> <?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Order Date:</strong> <?= htmlspecialchars($order['order_date'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Fulfillment:</strong> <?= htmlspecialchars($order['fulfillment_type'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($order['delivery_details'] ?? '', ENT_QUOTES, 'UTF-8') ?>)</p>
                    <p class="mb-0"><strong>Status:</strong> <span class="badge bg-secondary"><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?></span></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Medicine</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?>
                                    <small class="text-muted">(<?= htmlspecialchars($item['medicine_code'], ENT_QUOTES, 'UTF-8') ?>)</small>
                                </td>
                                <td class="text-center"><?= (int)$item['quantity'] ?></td>
                                <td class="text-end">PHP <?= number_format((float)$item['unit_price'], 2) ?></td>
                                <td class="text-end">PHP <?= number_format((float)$item['subtotal'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Amount</td>
                            <td class="text-end fw-bold">PHP <?= number_format((float)$order['total_amount'], 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <a href="index.php" class="btn btn-primary">Place Another Order</a>
<?php endif; ?>

<?php render_footer(); ?>
