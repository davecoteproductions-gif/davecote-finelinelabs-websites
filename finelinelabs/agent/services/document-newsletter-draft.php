<?php
require __DIR__ . '/../agent-lib.php';
// Newsletter Draft (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-newsletter-draft', 1900,
    'Newsletter Draft for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed newsletter draft by email.');
