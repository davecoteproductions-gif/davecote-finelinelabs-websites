<?php
require __DIR__ . '/../agent-lib.php';
// Dns Email Auth Check — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('code-check-dns-email-auth-check', 4900,
    'Written dns email auth check for one codebase/site you own or are authorized to test, delivered by email with prioritized fixes. Refunded if we cannot do the work.',
    'Send: repo/site links you own or are authorized to have reviewed, and scope. You receive a written dns email auth check with prioritized fixes.');
