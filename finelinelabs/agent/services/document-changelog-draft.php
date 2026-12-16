<?php
require __DIR__ . '/../agent-lib.php';
// Changelog Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-changelog-draft', 1900,
    'Changelog Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed changelog draft by email.');
