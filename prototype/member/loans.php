<?php
/**
 * Σελίδα Δανεισμοί & Ιστορικό για Μέλη (Placeholder).
 */

require_once __DIR__ . '/../includes/auth_guard.php';
requireRole(ROLE_MEMBER);

$roleBadge          = 'Πρόσβαση: Μέλος Βιβλιοθήκης';
$sectionTitle       = 'Δανεισμοί & Ιστορικό';
$sectionDescription = 'Εδώ τα μέλη θα ελέγχουν τους τρέχοντες δανεισμούς, ημερομηνίες επιστροφής και ιστορικό (Μέρος Β\').';

require_once __DIR__ . '/../includes/placeholder_page.php';