<?php
require __DIR__ . '/../agent-lib.php';
// Email Thread Summary (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-email-thread-summary', 1900,
    'Email Thread Summary for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed email thread summary by email.');
