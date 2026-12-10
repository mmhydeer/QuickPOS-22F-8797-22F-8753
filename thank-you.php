<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/src/contact_handler.php';

$submission = $_SESSION['quickpos_submission'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Received — QuickPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="thankyou-body">
    <main class="thankyou-wrapper">
        <div class="thankyou-card">
            <div class="thankyou-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>

            <?php if (is_array($submission)): ?>
                <span class="eyebrow">Submission Confirmed</span>
                <h1>Thank you, <?= e((string) $submission['name']) ?>!</h1>
                <p class="thankyou-lead">
                    Your inquiry has been logged in our simulated QuickPOS onboarding queue. A confirmation copy would be sent to <strong><?= e((string) $submission['email']) ?></strong>.
                </p>

                <dl class="submission-summary">
                    <div>
                        <dt>Reference ID</dt>
                        <dd><code><?= e((string) $submission['reference_id']) ?></code></dd>
                    </div>
                    <div>
                        <dt>Submitted At</dt>
                        <dd><?= e((string) $submission['submitted_at']) ?></dd>
                    </div>
                    <?php if (!empty($submission['plan'])): ?>
                        <div>
                            <dt>Selected Plan</dt>
                            <dd><?= e((string) $submission['plan']) ?></dd>
                        </div>
                    <?php endif; ?>
                    <div>
                        <dt>Message</dt>
                        <dd><?= e((string) $submission['message']) ?></dd>
                    </div>
                </dl>
            <?php else: ?>
                <span class="eyebrow">QuickPOS Support</span>
                <h1>Ready to submit an inquiry?</h1>
                <p class="thankyou-lead">
                    No active form submission was found in your session. Head back to the contact section to send us your details.
                </p>
            <?php endif; ?>

            <div class="thankyou-actions">
                <a href="index.php" class="btn btn-primary btn-lg">Back to QuickPOS</a>
                <a href="index.php#pricing" class="btn btn-secondary btn-lg">Compare Plans</a>
            </div>
        </div>
    </main>
</body>
</html>

