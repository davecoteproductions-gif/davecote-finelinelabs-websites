<?php
require __DIR__ . '/../agent-lib.php';
// Presentation Outline (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-presentation-outline', 1900,
    'Presentation Outline for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed presentation outline by email.');
