<?php
require __DIR__ . '/../agent-lib.php';
// Spreadsheet Analysis Brief (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-spreadsheet-analysis-brief', 1900,
    'Spreadsheet Analysis Brief for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed spreadsheet analysis brief by email.');
