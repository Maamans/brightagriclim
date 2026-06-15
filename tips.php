<?php
require_once 'includes/auth.php';

$pageTitle = 'Farming Tips';
$user = currentUser();
$db = getDB();

$categories = [
    'crop_management' => 'Crop Management',
    'pest_control' => 'Pest Control',
    'irrigation' => 'Irrigation Techniques',
    'harvesting' => 'Harvesting Methods',
];

if ($user && $user['role'] === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? '';
        $content = trim($_POST['content'] ?? '');

        if ($title && $content && isset($categories[$category])) {
            $stmt = $db->prepare('INSERT INTO farming_tips (title, category, content) VALUES (?, ?, ?)');
            $stmt->execute([$title, $category, $content]);
            flash('success', 'Farming tip added.');
        }
        redirect('tips.php');
    }

    if ($action === 'delete') {
        $stmt = $db->prepare('DELETE FROM farming_tips WHERE id = ?');
        $stmt->execute([(int)($_POST['tip_id'] ?? 0)]);
        flash('success', 'Tip removed.');
        redirect('tips.php');
    }
}

$filter = $_GET['category'] ?? '';
if ($filter && isset($categories[$filter])) {
    $stmt = $db->prepare('SELECT * FROM farming_tips WHERE category = ? ORDER BY created_at DESC');
    $stmt->execute([$filter]);
} else {
    $stmt = $db->query('SELECT * FROM farming_tips ORDER BY created_at DESC');
}
$tips = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-book"></i> Farming Tips</h2>
            <p class="text-muted mb-0">Best practices for crop management, pest control, irrigation, and harvesting</p>
        </div>
        <?php if ($user && $user['role'] === 'admin'): ?>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addTipModal">
            <i class="bi bi-plus-lg"></i> Add Tip
        </button>
        <?php endif; ?>
    </div>

    <div class="mb-4">
        <a href="tips.php" class="btn btn-sm <?= !$filter ? 'btn-success' : 'btn-outline-success' ?> me-1">All</a>
        <?php foreach ($categories as $key => $label): ?>
        <a href="tips.php?category=<?= $key ?>" class="btn btn-sm <?= $filter === $key ? 'btn-success' : 'btn-outline-success' ?> me-1"><?= $label ?></a>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <?php foreach ($tips as $tip): ?>
        <div class="col-md-6">
            <div class="card tip-card h-100 shadow-sm border-0">
                <div class="card-body">
                    <span class="badge bg-success mb-2"><?= $categories[$tip['category']] ?></span>
                    <h5><?= sanitize($tip['title']) ?></h5>
                    <p class="text-muted"><?= nl2br(sanitize($tip['content'])) ?></p>
                </div>
                <?php if ($user && $user['role'] === 'admin'): ?>
                <div class="card-footer bg-white border-0">
                    <form method="POST" onsubmit="return confirm('Delete this tip?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="tip_id" value="<?= $tip['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($user && $user['role'] === 'admin'): ?>
<div class="modal fade" id="addTipModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Add Farming Tip</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <?php foreach ($categories as $key => $label): ?>
                            <option value="<?= $key ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="5" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Add Tip</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
