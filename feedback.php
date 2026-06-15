<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Feedback';
$user = currentUser();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($subject) || empty($message)) {
        flash('danger', 'Please fill in all fields.');
    } else {
        $stmt = $db->prepare('INSERT INTO feedback (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$user['id'], $user['full_name'], $user['email'], $subject, $message]);
        flash('success', 'Thank you! Your feedback has been submitted.');
        redirect('feedback.php');
    }
}

$feedbackList = [];
if ($user['role'] === 'admin') {
    $feedbackList = $db->query('SELECT f.*, u.full_name as user_name FROM feedback f LEFT JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC')->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-lg-5 mb-4">
            <h2><i class="bi bi-chat-dots"></i> Feedback</h2>
            <p class="text-muted">Report issues, share suggestions, or tell us how we can improve AgriConnect SL.</p>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control"
                                   placeholder="e.g. Feature suggestion, Bug report" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="5"
                                      placeholder="Describe your feedback in detail..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-send"></i> Submit Feedback
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <?php if ($user['role'] === 'admin' && !empty($feedbackList)): ?>
        <div class="col-lg-7">
            <h4 class="mb-3">All Feedback (<?= count($feedbackList) ?>)</h4>
            <?php foreach ($feedbackList as $fb): ?>
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6><?= sanitize($fb['subject']) ?></h6>
                        <small class="text-muted"><?= date('M j, Y', strtotime($fb['created_at'])) ?></small>
                    </div>
                    <p class="mb-2"><?= nl2br(sanitize($fb['message'])) ?></p>
                    <small class="text-muted">
                        From: <?= sanitize($fb['name']) ?> (<?= sanitize($fb['email']) ?>)
                    </small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="col-lg-7">
            <div class="info-panel p-4">
                <h5>Why Your Feedback Matters</h5>
                <ul class="text-muted">
                    <li>Help us improve the platform for all farmers in Sierra Leone</li>
                    <li>Report bugs or technical issues quickly</li>
                    <li>Suggest new features aligned with SDGs</li>
                    <li>Share your experience using AgriConnect SL</li>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
