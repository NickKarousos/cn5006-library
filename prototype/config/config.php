<?php
/**
 * Κεντρικές ρυθμίσεις σύνδεσης βάσης δεδομένων και σταθερές εφαρμογής.
 */

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'library_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Κωδικοί ρόλων
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

// Ειδικοί κωδικοί ασφαλείας για εγγραφή
define('REG_CODE_MEMBER', 'MEMB2026');
define('REG_CODE_LIBRARIAN', 'LIBR2026');