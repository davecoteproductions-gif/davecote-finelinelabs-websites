<?php
require __DIR__ . '/../agent-lib.php';
// Productivity app — store-listing audit — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('app-audit-productivity-listing-audit', 4900,
    'Written store-listing audit for one productivity Android app, delivered by email. Paid intake; refunded if we cannot do the work.',
    'Send: app name, store link(s), target audience, and what promotion you have tried. You receive a written store-listing audit tailored to the productivity niche.');
