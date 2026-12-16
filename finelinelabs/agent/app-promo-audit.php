<?php
require __DIR__ . '/agent-lib.php';
fl_serve_service('app-promo-audit', 4900,
    'App promotion audit: listing, keywords and free-channel plan for one Android app',
    "Send: app name, store link(s), target audience, and what you have tried so far. "
    . "You receive a written audit covering store-listing copy, keyword positioning, "
    . "and a free/organic promotion channel plan.");
