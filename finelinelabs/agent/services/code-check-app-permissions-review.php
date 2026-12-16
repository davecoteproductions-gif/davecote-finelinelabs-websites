<?php
require __DIR__ . '/../agent-lib.php';
// App Permissions Review — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('code-check-app-permissions-review', 4900,
    'Written app permissions review for one codebase/site you own or are authorized to test, delivered by email with prioritized fixes. Refunded if we cannot do the work.',
    'Send: repo/site links you own or are authorized to have reviewed, and scope. You receive a written app permissions review with prioritized fixes.');
