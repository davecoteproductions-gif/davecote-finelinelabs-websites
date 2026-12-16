<?php
require __DIR__ . '/../agent-lib.php';
// React — launch checklist review — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('software-react-launch-checklist', 4900,
    'Software consult: launch checklist review for a react project, written and delivered by email. Refunded if we cannot do the work.',
    'Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written launch checklist review for your react project, plus a quote if you want Fine Line Labs to build it.');
