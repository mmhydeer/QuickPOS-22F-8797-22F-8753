<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/contact_handler.php';

/**
 * Lightweight standalone PHP test suite for QuickPOS contact-form validation.
 * Run locally with: php tests/ContactValidationTest.php
 */

$passed = 0;
$failed = 0;

function assertTrue(bool $condition, string $label): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        fwrite(STDERR, "[FAIL] {$label}\n");
    }
}

// Test 1: Empty Name must fail validation
$resEmptyName = validateContactInput([
    'name' => '',
    'email' => 'mustafa@example.com',
    'message' => 'Interested in QuickPOS Pro for 3 retail branches.',
]);
assertTrue($resEmptyName['valid'] === false, 'Empty name is rejected');
assertTrue(isset($resEmptyName['errors']['name']), 'Empty name produces name error message');

// Test 2: Invalid Email must fail validation
$resInvalidEmail = validateContactInput([
    'name' => 'Ahsan Elahi',
    'email' => 'not-a-valid-email',
    'message' => 'Looking for hardware compatibility details.',
]);
assertTrue($resInvalidEmail['valid'] === false, 'Invalid email is rejected');
assertTrue(isset($resInvalidEmail['errors']['email']), 'Invalid email produces email error message');

// Test 3: Empty or whitespace-only Message (>= 10 spaces) must fail validation
$resEmptyMessage = validateContactInput([
    'name' => 'Muhammad Mustafa',
    'email' => 'mustafa@example.com',
    'message' => '            ',
]);
assertTrue($resEmptyMessage['valid'] === false, 'Empty or whitespace-only message is rejected');
assertTrue(isset($resEmptyMessage['errors']['message']), 'Empty message produces message error message');

// Test 4: Valid input is accepted and simulated submission succeeds
$resValid = processContactSubmission([
    'name' => '  Muhammad Mustafa Haider  ',
    'email' => '  f228797@cfd.nu.edu.pk  ',
    'message' => 'We would like a live demo of QuickPOS Enterprise for our campus store.',
    'plan' => 'Enterprise',
]);
assertTrue($resValid['success'] === true, 'Valid contact input is accepted');
assertTrue(count($resValid['errors']) === 0, 'Valid contact input returns zero errors');
assertTrue(
    is_string($resValid['reference_id']) && str_starts_with($resValid['reference_id'], 'QP-'),
    'Valid submission generates a QuickPOS reference ID'
);
assertTrue($resValid['data']['name'] === 'Muhammad Mustafa Haider', 'Valid input trims leading and trailing whitespace');

// Test 5: Short message (< 10 chars) is rejected
$resShortMessage = validateContactInput([
    'name' => 'Ahsan',
    'email' => 'ahsan@example.com',
    'message' => 'Hi there',
]);
assertTrue($resShortMessage['valid'] === false, 'Overly short message is rejected');
assertTrue(isset($resShortMessage['errors']['message']), 'Short message produces message error');

echo "\nSummary: {$passed} passed, {$failed} failed.\n";

if ($failed > 0) {
    exit(1);
}

exit(0);

