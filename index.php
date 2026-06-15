<?php
require_once 'includes/auth.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$pageTitle = 'Home';
require_once 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-7 animate-fade-in">
                <span class="badge bg-light text-success mb-3 px-4 py-2 rounded-pill">
                    <i class="bi bi-globe2 me-1"></i> Digital Public Good · Sierra Leone
                </span>
                <h1 class="display-3 fw-bold text-white mb-4" style="line-height: 1.2;">
                    Empowering Sierra Leone's<br>
                    <span style="color: #a7f3d0;">Agricultural Future</span>
                </h1>
                <p class="lead text-white-50 mb-5 fs-5" style="max-width: 600px;">
                    Connect farmers with market prices, expert farming knowledge, grant opportunities, and buyers — 
                    promoting food security and economic growth across Sierra Leone.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="register.php" class="btn btn-light btn-lg px-5 py-3 shadow-lg">
                        <i class="bi bi-rocket-takeoff me-2"></i> Get Started Free
                    </a>
                    <a href="market-prices.php" class="btn btn-outline-light btn-lg px-5 py-3">
                        <i class="bi bi-graph-up-arrow me-2"></i> View Market Prices
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="hero-card p-5">
                    <div class="display-1 text-success mb-3">
                        <i class="bi bi-flower1"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Empowering Farmers</h4>
                    <p class="text-muted mb-4">Access real-time information, sell products directly, and grow your farm business with modern tools.</p>
                    <div class="d-flex justify-content-center gap-4 text-center">
                        <div>
                            <div class="h3 mb-0 text-success">500+</div>
                            <small class="text-muted">Farmers</small>
                        </div>
                        <div>
                            <div class="h3 mb-0 text-success">50+</div>
                            <small class="text-muted">Districts</small>
                        </div>
                        <div>
                            <div class="h3 mb-0 text-success">1000+</div>
                            <small class="text-muted">Products</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success mb-2 px-3 py-1 rounded-pill">Features</span>
            <h2 class="fw-bold mb-3">Why AgriConnect SL?</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Everything you need to succeed in modern agriculture, all in one platform
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card h-100 animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Market Prices</h5>
                    <p class="text-muted">Get up-to-date prices for rice, cassava, cocoa, and more across Sierra Leone.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100 animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="feature-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Farming Tips</h5>
                    <p class="text-muted">Learn crop management, pest control, irrigation, and harvesting best practices.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100 animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="feature-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Grant Opportunities</h5>
                    <p class="text-muted">Discover and apply for agricultural grants and support programs online.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100 animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="feature-icon">
                        <i class="bi bi-basket"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Product Marketplace</h5>
                    <p class="text-muted">Farmers list products; buyers browse and connect directly with sellers.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100 animate-fade-in" style="animation-delay: 0.5s;">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Privacy & Compliance</h5>
                    <p class="text-muted">Built with data protection, ethical design, and open-source principles.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100 animate-fade-in" style="animation-delay: 0.6s;">
                    <div class="feature-icon">
                        <i class="bi bi-globe2"></i>
                    </div>
                    <h5 class="fw-bold mb-3">SDGs Aligned</h5>
                    <p class="text-muted">Supporting SDG 1, 2, 8, 9, and 17 for sustainable development in Sierra Leone.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge bg-success bg-opacity-10 text-success mb-2 px-3 py-1 rounded-pill">Get Started</span>
                <h2 class="fw-bold mb-4">Ready to Transform Your Farming Business?</h2>
                <p class="text-muted mb-5 fs-5">Join thousands of farmers and buyers already using AgriConnect SL to grow their agricultural businesses.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="register.php" class="btn btn-success btn-lg px-5 py-3 shadow-lg">
                        <i class="bi bi-person-plus me-2"></i> Create Free Account
                    </a>
                    <a href="login.php" class="btn btn-outline-success btn-lg px-5 py-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
