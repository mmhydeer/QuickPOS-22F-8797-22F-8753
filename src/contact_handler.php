<?php
declare(strict_types=1);

/**
 * Server-side validation and simulated submission handling for the QuickPOS contact form.
 */

/**
 * Safely escape output for HTML rendering.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Normalize raw form input into trimmed strings.
 *
 * @param array<string, mixed> $input
 * @return array{name: string, email: string, message: string, plan: string}
 */
function normalizeContactInput(array $input): array
{
    return [
        'name' => trim((string) ($input['name'] ?? '')),
        'email' => trim((string) ($input['email'] ?? '')),
        'message' => trim((string) ($input['message'] ?? '')),
        'plan' => trim((string) ($input['plan'] ?? '')),
    ];
}

function strLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Validate the contact form fields on the server.
 *
 * @param array<string, mixed> $input
 * @return array{
 *   valid: bool,
 *   data: array{name: string, email: string, message: string, plan: string},
 *   errors: array<string, string>
 * }
 */
function validateContactInput(array $input): array
{
    $data = normalizeContactInput($input);
    $errors = [];

    if ($data['name'] === '') {
        $errors['name'] = 'Please enter your full name.';
    } elseif (strLength($data['name']) < 2) {
        $errors['name'] = 'Name must be at least 2 characters long.';
    } elseif (strLength($data['name']) > 100) {
        $errors['name'] = 'Name cannot exceed 100 characters.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address (e.g., alex@company.com).';
    }

    if ($data['message'] === '') {
        $errors['message'] = 'Please enter a message describing your store or inquiry.';
    } elseif (strLength($data['message']) < 10) {
        $errors['message'] = 'Message must be at least 10 characters long.';
    } elseif (strLength($data['message']) > 2000) {
        $errors['message'] = 'Message cannot exceed 2000 characters.';
    }

    return [
        'valid' => count($errors) === 0,
        'data' => $data,
        'errors' => $errors,
    ];
}

/**
 * Simulate processing a valid contact submission without requiring a database or mail server.
 *
 * @param array<string, mixed> $input
 * @return array{
 *   success: bool,
 *   reference_id: string|null,
 *   submitted_at: string|null,
 *   data: array{name: string, email: string, message: string, plan: string},
 *   errors: array<string, string>
 * }
 */
function processContactSubmission(array $input): array
{
    $validation = validateContactInput($input);

    if (!$validation['valid']) {
        return [
            'success' => false,
            'reference_id' => null,
            'submitted_at' => null,
            'data' => $validation['data'],
            'errors' => $validation['errors'],
        ];
    }

    $referenceId = 'QP-' . strtoupper(substr(hash('sha256', $validation['data']['email'] . microtime(true)), 0, 8));

    return [
        'success' => true,
        'reference_id' => $referenceId,
        'submitted_at' => gmdate('Y-m-d H:i:s') . ' UTC',
        'data' => $validation['data'],
        'errors' => [],
    ];
}
