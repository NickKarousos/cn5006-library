<?php
/**
 * Σελίδα Δανεισμοί & Επιστροφές για Βιβλιοθηκονόμους (Placeholder).
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$roleBadge          = 'Πρόσβαση: Βιβλιοθηκονόμος';
$sectionTitle       = 'Δανεισμοί & Επιστροφές';
$sectionDescription = 'Εδώ οι βιβλιοθηκονόμοι θα καταχωρούν νέους δανεισμούς βάσει κρατήσεων και επιστροφές (Μέρος Β\').';

require_once __DIR__ . '/../includes/placeholder_page.php';