<?php
require_once 'includes/auth.php';

// Check if user is logged in and password change is required
if (!isLoggedIn() || !isset($_SESSION['password_change_required'])) {
    redirect('login.php');
}

$pageTitle = 'Change Password';
$user = currentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($newPassword)) {
        $error = 'Please enter a new password.';
    } elseif (strlen($newPassword) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $db = getDB();
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password and clear password_change_required flag
        $stmt = $db->prepare('UPDATE users SET password = ?, password_change_required = 0 WHERE id = ?');
        $stmt->execute([$hash, $user['id']]);
        
        // Clear session flag
        unset($_SESSION['password_change_required']);
        
        flash('success', 'Password changed successfully! Welcome to your dashboard.');
        redirect('dashboard.php');
    }
}

require_once 'includes/auth-header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock display-4 text-warning"></i>
                        <h2 class="mt-2">Change Your Password</h2>
                        <p class="text-muted">You must change your password to continue</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?= sanitize($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <div class="input-group">
                                <input type="password" name="new_password" id="newPassword" class="form-control" minlength="6" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" id="confirmPassword" class="form-control" minlength="6" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">Change Password</button>
                    </form>

                    <div class="mt-4 text-center">
                        <a href="logout.php" class="text-muted small">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/auth-footer.php'; ?>
