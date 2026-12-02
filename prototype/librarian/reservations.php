<?php
/**
 * Σελίδα Κρατήσεις Μελών για Βιβλιοθηκονόμους (Placeholder).
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$roleBadge          = 'Πρόσβαση: Βιβλιοθηκονόμος';
$sectionTitle       = 'Κρατήσεις Μελών';
$sectionDescription = 'Εδώ οι βιβλιοθηκονόμοι θα προβάλλουν τις κρατήσεις όλων των μελών (Μέρος Β\').';
require_once __DIR__ . '/../includes/placeholder_page.php';