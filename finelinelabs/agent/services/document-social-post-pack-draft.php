<?php
require __DIR__ . '/../agent-lib.php';
// Social Post Pack Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-social-post-pack-draft', 1900,
    'Social Post Pack Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed social post pack draft by email.');
