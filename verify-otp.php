<?php
require_once 'includes/auth.php';
require_once 'includes/email.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Verify Email';
$email = trim($_GET['email'] ?? '');
$error = '';
$success = '';

if (empty($email)) {
    redirect('register.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp'] ?? '');
    
    if (empty($otp)) {
        $error = 'Please enter the OTP.';
    } elseif (strlen($otp) !== 6) {
        $error = 'OTP must be 6 digits.';
    } else {
        if (verifyOTP($email, $otp)) {
            if (markEmailVerified($email)) {
                flash('success', 'Email verified successfully! You can now login.');
                redirect('login.php');
            } else {
                $error = 'Failed to verify email. Please try again.';
            }
        } else {
            $error = 'Invalid or expired OTP. Please try again.';
        }
    }
}

// Handle resend OTP
if (isset($_GET['resend'])) {
    $otp = generateOTP();
    storeOTP($email, $otp);
    
    if (sendOTPEmail($email, $otp)) {
        flash('success', 'New OTP sent to your email.');
    } else {
        flash('error', 'Failed to send OTP. Please try again.');
    }
    redirect('verify-otp.php?email=' . urlencode($email));
}

require_once 'includes/auth-header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-envelope-check display-4 text-success"></i>
                        <h2 class="mt-2">Verify Email</h2>
                        <p class="text-muted">Enter the OTP sent to <?= sanitize($email) ?></p>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?= sanitize($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-4">
                            <label class="form-label">Enter 6-digit OTP</label>
                            <input type="text" name="otp" class="form-control text-center" 
                                   pattern="[0-9]{6}" maxlength="6" required
                                   placeholder="000000" style="font-size: 24px; letter-spacing: 5px;">
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">Verify</button>
                    </form>

                    <div class="mt-4 text-center">
                        <p class="mb-2">Didn't receive the OTP?</p>
                        <a href="verify-otp.php?email=<?= urlencode($email) ?>&resend=1" class="btn btn-outline-success btn-sm">Resend OTP</a>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="register.php" class="text-muted small">Back to Registration</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/auth-footer.php'; ?>
