<?php
require __DIR__ . '/../agent-lib.php';
// Document Summarization (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-document-summarization', 1900,
    'Document Summarization for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed document summarization by email.');
