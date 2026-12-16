<?php
require __DIR__ . '/../agent-lib.php';
// Seo Technical Check — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('code-check-seo-technical-check', 4900,
    'Written seo technical check for one codebase/site you own or are authorized to test, delivered by email with prioritized fixes. Refunded if we cannot do the work.',
    'Send: repo/site links you own or are authorized to have reviewed, and scope. You receive a written seo technical check with prioritized fixes.');
