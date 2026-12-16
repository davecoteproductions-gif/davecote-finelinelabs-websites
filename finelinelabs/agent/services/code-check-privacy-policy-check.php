<?php
require __DIR__ . '/../agent-lib.php';
// Privacy Policy Check — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('code-check-privacy-policy-check', 4900,
    'Written privacy policy check for one codebase/site you own or are authorized to test, delivered by email with prioritized fixes. Refunded if we cannot do the work.',
    'Send: repo/site links you own or are authorized to have reviewed, and scope. You receive a written privacy policy check with prioritized fixes.');
