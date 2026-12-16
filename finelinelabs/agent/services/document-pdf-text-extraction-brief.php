<?php
require __DIR__ . '/../agent-lib.php';
// Pdf Text Extraction Brief (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-pdf-text-extraction-brief', 1900,
    'Pdf Text Extraction Brief for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed pdf text extraction brief by email.');
