<?php
require __DIR__ . '/../agent-lib.php';
// Document Translation Fr En (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-document-translation-fr-en', 1900,
    'Document Translation Fr En for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed document translation fr en by email.');
