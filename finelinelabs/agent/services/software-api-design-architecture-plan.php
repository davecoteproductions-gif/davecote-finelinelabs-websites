<?php
require __DIR__ . '/../agent-lib.php';
// Api Design — architecture and build plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-api-design-architecture-plan', 9900,
    'Software consult: architecture and build plan for a api design project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written architecture and build plan for your api design project, plus a quote if you want Fine Line Labs to build it.');
