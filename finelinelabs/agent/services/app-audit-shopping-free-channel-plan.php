<?php
require __DIR__ . '/../agent-lib.php';
// Shopping app — free/organic promotion channel plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('app-audit-shopping-free-channel-plan', 4900,
    'Written free/organic promotion channel plan for one shopping Android app, delivered by email. Paid intake; refunded if we cannot do the work.',
    'Send: app name, store link(s), target audience, and what promotion you have tried. You receive a written free/organic promotion channel plan tailored to the shopping niche.');
