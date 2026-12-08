<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';
require_admin_login();

$allowedStatuses = ['Pending', 'Confirmed', 'Processing', 'Completed', 'Cancelled'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId   = (int)($_POST['order_id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';

    if ($orderId <= 0 || !in_array($newStatus, $allowedStatuses, true)) {
        $error = 'Invalid order or status selection.';
    } else {
        $stmt = $pdo->prepare('UPDATE orders SET status = :status WHERE order_id = :order_id');
        $stmt->execute([
            ':status'   => $newStatus,
            ':order_id' => $orderId,
        ]);
        $message = 'Order status updated successfully.';
    }
}

$ordersStmt = $pdo->query(
    'SELECT o.order_id, o.order_number, o.order_date, o.fulfillment_type, o.total_amount, o.status, o.email_sent,
            c.full_name, c.email, c.phone
     FROM orders o
     INNER JOIN customers c ON o.customer_id = c.customer_id
     ORDER BY o.order_date DESC, o.order_id DESC'
);
$orders = $ordersStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="orders.php">Admin &mdash; Medicine Ordering System</a>
        <div class="d-flex gap-2 align-items-center">
            <a class="btn btn-outline-light btn-sm" href="orders.php">Orders</a>
            <a class="btn btn-outline-light btn-sm" href="products.php">Medicines</a>
            <a class="btn btn-outline-warning btn-sm" href="../index.php">Storefront</a>
            <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<main class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Customer Orders</h1>
        <span class="text-muted small">Logged in as <strong><?= htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8') ?></strong></span>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Fulfillment</th>
                        <th class="text-end">Total</th>
                        <th>Email</th>
                        <th>Status &amp; Update</th>
                        <th class="text-end">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No orders recorded yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($ord['order_number'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div><?= htmlspecialchars($ord['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($ord['email'], ENT_QUOTES, 'UTF-8') ?></small>
                                </td>
                                <td class="small"><?= htmlspecialchars($ord['order_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="small"><?= htmlspecialchars($ord['fulfillment_type'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end fw-semibold">PHP <?= number_format((float)$ord['total_amount'], 2) ?></td>
                                <td>
                                    <?php if ((int)$ord['email_sent'] === 1): ?>
                                        <span class="badge bg-success">Sent</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Not Sent</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" action="orders.php" class="d-flex gap-1">
                                        <input type="hidden" name="order_id" value="<?= (int)$ord['order_id'] ?>">
                                        <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                            <?php foreach ($allowedStatuses as $st): ?>
                                                <option value="<?= $st ?>" <?= $ord['status'] === $st ? 'selected' : '' ?>>
                                                    <?= $st ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <a href="order_details.php?id=<?= (int)$ord['order_id'] ?>" class="btn btn-sm btn-outline-dark">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
