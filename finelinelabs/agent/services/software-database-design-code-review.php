<?php
require __DIR__ . '/../agent-lib.php';
// Database Design — code review and fix list — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-database-design-code-review', 9900,
    'Software consult: code review and fix list for a database design project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written code review and fix list for your database design project, plus a quote if you want Fine Line Labs to build it.');
