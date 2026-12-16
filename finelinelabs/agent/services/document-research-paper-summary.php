<?php
require __DIR__ . '/../agent-lib.php';
// Research Paper Summary (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-research-paper-summary', 1900,
    'Research Paper Summary for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed research paper summary by email.');
