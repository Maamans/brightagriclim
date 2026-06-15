<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'pending') {
                $error = 'Your account is pending admin approval.';
            } elseif ($user['status'] === 'rejected') {
                $error = 'Your account has been rejected. Contact support.';
            } elseif (!$user['email_verified']) {
                $error = 'Please verify your email address before logging in. <a href="verify-otp.php?email=' . urlencode($email) . '">Click here to verify</a>';
            } elseif ($user['password_change_required']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['password_change_required'] = true;
                redirect('change-password.php');
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                flash('success', 'Welcome back, ' . $user['full_name'] . '!');
                redirect('dashboard.php');
            }
        } else {
            $error = 'Invalid email or password.';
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
                        <i class="bi bi-person-circle display-4 text-success"></i>
                        <h2 class="mt-2">Login</h2>
                        <p class="text-muted">Access your AgriConnect SL account</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?= sanitize($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required
                                   value="<?= sanitize($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="loginPassword" class="form-control" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('loginPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">Login</button>
                    </form>

                    <div class="mt-4 p-3 bg-light rounded small">
                        <strong>Admin Login:</strong><br>
                        Email: admin@agriconnect.sl<br>
                        Password: admin123 (after running install.php)
                    </div>

                    <div class="mt-3 text-center">
                        <a href="forgot-password.php" class="text-muted small">Forgot Password?</a>
                    </div>

                    <p class="text-center mt-3 mb-0">
                        No account? <a href="register.php">Register here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/auth-footer.php'; ?>
