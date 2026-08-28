<?php
/**
 * MBSoft — contact form handler.
 * Validates and stores leads in MySQL. Structured so a future step (CRM push,
 * transactional email) can hook in after the insert without touching the form.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/../config/data.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/crm.php';

function mb_respond(bool $success, string $message, int $status = 200): void
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mb_respond(false, 'Invalid request method.', 405);
}

// Honeypot: legitimate visitors never fill this hidden field.
if (!empty($_POST['website'])) {
    mb_respond(true, 'Thank you — your message has been sent.');
}

$name        = trim((string)($_POST['name'] ?? ''));
$company     = trim((string)($_POST['company'] ?? ''));
$email       = trim((string)($_POST['email'] ?? ''));
$phone       = trim((string)($_POST['phone'] ?? ''));
$industry    = trim((string)($_POST['industry'] ?? ''));
$projectType = trim((string)($_POST['project_type'] ?? ''));
$budget      = trim((string)($_POST['budget'] ?? ''));
$message     = trim((string)($_POST['message'] ?? ''));

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    $errors[] = 'Please enter your full name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $errors[] = 'Please enter a valid email address.';
}
if ($phone !== '' && !preg_match('/^[0-9+()\-.\s]{7,20}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number.';
}
if (!in_array($industry, $CONTACT_OPTIONS['industry'], true)) {
    $errors[] = 'Please select a valid industry.';
}
if (!in_array($projectType, $CONTACT_OPTIONS['project_type'], true)) {
    $errors[] = 'Please select a valid project type.';
}
if ($budget !== '' && !in_array($budget, $CONTACT_OPTIONS['budget'], true)) {
    $errors[] = 'Please select a valid budget range.';
}
if (mb_strlen($message) < 10 || mb_strlen($message) > 4000) {
    $errors[] = 'Please describe your project in a bit more detail (at least 10 characters).';
}

if (!empty($errors)) {
    mb_respond(false, implode(' ', $errors), 422);
}

$pdo = mb_db();
if ($pdo === null) {
    mb_respond(false, 'We could not save your message right now. Please email us directly at ' . ($SITE['email'] ?? 'mb_dev@mbsoft.online') . ' or call ' . ($SITE['phone'] ?? '') . '.', 500);
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO leads (name, company, email, phone, industry, project_type, budget_range, message, source, ip_address, user_agent)
         VALUES (:name, :company, :email, :phone, :industry, :project_type, :budget_range, :message, :source, :ip_address, :user_agent)'
    );
    $stmt->execute([
        ':name'         => $name,
        ':company'      => $company !== '' ? $company : null,
        ':email'        => $email,
        ':phone'        => $phone !== '' ? $phone : null,
        ':industry'     => $industry,
        ':project_type' => $projectType,
        ':budget_range' => $budget !== '' ? $budget : null,
        ':message'      => $message,
        ':source'       => 'website_contact_form',
        ':ip_address'   => $_SERVER['REMOTE_ADDR'] ?? null,
        ':user_agent'   => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);

    // Respond to the visitor immediately, then forward to the CRM in the
    // background — the form never waits on the CRM being reachable.
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Thank you, ' . explode(' ', $name)[0] . ' — your message has been sent. Our team will reach out within one business day.',
    ]);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }

    mb_forward_lead_to_crm([
        'name'         => $name,
        'company'      => $company,
        'email'        => $email,
        'phone'        => $phone,
        'industry'     => $industry,
        'project_type' => $projectType,
        'budget_range' => $budget,
        'message'      => $message,
    ]);
    exit;
} catch (PDOException $e) {
    error_log('MBSoft lead insert failed: ' . $e->getMessage());
    mb_respond(false, 'We could not save your message right now. Please email us directly at ' . ($SITE['email'] ?? 'mb_dev@mbsoft.online') . '.', 500);
}
