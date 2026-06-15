<?php
require_once 'includes/auth.php';
require_once 'includes/email.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Register';
$errors = [];
$districts = ['Western Area', 'Bo', 'Kenema', 'Makeni', 'Kono', 'Port Loko', 'Kailahun', 'Kambia', 'Moyamba', 'Pujehun', 'Tonkolili', 'Bonthe'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'farmer';

    if (empty($fullName)) $errors[] = 'Full name is required.';
    if (empty($phone)) $errors[] = 'Phone number is required.';
    if (empty($district)) $errors[] = 'District is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';
    if (!in_array($role, ['farmer', 'buyer'], true)) $errors[] = 'Invalid role selected.';

    if (empty($errors)) {
        $db = getDB();
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered.';
        } else {
            $status = ($role === 'buyer') ? 'approved' : 'pending';
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO users (full_name, phone, district, email, password, role, status, email_verified) VALUES (?, ?, ?, ?, ?, ?, ?, 0)');
            $stmt->execute([$fullName, $phone, $district, $email, $hash, $role, $status]);

            // Generate and send OTP
            $otp = generateOTP();
            storeOTP($email, $otp);
            
            if (sendOTPEmail($email, $otp)) {
                flash('success', 'Registration successful! Please check your email for the OTP to verify your account.');
                redirect('verify-otp.php?email=' . urlencode($email));
            } else {
                flash('error', 'Registration successful but failed to send OTP email. Please request a new OTP.');
                redirect('verify-otp.php?email=' . urlencode($email));
            }
        }
    }
}

require_once 'includes/auth-header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h2 class="text-center mb-1">Create Account</h2>
                    <p class="text-center text-muted mb-4">Join AgriConnect SL as a farmer or buyer</p>

                    <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                            <li><?= sanitize($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required
                                   value="<?= sanitize($_POST['full_name'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" placeholder="+232 XX XXX XXX" required
                                   value="<?= sanitize($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">District</label>
                            <select name="district" class="form-select" required>
                                <option value="">Select District</option>
                                <?php foreach ($districts as $d): ?>
                                <option value="<?= $d ?>" <?= ($_POST['district'] ?? '') === $d ? 'selected' : '' ?>><?= $d ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required
                                   value="<?= sanitize($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Register As</label>
                            <select name="role" class="form-select" required>
                                <option value="farmer" <?= ($_POST['role'] ?? '') === 'farmer' ? 'selected' : '' ?>>Farmer</option>
                                <option value="buyer" <?= ($_POST['role'] ?? '') === 'buyer' ? 'selected' : '' ?>>Buyer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="regPassword" class="form-control" minlength="6" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('regPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" id="regConfirmPassword" class="form-control" minlength="6" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('regConfirmPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">Register</button>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        Already have an account? <a href="login.php">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/auth-footer.php'; ?>
