<?php
require_once 'includes/auth.php';
$pageTitle = 'Privacy Policy';
require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1>Privacy Policy</h1>
            <p class="text-muted">Last updated: March 2026</p>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h4>1. Introduction</h4>
                    <p>AgriConnect SL ("we", "our", "the platform") is a Digital Public Good developed for farmers, buyers, and agricultural stakeholders in Sierra Leone. This policy explains how we collect, use, and protect your personal data.</p>

                    <h4>2. Data We Collect</h4>
                    <ul>
                        <li><strong>Registration data:</strong> Full name, phone number, district, email, and password (stored securely hashed)</li>
                        <li><strong>Product data:</strong> Product listings uploaded by farmers</li>
                        <li><strong>Application data:</strong> Grant applications submitted by farmers</li>
                        <li><strong>Feedback:</strong> Messages submitted through the feedback form</li>
                    </ul>

                    <h4>3. How We Use Your Data</h4>
                    <ul>
                        <li>To provide platform services (marketplace, grants, information)</li>
                        <li>To connect farmers with buyers</li>
                        <li>To improve the platform based on user feedback</li>
                        <li>To comply with legal obligations</li>
                    </ul>

                    <h4>4. Data Protection</h4>
                    <p>We implement the following measures:</p>
                    <ul>
                        <li>Passwords are hashed using bcrypt (never stored in plain text)</li>
                        <li>Database queries use prepared statements to prevent SQL injection</li>
                        <li>User input is sanitized before display to prevent XSS attacks</li>
                        <li>Role-based access control limits data access by user type</li>
                    </ul>

                    <h4>5. Data Sharing</h4>
                    <p>We do not sell personal data. Product listings and market prices may be shared as open data (JSON format) to promote transparency and interoperability, excluding personal contact details unless voluntarily listed by farmers.</p>

                    <h4>6. Your Rights</h4>
                    <p>Users may request access to, correction of, or deletion of their personal data by contacting the platform administrator or submitting feedback through the system.</p>

                    <h4>7. Compliance</h4>
                    <p>This platform is designed to align with ethical data handling practices and supports the principles of Digital Public Goods including accessibility, privacy, and responsible data use in Sierra Leone.</p>

                    <h4>8. Contact</h4>
                    <p>For privacy-related inquiries, contact: admin@agriconnect.sl</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
