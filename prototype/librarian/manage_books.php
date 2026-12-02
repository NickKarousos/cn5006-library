<?php
/**
 * Σελίδα διαχείρισης βιβλίων για Βιβλιοθηκονόμους (Placeholder).
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_LIBRARIAN);

$roleBadge          = 'Πρόσβαση: Βιβλιοθηκονόμος';
$sectionTitle       = 'Διαχείριση Βιβλίων';
$sectionDescription = 'Εδώ οι βιβλιοθηκονόμοι θα προσθέτουν, επεξεργάζονται και διαγράφουν αντίτυπα βιβλίων (Μέρος Β\').';

require_once __DIR__ . '/../includes/placeholder_page.php';