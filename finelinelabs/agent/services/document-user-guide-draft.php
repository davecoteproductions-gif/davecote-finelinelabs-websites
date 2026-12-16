<?php
require __DIR__ . '/../agent-lib.php';
// User Guide Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-user-guide-draft', 1900,
    'User Guide Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed user guide draft by email.');
