<?php
require_once 'includes/auth.php';

$pageTitle = 'Grant Opportunities';
$user = currentUser();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_grant' && $user && $user['role'] === 'admin') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $deadline = $_POST['deadline'] ?? '';
        $eligibility = trim($_POST['eligibility'] ?? '');

        if ($title && $description && $deadline && $eligibility) {
            $stmt = $db->prepare('INSERT INTO grants (title, description, deadline, eligibility, posted_by) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$title, $description, $deadline, $eligibility, $user['id']]);
            flash('success', 'Grant posted successfully.');
        }
        redirect('grants.php');
    }

    if ($action === 'apply') {
        if (!$user || $user['role'] !== 'farmer') {
            flash('warning', 'Please login as a farmer to apply for grants.');
            redirect('login.php');
        }
        $grantId = (int)($_POST['grant_id'] ?? 0);
        $message = trim($_POST['message'] ?? '');

        $stmt = $db->prepare('SELECT id FROM grant_applications WHERE grant_id = ? AND farmer_id = ?');
        $stmt->execute([$grantId, $user['id']]);
        if ($stmt->fetch()) {
            flash('warning', 'You have already applied for this grant.');
        } else {
            $stmt = $db->prepare('INSERT INTO grant_applications (grant_id, farmer_id, message) VALUES (?, ?, ?)');
            $stmt->execute([$grantId, $user['id'], $message]);
            flash('success', 'Grant application submitted successfully.');
        }
        redirect('grants.php');
    }

    if ($action === 'delete_grant' && $user && $user['role'] === 'admin') {
        $stmt = $db->prepare('DELETE FROM grants WHERE id = ?');
        $stmt->execute([(int)($_POST['grant_id'] ?? 0)]);
        flash('success', 'Grant removed.');
        redirect('grants.php');
    }
}

$grants = $db->query('SELECT g.*, u.full_name as posted_by_name FROM grants g LEFT JOIN users u ON g.posted_by = u.id ORDER BY g.deadline ASC')->fetchAll();

$myApplications = [];
if ($user && $user['role'] === 'farmer') {
    $stmt = $db->prepare('SELECT grant_id FROM grant_applications WHERE farmer_id = ?');
    $stmt->execute([$user['id']]);
    $myApplications = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-cash-coin"></i> Grant Opportunities</h2>
            <p class="text-muted mb-0">Agricultural grants and support programs for Sierra Leone farmers</p>
        </div>
        <?php if ($user && $user['role'] === 'admin'): ?>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addGrantModal">
            <i class="bi bi-plus-lg"></i> Post Grant
        </button>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php foreach ($grants as $grant):
            $isExpired = strtotime($grant['deadline']) < strtotime('today');
            $hasApplied = in_array($grant['id'], $myApplications);
        ?>
        <div class="col-md-6">
            <div class="card grant-card h-100 shadow-sm border-0 <?= $isExpired ? 'opacity-75' : '' ?>">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title"><?= sanitize($grant['title']) ?></h5>
                        <?php if ($isExpired): ?>
                        <span class="badge bg-secondary">Expired</span>
                        <?php else: ?>
                        <span class="badge bg-success">Open</span>
                        <?php endif; ?>
                    </div>
                    <p class="card-text"><?= sanitize($grant['description']) ?></p>
                    <div class="grant-meta">
                        <p class="mb-1"><i class="bi bi-calendar-event text-danger"></i>
                            <strong>Deadline:</strong> <?= date('F j, Y', strtotime($grant['deadline'])) ?></p>
                        <p class="mb-1"><i class="bi bi-check2-square text-primary"></i>
                            <strong>Eligibility:</strong> <?= sanitize($grant['eligibility']) ?></p>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 d-flex gap-2">
                    <?php if ($user && $user['role'] === 'farmer' && !$isExpired): ?>
                        <?php if ($hasApplied): ?>
                        <button class="btn btn-secondary btn-sm" disabled>Already Applied</button>
                        <?php else: ?>
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                data-bs-target="#applyModal<?= $grant['id'] ?>">Apply Now</button>
                        <?php endif; ?>
                    <?php elseif (!$user && !$isExpired): ?>
                        <a href="login.php" class="btn btn-success btn-sm">Login to Apply</a>
                    <?php endif; ?>
                    <?php if ($user && $user['role'] === 'admin'): ?>
                    <form method="POST" onsubmit="return confirm('Delete this grant?')">
                        <input type="hidden" name="action" value="delete_grant">
                        <input type="hidden" name="grant_id" value="<?= $grant['id'] ?>">
                        <button class="btn btn-outline-danger btn-sm">Delete</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($user && $user['role'] === 'farmer' && !$isExpired && !$hasApplied): ?>
        <div class="modal fade" id="applyModal<?= $grant['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST">
                        <input type="hidden" name="action" value="apply">
                        <input type="hidden" name="grant_id" value="<?= $grant['id'] ?>">
                        <div class="modal-header">
                            <h5 class="modal-title">Apply: <?= sanitize($grant['title']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Why should you receive this grant?</label>
                                <textarea name="message" class="form-control" rows="4" required
                                          placeholder="Describe your farm, needs, and how the grant will help..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($user && $user['role'] === 'admin'): ?>
<div class="modal fade" id="addGrantModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add_grant">
                <div class="modal-header">
                    <h5 class="modal-title">Post New Grant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Grant Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Eligibility</label>
                        <textarea name="eligibility" class="form-control" rows="2" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Post Grant</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
