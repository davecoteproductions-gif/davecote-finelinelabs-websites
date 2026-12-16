<?php
require __DIR__ . '/../agent-lib.php';
// React — performance audit — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-react-performance-audit', 7900,
    'Software consult: performance audit for a react project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written performance audit for your react project, plus a quote if you want Fine Line Labs to build it.');
