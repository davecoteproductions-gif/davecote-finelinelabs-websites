<?php
require __DIR__ . '/../agent-lib.php';
// Database Design — architecture and build plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-database-design-architecture-plan', 9900,
    'Software consult: architecture and build plan for a database design project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written architecture and build plan for your database design project, plus a quote if you want Fine Line Labs to build it.');
