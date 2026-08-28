<?php
/**
 * MBSoft -> CRM lead forwarding.
 * Best-effort and non-blocking: if the CRM isn't configured yet, or is
 * unreachable, the contact form still succeeds and the lead still saves to
 * MySQL — this only ever adds a side-channel copy, never a dependency.
 *
 * See config/crm.credentials.sample.php for the webhook contract.
 */
function mb_forward_lead_to_crm(array $lead): void
{
    $credentialsFile = __DIR__ . '/../config/crm.credentials.php';
    if (!file_exists($credentialsFile)) {
        return; // CRM integration not configured yet.
    }

    $creds  = require $credentialsFile;
    $url    = $creds['webhook_url'] ?? '';
    $secret = $creds['webhook_secret'] ?? '';
    if ($url === '' || !function_exists('curl_init')) {
        return;
    }

    $payload = json_encode([
        'name'         => $lead['name'] ?? '',
        'company'      => $lead['company'] ?? '',
        'email'        => $lead['email'] ?? '',
        'phone'        => $lead['phone'] ?? '',
        'industry'     => $lead['industry'] ?? '',
        'project_type' => $lead['project_type'] ?? '',
        'budget_range' => $lead['budget_range'] ?? '',
        'message'      => $lead['message'] ?? '',
        'source'       => 'mbsoft_website_contact_form',
        'created_at'   => date('c'),
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $secret,
        ],
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_RETURNTRANSFER => true,
    ]);
    curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error  = curl_error($ch);
    curl_close($ch);

    if ($error !== '' || $status < 200 || $status >= 300) {
        error_log('MBSoft CRM forward failed: ' . ($error !== '' ? $error : "HTTP $status"));
    }
}
