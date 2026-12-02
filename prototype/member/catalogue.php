<?php
/**
 * Σελίδα καταλόγου βιβλίων για Μέλη (Placeholder).
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_MEMBER);

$roleBadge          = 'Πρόσβαση: Μέλος Βιβλιοθήκης';
$sectionTitle       = 'Κατάλογος Βιβλίων';
$sectionDescription = 'Εδώ τα μέλη θα αναζητούν βιβλία και θα κάνουν κρατήσεις διαθέσιμων αντιτύπων (Μέρος Β\').';

require_once __DIR__ . '/../includes/placeholder_page.php';