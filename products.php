<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';
require_admin_login();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $code     = trim($_POST['medicine_code'] ?? '');
        $name     = trim($_POST['product_name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $desc     = trim($_POST['description'] ?? '');
        $price    = (float)($_POST['price'] ?? 0);
        $stock    = (int)($_POST['stock_qty'] ?? 0);
        $avail    = ($stock > 0 && ($_POST['availability'] ?? 'Available') === 'Available') ? 'Available' : 'Out of Stock';

        if ($code === '' || $name === '' || $category === '' || $desc === '' || $price <= 0 || $stock < 0) {
            $error = 'Please complete all medicine fields with valid positive values.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO products (medicine_code, product_name, category, description, price, stock_qty, availability)
                     VALUES (:code, :name, :category, :description, :price, :stock_qty, :availability)'
                );
                $stmt->execute([
                    ':code'         => $code,
                    ':name'         => $name,
                    ':category'     => $category,
                    ':description'  => $desc,
                    ':price'        => $price,
                    ':stock_qty'    => $stock,
                    ':availability' => $avail,
                ]);
                $message = 'New medicine added to the catalog.';
            } catch (PDOException $e) {
                $error = 'Could not add medicine (ensure the medicine code is unique).';
            }
        }
    } elseif ($action === 'update_stock') {
        $pid   = (int)($_POST['product_id'] ?? 0);
        $stock = max(0, (int)($_POST['stock_qty'] ?? 0));
        $price = (float)($_POST['price'] ?? 0);
        $avail = ($_POST['availability'] ?? 'Available') === 'Available' && $stock > 0 ? 'Available' : 'Out of Stock';

        if ($pid > 0 && $price > 0) {
            $stmt = $pdo->prepare(
                'UPDATE products
                 SET price = :price, stock_qty = :stock_qty, availability = :availability
                 WHERE product_id = :id'
            );
            $stmt->execute([
                ':price'        => $price,
                ':stock_qty'    => $stock,
                ':availability' => $avail,
                ':id'           => $pid,
            ]);
            $message = 'Medicine inventory updated.';
        } else {
            $error = 'Invalid price or product ID.';
        }
    }
}

$products = $pdo->query('SELECT * FROM products ORDER BY product_id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medicines - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="orders.php">Admin &mdash; Medicine Ordering System</a>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-light btn-sm" href="orders.php">Orders</a>
            <a class="btn btn-outline-light btn-sm" href="products.php">Medicines</a>
            <a class="btn btn-outline-warning btn-sm" href="../index.php">Storefront</a>
            <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<main class="container mb-5">
    <h1 class="h3 mb-3">Medicine Catalog &amp; Stock Management</h1>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Add New Medicine</div>
        <div class="card-body">
            <form method="POST" action="products.php" class="row g-3">
                <input type="hidden" name="action" value="add">
                <div class="col-md-3">
                    <label class="form-label">Medicine Code *</label>
                    <input type="text" name="medicine_code" class="form-control" placeholder="MED-008" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Medicine Name *</label>
                    <input type="text" name="product_name" class="form-control" placeholder="Ibuprofen 200mg Tablet (Box of 10)" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category *</label>
                    <input type="text" name="category" class="form-control" placeholder="Pain & Fever Relief" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description *</label>
                    <input type="text" name="description" class="form-control" placeholder="Dosage form, strength, and brief usage note" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Price (PHP) *</label>
                    <input type="number" step="0.01" min="0.01" name="price" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Stock Qty *</label>
                    <input type="number" min="0" name="stock_qty" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Availability</label>
                    <select name="availability" class="form-select">
                        <option value="Available">Available</option>
                        <option value="Out of Stock">Out of Stock</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Medicine</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Medicine</th>
                        <th>Price (PHP)</th>
                        <th>Stock</th>
                        <th>Availability</th>
                        <th class="text-end">Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td><?= htmlspecialchars($prod['medicine_code'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($prod['product_name'], ENT_QUOTES, 'UTF-8') ?></div>
                                <small class="text-muted"><?= htmlspecialchars($prod['category'], ENT_QUOTES, 'UTF-8') ?></small>
                            </td>
                            <td style="max-width: 240px;">
                                <form method="POST" action="products.php" class="d-flex gap-1 align-items-center">
                                    <input type="hidden" name="action" value="update_stock">
                                    <input type="hidden" name="product_id" value="<?= (int)$prod['product_id'] ?>">
                                    <input type="number" step="0.01" min="0.01" name="price" value="<?= htmlspecialchars((string)$prod['price'], ENT_QUOTES, 'UTF-8') ?>" class="form-control form-control-sm" style="width: 95px;">
                            </td>
                            <td>
                                    <input type="number" min="0" name="stock_qty" value="<?= (int)$prod['stock_qty'] ?>" class="form-control form-control-sm" style="width: 80px;">
                            </td>
                            <td>
                                    <select name="availability" class="form-select form-select-sm" style="width: 130px;">
                                        <option value="Available" <?= $prod['availability'] === 'Available' ? 'selected' : '' ?>>Available</option>
                                        <option value="Out of Stock" <?= $prod['availability'] === 'Out of Stock' ? 'selected' : '' ?>>Out of Stock</option>
                                    </select>
                            </td>
                            <td class="text-end">
                                    <button type="submit" class="btn btn-sm btn-dark">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
