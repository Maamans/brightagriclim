<?php
require_once 'includes/auth.php';
$pageTitle = 'Database Schema';
require_once 'includes/header.php';

$tables = [
    'users' => [
        'description' => 'Stores all registered users (admin, farmers, buyers)',
        'columns' => ['id', 'full_name', 'phone', 'district', 'email', 'password', 'role', 'status', 'created_at'],
    ],
    'products' => [
        'description' => 'Agricultural products listed by farmers',
        'columns' => ['id', 'farmer_id', 'name', 'quantity', 'unit', 'price', 'location', 'image', 'created_at'],
    ],
    'market_prices' => [
        'description' => 'Current market prices managed by admin',
        'columns' => ['id', 'product_name', 'current_price', 'unit', 'updated_by', 'updated_at'],
    ],
    'farming_tips' => [
        'description' => 'Educational farming content by category',
        'columns' => ['id', 'title', 'category', 'content', 'created_at'],
    ],
    'grants' => [
        'description' => 'Grant opportunities posted by organizations/admin',
        'columns' => ['id', 'title', 'description', 'deadline', 'eligibility', 'posted_by', 'created_at'],
    ],
    'grant_applications' => [
        'description' => 'Farmer applications for grants',
        'columns' => ['id', 'grant_id', 'farmer_id', 'message', 'status', 'applied_at'],
    ],
    'feedback' => [
        'description' => 'User feedback and suggestions',
        'columns' => ['id', 'user_id', 'name', 'email', 'subject', 'message', 'created_at'],
    ],
];
?>

<div class="container py-4">
    <h2><i class="bi bi-database"></i> Database Tables</h2>
    <p class="text-muted mb-4">AgriConnect SL uses MySQL with 7 normalized tables. SQL schema: <code>database/schema.sql</code></p>

    <div class="row g-4">
        <?php foreach ($tables as $name => $info): ?>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-success text-white">
                    <strong><?= sanitize($name) ?></strong>
                </div>
                <div class="card-body">
                    <p class="text-muted small"><?= sanitize($info['description']) ?></p>
                    <table class="table table-sm table-bordered mb-0">
                        <thead><tr><th>Column</th></tr></thead>
                        <tbody>
                            <?php foreach ($info['columns'] as $col): ?>
                            <tr><td><code><?= sanitize($col) ?></code></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="alert alert-info mt-4">
        <strong>Entity Relationships:</strong>
        users → products (farmer_id) · users → grant_applications (farmer_id) ·
        grants → grant_applications (grant_id) · users → feedback (user_id)
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
