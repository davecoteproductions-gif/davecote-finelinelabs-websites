<?php
require __DIR__ . '/../agent-lib.php';
// Document Translation En Fr (per document) — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service('document-document-translation-en-fr', 1900,
    'Document Translation En Fr for one document you supply, delivered by email. Refunded if we cannot do the work.',
    'Send: the document/text and target format/audience. You receive the completed document translation en fr by email.');
