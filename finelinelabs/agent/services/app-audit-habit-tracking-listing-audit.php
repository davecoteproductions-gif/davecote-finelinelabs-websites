<?php
require __DIR__ . '/../agent-lib.php';
// Habit Tracking app — store-listing audit — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('app-audit-habit-tracking-listing-audit', 4900,
    'Written store-listing audit for one habit tracking Android app, delivered by email. Paid intake; refunded if we cannot do the work.',
    'Send: app name, store link(s), target audience, and what promotion you have tried. You receive a written store-listing audit tailored to the habit tracking niche.');
