<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Products';
$user = currentUser();
$db = getDB();
$errors = [];

// Ensure uploads directory exists
$uploadDir = __DIR__ . '/uploads/products/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' && in_array($user['role'], ['farmer', 'admin'], true)) {
        $name = trim($_POST['name'] ?? '');
        $quantity = (float)($_POST['quantity'] ?? 0);
        $unit = trim($_POST['unit'] ?? 'kg');
        $price = (float)($_POST['price'] ?? 0);
        $location = trim($_POST['location'] ?? '');

        if (empty($name) || $quantity <= 0 || $price <= 0 || empty($location)) {
            flash('danger', 'Please fill all product fields correctly.');
        } else {
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                    $filename = uniqid('prod_') . '.' . $ext;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                        $imagePath = 'uploads/products/' . $filename;
                    }
                }
            }

            $farmerId = ($user['role'] === 'admin' && !empty($_POST['farmer_id']))
                ? (int)$_POST['farmer_id'] : $user['id'];

            $stmt = $db->prepare('INSERT INTO products (farmer_id, name, quantity, unit, price, location, image) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$farmerId, $name, $quantity, $unit, $price, $location, $imagePath]);
            flash('success', 'Product added successfully.');
        }
        redirect('products.php');
    }

    if ($action === 'delete') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $stmt = $db->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product && ($user['role'] === 'admin' || $product['farmer_id'] == $user['id'])) {
            if ($product['image'] && file_exists(__DIR__ . '/' . $product['image'])) {
                unlink(__DIR__ . '/' . $product['image']);
            }
            $stmt = $db->prepare('DELETE FROM products WHERE id = ?');
            $stmt->execute([$productId]);
            flash('success', 'Product deleted.');
        }
        redirect('products.php');
    }

    if ($action === 'edit' && in_array($user['role'], ['farmer', 'admin'], true)) {
        $productId = (int)($_POST['product_id'] ?? 0);
        $stmt = $db->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product && ($user['role'] === 'admin' || $product['farmer_id'] == $user['id'])) {
            $name = trim($_POST['name'] ?? '');
            $quantity = (float)($_POST['quantity'] ?? 0);
            $unit = trim($_POST['unit'] ?? 'kg');
            $price = (float)($_POST['price'] ?? 0);
            $location = trim($_POST['location'] ?? '');

            $imagePath = $product['image'];
            if (!empty($_FILES['image']['name'])) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                    $filename = uniqid('prod_') . '.' . $ext;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                        if ($imagePath && file_exists(__DIR__ . '/' . $imagePath)) {
                            unlink(__DIR__ . '/' . $imagePath);
                        }
                        $imagePath = 'uploads/products/' . $filename;
                    }
                }
            }

            $stmt = $db->prepare('UPDATE products SET name=?, quantity=?, unit=?, price=?, location=?, image=? WHERE id=?');
            $stmt->execute([$name, $quantity, $unit, $price, $location, $imagePath, $productId]);
            flash('success', 'Product updated.');
        }
        redirect('products.php');
    }
}

// Fetch products
if ($user['role'] === 'farmer') {
    $stmt = $db->prepare('SELECT p.*, u.full_name as farmer_name, u.phone as farmer_phone FROM products p JOIN users u ON p.farmer_id = u.id WHERE p.farmer_id = ? ORDER BY p.created_at DESC');
    $stmt->execute([$user['id']]);
} else {
    $stmt = $db->query('SELECT p.*, u.full_name as farmer_name, u.phone as farmer_phone, u.email as farmer_email FROM products p JOIN users u ON p.farmer_id = u.id ORDER BY p.created_at DESC');
}
$products = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-basket"></i> Product Management</h2>
            <p class="text-muted mb-0">
                <?php if ($user['role'] === 'farmer'): ?>Manage your agricultural products
                <?php elseif ($user['role'] === 'buyer'): ?>Browse products from Sierra Leone farmers
                <?php else: ?>View and manage all listed products<?php endif; ?>
            </p>
        </div>
        <?php if (in_array($user['role'], ['farmer', 'admin'], true)): ?>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg"></i> Add Product
        </button>
        <?php endif; ?>
    </div>

    <?php if (empty($products)): ?>
    <div class="text-center py-5">
        <i class="bi bi-basket display-1 text-muted"></i>
        <p class="text-muted mt-3">No products listed yet.</p>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($products as $product): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card product-card h-100 shadow-sm border-0">
                <?php if ($product['image']): ?>
                <img src="<?= sanitize($product['image']) ?>" class="card-img-top product-img" alt="<?= sanitize($product['name']) ?>">
                <?php else: ?>
                <div class="product-img-placeholder"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= sanitize($product['name']) ?></h5>
                    <p class="card-text">
                        <strong class="text-success">Le <?= number_format($product['price'], 2) ?></strong>
                        / <?= sanitize($product['unit']) ?><br>
                        <small class="text-muted">Qty: <?= number_format($product['quantity'], 2) ?> <?= sanitize($product['unit']) ?></small><br>
                        <small><i class="bi bi-geo-alt"></i> <?= sanitize($product['location']) ?></small>
                    </p>
                    <hr>
                    <small class="text-muted">
                        <i class="bi bi-person"></i> <?= sanitize($product['farmer_name']) ?><br>
                        <?php if ($user['role'] === 'buyer' || $user['role'] === 'admin'): ?>
                        <i class="bi bi-telephone"></i> <?= sanitize($product['farmer_phone']) ?>
                        <?php if (isset($product['farmer_email'])): ?>
                        <br><i class="bi bi-envelope"></i> <?= sanitize($product['farmer_email']) ?>
                        <?php endif; ?>
                        <?php endif; ?>
                    </small>
                </div>
                <?php if ($user['role'] === 'farmer' || $user['role'] === 'admin'): ?>
                <?php if ($user['role'] === 'admin' || $product['farmer_id'] == $user['id']): ?>
                <div class="card-footer bg-white border-0 d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary flex-fill" data-bs-toggle="modal"
                            data-bs-target="#editModal<?= $product['id'] ?>">Edit</button>
                    <form method="POST" class="flex-fill" onsubmit="return confirm('Delete this product?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger w-100">Delete</button>
                    </form>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($user['role'] === 'farmer' || $user['role'] === 'admin'): ?>
        <!-- Edit Modal -->
        <div class="modal fade" id="editModal<?= $product['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Product</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" value="<?= sanitize($product['name']) ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" class="form-control" step="0.01" value="<?= $product['quantity'] ?>" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Unit</label>
                                    <select name="unit" class="form-select">
                                        <option value="kg" <?= $product['unit'] === 'kg' ? 'selected' : '' ?>>kg</option>
                                        <option value="bag" <?= $product['unit'] === 'bag' ? 'selected' : '' ?>>bag</option>
                                        <option value="litre" <?= $product['unit'] === 'litre' ? 'selected' : '' ?>>litre</option>
                                        <option value="piece" <?= $product['unit'] === 'piece' ? 'selected' : '' ?>>piece</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Price (Le)</label>
                                <input type="number" name="price" class="form-control" step="0.01" value="<?= $product['price'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" value="<?= sanitize($product['location']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Image (optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php if (in_array($user['role'], ['farmer', 'admin'], true)): ?>
<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Rice, Cassava" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Unit</label>
                            <select name="unit" class="form-select">
                                <option value="kg">kg</option>
                                <option value="bag">bag</option>
                                <option value="litre">litre</option>
                                <option value="piece">piece</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (Le)</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="District or village" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
