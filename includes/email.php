<?php
/**
 * AgriConnect SL - Email Functions
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

// Email configuration
define('EMAIL_USER', 'mansaray13416@gmail.com');
define('EMAIL_PASS', 'mkjf umwz ifve rneh');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');

/**
 * Send OTP email to user
 */
function sendOTPEmail(string $email, string $otp): bool
{
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = EMAIL_USER;
        $mail->Password = EMAIL_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(EMAIL_USER, 'AgriConnect SL');
        $mail->addAddress($email);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email - AgriConnect SL';
        $mail->Body = "
        <html>
        <head>
            <title>Verify Your Email</title>
        </head>
        <body>
            <h2>Welcome to AgriConnect SL!</h2>
            <p>Thank you for registering. Please use the following OTP to verify your email address:</p>
            <h1 style='color: #28a745; font-size: 32px; letter-spacing: 5px;'>{$otp}</h1>
            <p>This OTP will expire in 10 minutes.</p>
            <p>If you did not register for an account, please ignore this email.</p>
            <hr>
            <p><small>© 2024 AgriConnect SL. All rights reserved.</small></p>
        </body>
        </html>
        ";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email failed: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Generate a 6-digit OTP
 */
function generateOTP(): string
{
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Store OTP in database
 */
function storeOTP(string $email, string $otp): bool
{
    $db = getDB();
    $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    
    // Delete any existing OTP for this email
    $stmt = $db->prepare('DELETE FROM email_otp WHERE email = ?');
    $stmt->execute([$email]);
    
    // Insert new OTP
    $stmt = $db->prepare('INSERT INTO email_otp (email, otp, expires_at) VALUES (?, ?, ?)');
    return $stmt->execute([$email, $otp, $expiresAt]);
}

/**
 * Verify OTP
 */
function verifyOTP(string $email, string $otp): bool
{
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM email_otp WHERE email = ? AND otp = ? AND used = 0 AND expires_at > NOW()');
    $stmt->execute([$email, $otp]);
    $record = $stmt->fetch();
    
    if ($record) {
        // Mark OTP as used
        $updateStmt = $db->prepare('UPDATE email_otp SET used = 1 WHERE id = ?');
        $updateStmt->execute([$record['id']]);
        return true;
    }
    
    return false;
}

/**
 * Mark user email as verified
 */
function markEmailVerified(string $email): bool
{
    $db = getDB();
    $stmt = $db->prepare('UPDATE users SET email_verified = 1 WHERE email = ?');
    return $stmt->execute([$email]);
}

/**
 * Generate password reset token
 */
function generateResetToken(): string
{
    return bin2hex(random_bytes(32));
}

/**
 * Store password reset token
 */
function storeResetToken(string $email, string $token): bool
{
    $db = getDB();
    $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    // Delete any existing reset tokens for this email
    $stmt = $db->prepare('DELETE FROM password_resets WHERE email = ?');
    $stmt->execute([$email]);
    
    // Insert new reset token
    $stmt = $db->prepare('INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)');
    return $stmt->execute([$email, $token, $expiresAt]);
}

/**
 * Send default password email
 */
function sendDefaultPasswordEmail(string $email, string $defaultPassword): bool
{
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = EMAIL_USER;
        $mail->Password = EMAIL_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(EMAIL_USER, 'AgriConnect SL');
        $mail->addAddress($email);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your New Password - AgriConnect SL';
        $mail->Body = "
        <html>
        <head>
            <title>Your New Password</title>
        </head>
        <body>
            <h2>Password Reset</h2>
            <p>You recently requested to reset your password for your AgriConnect SL account.</p>
            <p>Your new temporary password is:</p>
            <div style='background: #f0fdf4; padding: 20px; text-align: center; border-radius: 8px; margin: 20px 0;'>
                <strong style='font-size: 24px; color: #10b981;'>{$defaultPassword}</strong>
            </div>
            <p><strong>Important:</strong> When you login with this password, you will be required to change it to your own personalized password.</p>
            <p>Please login at: <a href='http://localhost:5000/login.php'>http://localhost:5000/login.php</a></p>
            <p>If you did not request a password reset, please contact support immediately.</p>
            <hr>
            <p><small>© 2024 AgriConnect SL. All rights reserved.</small></p>
        </body>
        </html>
        ";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email failed: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Generate random default password
 */
function generateDefaultPassword(): string
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    for ($i = 0; $i < 12; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

/**
 * Verify password reset token
 */
function verifyResetToken(string $token): ?array
{
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM password_resets WHERE token = ? AND used = 0 AND expires_at > NOW()');
    $stmt->execute([$token]);
    return $stmt->fetch() ?: null;
}

/**
 * Mark reset token as used
 */
function markResetTokenUsed(int $tokenId): bool
{
    $db = getDB();
    $stmt = $db->prepare('UPDATE password_resets SET used = 1 WHERE id = ?');
    return $stmt->execute([$tokenId]);
}

/**
 * Update user password
 */
function updateUserPassword(string $email, string $newPassword): bool
{
    $db = getDB();
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare('UPDATE users SET password = ? WHERE email = ?');
    return $stmt->execute([$hash, $email]);
}
