<?php
require __DIR__ . '/../agent-lib.php';
// Faq Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-faq-draft', 1900,
    'Faq Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed faq draft by email.');
