<?php
require __DIR__ . '/../agent-lib.php';
// Education app — keyword positioning plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('app-audit-education-keyword-plan', 4900,
    'Written keyword positioning plan for one education Android app, delivered by email. Paid intake; refunded if we cannot do the work.',
    'Send: app name, store link(s), target audience, and what promotion you have tried. You receive a written keyword positioning plan tailored to the education niche.');
