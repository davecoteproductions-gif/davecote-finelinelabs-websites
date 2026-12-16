<?php
require __DIR__ . '/../agent-lib.php';
// Database Design — performance audit — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-database-design-performance-audit', 7900,
    'Software consult: performance audit for a database design project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written performance audit for your database design project, plus a quote if you want Fine Line Labs to build it.');
