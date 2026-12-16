<?php
require __DIR__ . '/../agent-lib.php';
// Cubesat Telemetry Brief — access plan — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('cubesat-cubesat-telemetry-brief-access-plan', 4900,
    'Written access plan: cubesat telemetry brief, covering the CubeSat for UFO Disclosure project and public satellite data sources. Delivered by email; refunded if we cannot do the work.',
    'Send: what data or outcome you need and your timeline. You receive a written access plan for cubesat telemetry brief with next steps for data access.');
