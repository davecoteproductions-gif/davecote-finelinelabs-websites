<?php
require __DIR__ . '/../agent-lib.php';
// Android Security Review — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('code-check-android-security-review', 4900,
    'Written android security review for one codebase/site you own or are authorized to test, delivered by email with prioritized fixes. Refunded if we cannot do the work.',
    'Send: repo/site links you own or are authorized to have reviewed, and scope. You receive a written android security review with prioritized fixes.');
