<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Dashboard';
$user = currentUser();
$db = getDB();

// Handle admin actions
if ($user['role'] === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'approve_user') {
        $stmt = $db->prepare('UPDATE users SET status = ? WHERE id = ? AND role = ?');
        $stmt->execute(['approved', (int)$_POST['user_id'], 'farmer']);
        flash('success', 'Farmer approved successfully.');
    } elseif ($action === 'reject_user') {
        $stmt = $db->prepare('UPDATE users SET status = ? WHERE id = ?');
        $stmt->execute(['rejected', (int)$_POST['user_id']]);
        flash('warning', 'User rejected.');
    } elseif ($action === 'suspend_user') {
        $stmt = $db->prepare('UPDATE users SET status = ?, warning_count = warning_count + 1 WHERE id = ?');
        $stmt->execute(['suspended', (int)$_POST['user_id']]);
        flash('warning', 'User account suspended.');
    } elseif ($action === 'activate_user') {
        $stmt = $db->prepare('UPDATE users SET status = ? WHERE id = ?');
        $stmt->execute(['approved', (int)$_POST['user_id']]);
        flash('success', 'User account activated.');
    } elseif ($action === 'warn_user') {
        $stmt = $db->prepare('UPDATE users SET warning_count = warning_count + 1, account_notes = CONCAT(IFNULL(account_notes, \'\'), \'\nWarning: \', ?) WHERE id = ?');
        $stmt->execute([$_POST['warning_reason'] ?? 'Policy violation', (int)$_POST['user_id']]);
        flash('warning', 'Warning sent to user.');
    } elseif ($action === 'delete_user') {
        $stmt = $db->prepare('DELETE FROM users WHERE id = ? AND role != \'admin\'');
        $stmt->execute([(int)$_POST['user_id']]);
        flash('danger', 'User account deleted.');
    }
    redirect('dashboard.php');
}

// Stats based on role
$stats = [];
if ($user['role'] === 'admin') {
    $stats['users'] = $db->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();
    $stats['pending'] = $db->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn();
    $stats['approved'] = $db->query("SELECT COUNT(*) FROM users WHERE status = 'approved' AND role != 'admin'")->fetchColumn();
    $stats['suspended'] = $db->query("SELECT COUNT(*) FROM users WHERE status = 'suspended'")->fetchColumn();
    $stats['products'] = $db->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $stats['grants'] = $db->query('SELECT COUNT(*) FROM grants')->fetchColumn();
    $stats['feedback'] = $db->query('SELECT COUNT(*) FROM feedback')->fetchColumn();
    $pendingUsers = $db->query("SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC")->fetchAll();
    $approvedUsers = $db->query("SELECT * FROM users WHERE status = 'approved' AND role != 'admin' ORDER BY created_at DESC")->fetchAll();
    $suspendedUsers = $db->query("SELECT * FROM users WHERE status = 'suspended' ORDER BY created_at DESC")->fetchAll();
} elseif ($user['role'] === 'farmer') {
    $stmt = $db->prepare('SELECT COUNT(*) FROM products WHERE farmer_id = ?');
    $stmt->execute([$user['id']]);
    $stats['products'] = $stmt->fetchColumn();
    $stmt = $db->prepare('SELECT COUNT(*) FROM grant_applications WHERE farmer_id = ?');
    $stmt->execute([$user['id']]);
    $stats['applications'] = $stmt->fetchColumn();
} else {
    $stats['products'] = $db->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $stats['farmers'] = $db->query("SELECT COUNT(*) FROM users WHERE role = 'farmer' AND status = 'approved'")->fetchColumn();
}

require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Dashboard</h2>
            <p class="text-muted mb-0">Welcome, <?= sanitize($user['full_name']) ?> (<?= ucfirst($user['role']) ?>)</p>
        </div>
        <span class="badge bg-success fs-6"><?= sanitize($user['district']) ?></span>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'access_denied'): ?>
    <div class="alert alert-warning">You do not have permission to access that page.</div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <?php if ($user['role'] === 'admin'): ?>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['users'] ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-warning">
                <div class="stat-value"><?= $stats['pending'] ?></div>
                <div class="stat-label">Pending Approval</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-success">
                <div class="stat-value"><?= $stats['approved'] ?></div>
                <div class="stat-label">Approved Users</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-info">
                <div class="stat-value"><?= $stats['suspended'] ?></div>
                <div class="stat-label">Suspended Users</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['products'] ?></div>
                <div class="stat-label">Products Listed</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['grants'] ?></div>
                <div class="stat-label">Active Grants</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['feedback'] ?></div>
                <div class="stat-label">Feedback Received</div>
            </div>
        </div>
        <?php elseif ($user['role'] === 'farmer'): ?>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['products'] ?></div>
                <div class="stat-label">My Products</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['applications'] ?></div>
                <div class="stat-label">Grant Applications</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-value"><i class="bi bi-check-circle text-success"></i></div>
                <div class="stat-label">Account Approved</div>
            </div>
        </div>
        <?php else: ?>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['products'] ?></div>
                <div class="stat-label">Products Available</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['farmers'] ?></div>
                <div class="stat-label">Registered Farmers</div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Quick Actions</h5>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-auto"><a href="products.php" class="btn btn-outline-success"><i class="bi bi-basket"></i> Products</a></div>
                <div class="col-auto"><a href="market-prices.php" class="btn btn-outline-success"><i class="bi bi-graph-up"></i> Market Prices</a></div>
                <div class="col-auto"><a href="tips.php" class="btn btn-outline-success"><i class="bi bi-book"></i> Farming Tips</a></div>
                <div class="col-auto"><a href="grants.php" class="btn btn-outline-success"><i class="bi bi-cash-coin"></i> Grants</a></div>
                <div class="col-auto"><a href="feedback.php" class="btn btn-outline-success"><i class="bi bi-chat-dots"></i> Feedback</a></div>
            </div>
        </div>
    </div>

    <?php if ($user['role'] === 'admin' && !empty($pendingUsers)): ?>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="bi bi-hourglass-split"></i> Pending Farmer Registrations</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>District</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingUsers as $pu): ?>
                        <tr>
                            <td><?= sanitize($pu['full_name']) ?></td>
                            <td><?= sanitize($pu['email']) ?></td>
                            <td><?= sanitize($pu['phone']) ?></td>
                            <td><?= sanitize($pu['district']) ?></td>
                            <td><?= date('M j, Y', strtotime($pu['created_at'])) ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="approve_user">
                                    <input type="hidden" name="user_id" value="<?= $pu['id'] ?>">
                                    <button class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="reject_user">
                                    <input type="hidden" name="user_id" value="<?= $pu['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger">Reject</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($user['role'] === 'admin' && !empty($approvedUsers)): ?>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-people"></i> Approved Farmers & Buyers</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>District</th>
                            <th>Warnings</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($approvedUsers as $au): ?>
                        <tr>
                            <td><?= sanitize($au['full_name']) ?></td>
                            <td><span class="badge bg-<?= $au['role'] === 'farmer' ? 'success' : 'info' ?>"><?= ucfirst($au['role']) ?></span></td>
                            <td><?= sanitize($au['email']) ?></td>
                            <td><?= sanitize($au['district']) ?></td>
                            <td>
                                <?php if ($au['warning_count'] > 0): ?>
                                <span class="badge bg-warning"><?= $au['warning_count'] ?> warnings</span>
                                <?php else: ?>
                                <span class="text-muted">None</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('M j, Y', strtotime($au['created_at'])) ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#warnModal<?= $au['id'] ?>">
                                        <i class="bi bi-exclamation-triangle"></i> Warn
                                    </button>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="suspend_user">
                                        <input type="hidden" name="user_id" value="<?= $au['id'] ?>">
                                        <button class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to suspend this user?')">
                                            <i class="bi bi-slash-circle"></i> Suspend
                                        </button>
                                    </form>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_id" value="<?= $au['id'] ?>">
                                        <button class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user? This cannot be undone.')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($user['role'] === 'admin' && !empty($suspendedUsers)): ?>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-lock"></i> Suspended Users</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Warnings</th>
                            <th>Suspended</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($suspendedUsers as $su): ?>
                        <tr>
                            <td><?= sanitize($su['full_name']) ?></td>
                            <td><span class="badge bg-<?= $su['role'] === 'farmer' ? 'success' : 'info' ?>"><?= ucfirst($su['role']) ?></span></td>
                            <td><?= sanitize($su['email']) ?></td>
                            <td><span class="badge bg-warning"><?= $su['warning_count'] ?> warnings</span></td>
                            <td><?= date('M j, Y', strtotime($su['created_at'])) ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="activate_user">
                                    <input type="hidden" name="user_id" value="<?= $su['id'] ?>">
                                    <button class="btn btn-sm btn-success">
                                        <i class="bi bi-check-circle"></i> Activate
                                    </button>
                                </form>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="delete_user">
                                    <input type="hidden" name="user_id" value="<?= $su['id'] ?>">
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Warning Modals -->
<?php if ($user['role'] === 'admin' && !empty($approvedUsers)): ?>
<?php foreach ($approvedUsers as $au): ?>
<div class="modal fade" id="warnModal<?= $au['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Warning to <?= sanitize($au['full_name']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="warn_user">
                    <input type="hidden" name="user_id" value="<?= $au['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Warning Reason</label>
                        <textarea name="warning_reason" class="form-control" rows="3" required placeholder="Enter the reason for this warning..."></textarea>
                    </div>
                    <div class="alert alert-warning small">
                        <i class="bi bi-exclamation-triangle"></i> This will add a warning to the user's account. Multiple warnings may lead to account suspension.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Send Warning</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
