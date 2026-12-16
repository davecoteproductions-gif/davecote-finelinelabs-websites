<?php
require __DIR__ . '/../agent-lib.php';
// Cloud Hosting — architecture and build plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-cloud-hosting-architecture-plan', 9900,
    'Software consult: architecture and build plan for a cloud hosting project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written architecture and build plan for your cloud hosting project, plus a quote if you want Fine Line Labs to build it.');
