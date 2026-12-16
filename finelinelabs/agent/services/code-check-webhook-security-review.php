<?php
require __DIR__ . '/../agent-lib.php';
// Webhook Security Review — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('code-check-webhook-security-review', 4900,
    'Written webhook security review for one codebase/site you own or are authorized to test, delivered by email with prioritized fixes. Refunded if we cannot do the work.',
    'Send: repo/site links you own or are authorized to have reviewed, and scope. You receive a written webhook security review with prioritized fixes.');
