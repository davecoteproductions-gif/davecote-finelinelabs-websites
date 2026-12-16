<?php
require __DIR__ . '/../agent-lib.php';
// Press Release Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-press-release-draft', 1900,
    'Press Release Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed press release draft by email.');
