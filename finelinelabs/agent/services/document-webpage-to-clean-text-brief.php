<?php
require __DIR__ . '/../agent-lib.php';
// Webpage To Clean Text Brief (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-webpage-to-clean-text-brief', 1900,
    'Webpage To Clean Text Brief for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed webpage to clean text brief by email.');
