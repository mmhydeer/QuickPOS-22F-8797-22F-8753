<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/src/data.php';
require_once __DIR__ . '/src/contact_handler.php';

$features = getQuickPosFeatures();
$plans = getQuickPosPricingPlans();

$formData = [
    'name' => '',
    'email' => '',
    'message' => '',
    'plan' => '',
];
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = processContactSubmission($_POST);
    $formData = $result['data'];
    $formErrors = $result['errors'];

    if ($result['success']) {
        $_SESSION['quickpos_submission'] = [
            'reference_id' => $result['reference_id'],
            'submitted_at' => $result['submitted_at'],
            'name' => $result['data']['name'],
            'email' => $result['data']['email'],
            'plan' => $result['data']['plan'],
            'message' => $result['data']['message'],
        ];
        header('Location: thank-you.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickPOS — Modern Cloud Point of Sale for Growing Retail &amp; Cafes</title>
    <meta name="description" content="QuickPOS unifies fast checkout, real-time inventory, customer loyalty, and live sales analytics in one modern point-of-sale platform.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <header class="site-header" id="top">
        <div class="container header-inner">
            <a href="#top" class="brand" aria-label="QuickPOS Home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="url(#qpLogoGrad)"/>
                        <path d="M9 11h14l-1.5 9h-11L9 11Z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M12 11V9a4 4 0 0 1 8 0v2" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="16" cy="15.5" r="1.75" fill="#38BDF8"/>
                        <defs>
                            <linearGradient id="qpLogoGrad" x1="0" y1="0" x2="32" y2="32" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#2563EB"/>
                                <stop offset="1" stop-color="#0F172A"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </span>
                <span class="brand-text">Quick<strong>POS</strong></span>
            </a>

            <button
                type="button"
                class="nav-toggle"
                id="nav-toggle"
                aria-expanded="false"
                aria-controls="primary-nav"
                aria-label="Toggle navigation menu"
            >
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Primary navigation">
                <ul class="nav-links">
                    <li><a href="#features">Features</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <a href="#pricing" class="btn btn-primary btn-sm nav-cta">Sign Up</a>
            </nav>
        </div>
    </header>

    <main id="main-content">
        <section class="hero" aria-labelledby="hero-heading">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow">Built for Speed &amp; Clarity</span>
                    <h1 id="hero-heading">Checkout faster. Run every counter from one live POS.</h1>
                    <p class="hero-subtitle">
                        QuickPOS brings lightning-fast billing, automated stock sync, customer loyalty, and live margin analytics together—built for modern retail shops, cafes, and multi-branch teams.
                    </p>
                    <div class="hero-actions">
                        <a href="#pricing" class="btn btn-primary btn-lg">Get Started</a>
                        <a href="#features" class="btn btn-secondary btn-lg">Explore Features</a>
                    </div>
                    <dl class="hero-metrics" aria-label="Product highlights">
                        <div>
                            <dt>Checkout speed</dt>
                            <dd>&lt; 1.8 sec</dd>
                        </div>
                        <div>
                            <dt>Offline uptime</dt>
                            <dd>99.98%</dd>
                        </div>
                        <div>
                            <dt>Hardware setup</dt>
                            <dd>5 mins</dd>
                        </div>
                    </dl>
                </div>

                <div class="hero-visual" aria-label="Interactive QuickPOS terminal mockup">
                    <div class="pos-mockup">
                        <div class="pos-topbar">
                            <div class="pos-dots" aria-hidden="true">
                                <span></span><span></span><span></span>
                            </div>
                            <span class="pos-title">QuickPOS Register #01 — Main Counter</span>
                            <span class="pos-status"><span class="status-dot"></span> Online Sync</span>
                        </div>

                        <div class="pos-body">
                            <div class="pos-catalog">
                                <div class="pos-tabs" role="tablist" aria-label="POS preview categories">
                                    <button type="button" class="pos-tab is-active" data-pos-cat="all" role="tab" aria-selected="true">Popular</button>
                                    <button type="button" class="pos-tab" data-pos-cat="drinks" role="tab" aria-selected="false">Drinks</button>
                                    <button type="button" class="pos-tab" data-pos-cat="bakery" role="tab" aria-selected="false">Bakery</button>
                                </div>
                                <div class="pos-items-grid" id="pos-items-grid">
                                    <button type="button" class="pos-sku" data-cat="drinks" data-name="Iced Latte" data-price="4.50">
                                        <span class="sku-name">Iced Latte</span>
                                        <span class="sku-meta">SKU-104 · 42 left</span>
                                        <span class="sku-price">$4.50</span>
                                    </button>
                                    <button type="button" class="pos-sku" data-cat="drinks" data-name="Matcha Tonic" data-price="5.25">
                                        <span class="sku-name">Matcha Tonic</span>
                                        <span class="sku-meta">SKU-112 · 19 left</span>
                                        <span class="sku-price">$5.25</span>
                                    </button>
                                    <button type="button" class="pos-sku" data-cat="bakery" data-name="Butter Croissant" data-price="3.75">
                                        <span class="sku-name">Butter Croissant</span>
                                        <span class="sku-meta">SKU-208 · 15 left</span>
                                        <span class="sku-price">$3.75</span>
                                    </button>
                                    <button type="button" class="pos-sku" data-cat="bakery" data-name="Sourdough Loaf" data-price="6.50">
                                        <span class="sku-name">Sourdough Loaf</span>
                                        <span class="sku-meta">SKU-215 · 8 left</span>
                                        <span class="sku-price">$6.50</span>
                                    </button>
                                </div>
                            </div>

                            <aside class="pos-ticket" aria-label="Current order ticket">
                                <div class="ticket-header">
                                    <span>Order #4821</span>
                                    <span class="ticket-customer">Loyalty: +24 pts</span>
                                </div>
                                <ul class="ticket-lines" id="pos-ticket-lines">
                                    <li>
                                        <span>1× Iced Latte</span>
                                        <span>$4.50</span>
                                    </li>
                                    <li>
                                        <span>2× Butter Croissant</span>
                                        <span>$7.50</span>
                                    </li>
                                </ul>
                                <div class="ticket-totals">
                                    <div>
                                        <span>Subtotal</span>
                                        <span id="pos-subtotal">$12.00</span>
                                    </div>
                                    <div>
                                        <span>Tax (8%)</span>
                                        <span id="pos-tax">$0.96</span>
                                    </div>
                                    <div class="ticket-grand">
                                        <span>Total</span>
                                        <strong id="pos-total">$12.96</strong>
                                    </div>
                                </div>
                                <a href="#contact" class="pos-pay-btn">Charge &amp; Print Receipt</a>
                            </aside>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="features section" id="features" aria-labelledby="features-heading">
            <div class="container">
                <div class="section-header">
                    <span class="eyebrow">Core Capabilities</span>
                    <h2 id="features-heading">Everything your store needs to sell smarter</h2>
                    <p>Replace disconnected spreadsheets and slow registers with one cohesive POS platform designed for reliability.</p>
                </div>

                <div class="features-grid">
                    <?php foreach ($features as $feature): ?>
                        <article class="feature-card">
                            <div class="feature-top">
                                <div class="feature-icon">
                                    <?= $feature['icon'] ?>
                                </div>
                                <span class="feature-badge"><?= e($feature['badge']) ?></span>
                            </div>
                            <h3><?= e($feature['title']) ?></h3>
                            <p><?= e($feature['description']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="pricing section section-alt" id="pricing" aria-labelledby="pricing-heading">
            <div class="container">
                <div class="section-header">
                    <span class="eyebrow">Simple Pricing</span>
                    <h2 id="pricing-heading">Transparent plans that scale with your counters</h2>
                    <p>Start with a single register or connect an entire retail chain. No hidden gateway fees.</p>

                    <div class="billing-toggle" role="group" aria-label="Billing cycle selector">
                        <button type="button" class="billing-btn is-active" data-billing="monthly">Monthly</button>
                        <button type="button" class="billing-btn" data-billing="annual">Annual <span class="save-pill">Save 18%</span></button>
                    </div>
                </div>

                <div class="pricing-grid">
                    <?php foreach ($plans as $plan): ?>
                        <article class="pricing-card<?= $plan['featured'] ? ' is-featured' : '' ?>">
                            <?php if (!empty($plan['badge'])): ?>
                                <span class="plan-ribbon"><?= e($plan['badge']) ?></span>
                            <?php endif; ?>
                            <div class="plan-head">
                                <h3><?= e($plan['name']) ?></h3>
                                <p><?= e($plan['tagline']) ?></p>
                            </div>
                            <div class="plan-price">
                                <span class="currency">$</span>
                                <span
                                    class="amount"
                                    data-monthly="<?= (int) $plan['monthly_price'] ?>"
                                    data-annual="<?= (int) $plan['annual_price'] ?>"
                                ><?= (int) $plan['monthly_price'] ?></span>
                                <span class="period">/ month</span>
                            </div>
                            <ul class="plan-features">
                                <?php foreach ($plan['features'] as $item): ?>
                                    <li>
                                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <span><?= e($item) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <a
                                href="#contact"
                                class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-outline' ?> btn-block select-plan-btn"
                                data-plan="<?= e($plan['name']) ?>"
                            ><?= e($plan['cta']) ?></a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="contact section" id="contact" aria-labelledby="contact-heading">
            <div class="container contact-grid">
                <div class="contact-info">
                    <span class="eyebrow">Talk With Our Team</span>
                    <h2 id="contact-heading">Ready to modernize your checkout?</h2>
                    <p>
                        Tell us about your store size, hardware setup, or preferred plan. Our onboarding specialists respond within one business day.
                    </p>
                    <ul class="contact-highlights">
                        <li>
                            <strong>Guided Hardware Check</strong>
                            <span>Verify scanner, cash drawer, and receipt printer compatibility.</span>
                        </li>
                        <li>
                            <strong>Zero-Downtime Migration</strong>
                            <span>Import your existing CSV product catalog in minutes.</span>
                        </li>
                        <li>
                            <strong>Live Sandbox Walkthrough</strong>
                            <span>Test multi-register workflows tailored to your retail team.</span>
                        </li>
                    </ul>
                </div>

                <div class="contact-card">
                    <?php if (!empty($formErrors)): ?>
                        <div class="form-alert form-alert-error" role="alert">
                            <strong>Please fix the highlighted fields below:</strong>
                            <ul>
                                <?php foreach ($formErrors as $errMsg): ?>
                                    <li><?= e($errMsg) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php#contact" novalidate class="contact-form">
                        <input type="hidden" name="plan" id="selected-plan" value="<?= e($formData['plan']) ?>">

                        <div class="form-group<?= isset($formErrors['name']) ? ' has-error' : '' ?>">
                            <label for="name">Full Name <span aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Muhammad Mustafa Haider"
                                value="<?= e($formData['name']) ?>"
                                required
                                autocomplete="name"
                                aria-invalid="<?= isset($formErrors['name']) ? 'true' : 'false' ?>"
                                <?= isset($formErrors['name']) ? 'aria-describedby="name-error"' : '' ?>
                            >
                            <?php if (isset($formErrors['name'])): ?>
                                <p class="field-error" id="name-error"><?= e($formErrors['name']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group<?= isset($formErrors['email']) ? ' has-error' : '' ?>">
                            <label for="email">Work Email <span aria-hidden="true">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="you@storefront.com"
                                value="<?= e($formData['email']) ?>"
                                required
                                autocomplete="email"
                                aria-invalid="<?= isset($formErrors['email']) ? 'true' : 'false' ?>"
                                <?= isset($formErrors['email']) ? 'aria-describedby="email-error"' : '' ?>
                            >
                            <?php if (isset($formErrors['email'])): ?>
                                <p class="field-error" id="email-error"><?= e($formErrors['email']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group<?= isset($formErrors['message']) ? ' has-error' : '' ?>">
                            <label for="message">How can we help? <span aria-hidden="true">*</span></label>
                            <textarea
                                id="message"
                                name="message"
                                rows="4"
                                placeholder="Tell us how many registers or branches you operate..."
                                required
                                aria-invalid="<?= isset($formErrors['message']) ? 'true' : 'false' ?>"
                                <?= isset($formErrors['message']) ? 'aria-describedby="message-error"' : '' ?>
                            ><?= e($formData['message']) ?></textarea>
                            <?php if (isset($formErrors['message'])): ?>
                                <p class="field-error" id="message-error"><?= e($formErrors['message']) ?></p>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block">Send Request</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="#top" class="brand footer-logo">
                    <span class="brand-text">Quick<strong>POS</strong></span>
                </a>
                <p>Cloud-connected point-of-sale software engineered for fast checkout, clear inventory, and confident retail teams.</p>
            </div>

            <div class="footer-links-group">
                <h4>Product</h4>
                <ul>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#contact">Request Demo</a></li>
                </ul>
            </div>

            <div class="footer-links-group">
                <h4>Resources</h4>
                <ul>
                    <li><a href="#features">Hardware Guide</a></li>
                    <li><a href="#pricing">Plan Comparison</a></li>
                    <li><a href="#contact">Support</a></li>
                </ul>
            </div>

            <div class="footer-links-group">
                <h4>Connect</h4>
                <div class="social-links">
                    <a href="https://github.com" target="_blank" rel="noopener noreferrer" aria-label="QuickPOS on GitHub">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="QuickPOS on LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                    </a>
                    <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="QuickPOS on X">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>&copy; 2026 QuickPOS. All rights reserved.</p>
            <p>CS4002 Software Project Management &middot; FAST-NUCES CFD (22F-8797 &amp; 22F-8753)</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>

