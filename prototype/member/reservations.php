<?php
/**
 * Σελίδα Οι Κρατήσεις μου για Μέλη (Placeholder).
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_MEMBER);

$roleBadge          = 'Πρόσβαση: Μέλος Βιβλιοθήκης';
$sectionTitle       = 'Οι Κρατήσεις μου';
$sectionDescription = 'Εδώ τα μέλη θα προβάλλουν και θα ακυρώνουν τις ενεργές κρατήσεις τους (Μέρος Β\').';

require_once __DIR__ . '/../includes/placeholder_page.php';