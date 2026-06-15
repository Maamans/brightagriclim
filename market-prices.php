<?php
require_once 'includes/auth.php';

$pageTitle = 'Market Prices';
$user = currentUser();
$db = getDB();

if ($user && $user['role'] === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $productName = trim($_POST['product_name'] ?? '');
        $currentPrice = (float)($_POST['current_price'] ?? 0);
        $unit = trim($_POST['unit'] ?? 'kg');

        if ($productName && $currentPrice > 0) {
            $stmt = $db->prepare('INSERT INTO market_prices (product_name, current_price, unit, updated_by) VALUES (?, ?, ?, ?)');
            $stmt->execute([$productName, $currentPrice, $unit, $user['id']]);
            flash('success', 'Market price added.');
        }
        redirect('market-prices.php');
    }

    if ($action === 'update') {
        $id = (int)($_POST['price_id'] ?? 0);
        $currentPrice = (float)($_POST['current_price'] ?? 0);
        if ($id && $currentPrice > 0) {
            $stmt = $db->prepare('UPDATE market_prices SET current_price = ?, updated_by = ? WHERE id = ?');
            $stmt->execute([$currentPrice, $user['id'], $id]);
            flash('success', 'Price updated.');
        }
        redirect('market-prices.php');
    }

    if ($action === 'delete') {
        $stmt = $db->prepare('DELETE FROM market_prices WHERE id = ?');
        $stmt->execute([(int)($_POST['price_id'] ?? 0)]);
        flash('success', 'Price removed.');
        redirect('market-prices.php');
    }
}

$prices = $db->query('SELECT mp.*, u.full_name as updated_by_name FROM market_prices mp LEFT JOIN users u ON mp.updated_by = u.id ORDER BY mp.product_name')->fetchAll();

require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-graph-up-arrow"></i> Market Prices</h2>
            <p class="text-muted mb-0">Current agricultural commodity prices in Sierra Leone (Leones)</p>
        </div>
        <?php if ($user && $user['role'] === 'admin'): ?>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPriceModal">
            <i class="bi bi-plus-lg"></i> Add Price
        </button>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Current Price</th>
                            <th>Unit</th>
                            <th>Last Updated</th>
                            <?php if ($user && $user['role'] === 'admin'): ?><th>Actions</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prices as $i => $price): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= sanitize($price['product_name']) ?></strong></td>
                            <td class="text-success fw-bold">Le <?= number_format($price['current_price'], 2) ?></td>
                            <td><?= sanitize($price['unit']) ?></td>
                            <td>
                                <small><?= date('M j, Y g:i A', strtotime($price['updated_at'])) ?></small>
                                <?php if ($price['updated_by_name']): ?>
                                <br><small class="text-muted">by <?= sanitize($price['updated_by_name']) ?></small>
                                <?php endif; ?>
                            </td>
                            <?php if ($user && $user['role'] === 'admin'): ?>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#editPrice<?= $price['id'] ?>">Edit</button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Remove this price?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="price_id" value="<?= $price['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-4">
        <i class="bi bi-info-circle"></i>
        Prices are updated by administrators. Data is also available in open JSON format at
        <a href="api/export.php?type=market_prices" target="_blank">api/export.php?type=market_prices</a>
    </div>
</div>

<?php if ($user && $user['role'] === 'admin'): ?>
<?php foreach ($prices as $price): ?>
<div class="modal fade" id="editPrice<?= $price['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="price_id" value="<?= $price['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Update <?= sanitize($price['product_name']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">New Price (Le)</label>
                    <input type="number" name="current_price" class="form-control" step="0.01"
                           value="<?= $price['current_price'] ?>" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="addPriceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Add Market Price</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-8 mb-3">
                            <label class="form-label">Price (Le)</label>
                            <input type="number" name="current_price" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label">Unit</label>
                            <select name="unit" class="form-select">
                                <option value="kg">kg</option>
                                <option value="bag">bag</option>
                                <option value="litre">litre</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Add Price</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
