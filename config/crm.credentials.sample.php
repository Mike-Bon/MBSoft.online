<?php
/**
 * MBSoft -> CRM lead-forwarding credentials template.
 *
 * Copy this file to `crm.credentials.php` (same folder) once the CRM app at
 * app.mbsoft.online has a lead-ingest endpoint ready, and fill in the real values.
 *
 * Until `crm.credentials.php` exists, lead forwarding is simply skipped — the
 * contact form keeps working normally and every lead still saves to MySQL
 * (the `leads` table) regardless of whether the CRM is reachable.
 *
 * Webhook contract the CRM app needs to implement:
 *
 *   POST {webhook_url}
 *   Headers:
 *     Content-Type: application/json
 *     Authorization: Bearer {webhook_secret}
 *   Body (JSON):
 *     {
 *       "name": "...", "company": "...", "email": "...", "phone": "...",
 *       "industry": "...", "project_type": "...", "budget_range": "...",
 *       "message": "...", "source": "mbsoft_website_contact_form",
 *       "created_at": "2026-08-28T10:00:00+08:00"
 *     }
 *   Response: any 2xx status is treated as success. Anything else (including
 *   no response / timeout) is logged on the MBSoft side and silently ignored —
 *   it never blocks or fails the visitor's form submission.
 */
return [
    'webhook_url'    => 'https://app.mbsoft.online/api/leads/ingest',
    'webhook_secret' => 'CHANGE_ME',
];
