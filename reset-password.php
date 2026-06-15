<?php
require_once 'includes/auth.php';
require_once 'includes/email.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Reset Password';
$error = '';
$success = '';
$token = trim($_GET['token'] ?? '');

// Verify token
$resetData = verifyResetToken($token);

if (!$resetData) {
    $error = 'Invalid or expired reset link. Please request a new password reset.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $resetData) {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($password)) {
        $error = 'Please enter a new password.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        if (updateUserPassword($resetData['email'], $password)) {
            markResetTokenUsed($resetData['id']);
            flash('success', 'Password reset successfully! You can now login with your new password.');
            redirect('login.php');
        } else {
            $error = 'Failed to reset password. Please try again.';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-lock display-4 text-success"></i>
                        <h2 class="mt-2">Reset Password</h2>
                        <p class="text-muted">Enter your new password</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?= sanitize($error) ?></div>
                    <?php endif; ?>

                    <?php if (!$resetData): ?>
                    <div class="text-center">
                        <a href="forgot-password.php" class="btn btn-success">Request New Reset Link</a>
                    </div>
                    <?php else: ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">Reset Password</button>
                    </form>
                    <?php endif; ?>

                    <div class="mt-4 text-center">
                        <a href="login.php" class="text-muted small">
                            <i class="bi bi-arrow-left me-1"></i> Back to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
