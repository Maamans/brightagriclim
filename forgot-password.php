<?php
require_once 'includes/auth.php';
require_once 'includes/email.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Forgot Password';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $db = getDB();
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            // Generate default password
            $defaultPassword = generateDefaultPassword();
            $hash = password_hash($defaultPassword, PASSWORD_DEFAULT);
            
            // Update user password and set password_change_required flag
            $stmt = $db->prepare('UPDATE users SET password = ?, password_change_required = 1 WHERE email = ?');
            $stmt->execute([$hash, $email]);
            
            if (sendDefaultPasswordEmail($email, $defaultPassword)) {
                $success = 'A new temporary password has been sent to your email. Please login with this password and you will be required to change it.';
            } else {
                $error = 'Failed to send password email. Please try again.';
            }
        } else {
            // Don't reveal if email exists or not for security
            $success = 'If an account exists with this email, a new password has been sent.';
        }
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
                        <i class="bi bi-key display-4 text-success"></i>
                        <h2 class="mt-2">Forgot Password</h2>
                        <p class="text-muted">Enter your email to receive a new temporary password</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?= sanitize($error) ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                    <div class="alert alert-success"><?= sanitize($success) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required
                                   value="<?= sanitize($_POST['email'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">Send New Password</button>
                    </form>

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

<?php require_once 'includes/auth-footer.php'; ?>
