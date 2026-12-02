<?php
/**
 * Αποσυνδέει τον χρήστη καταστρέφοντας το session και επιστρέφει στη σελίδα.
 */

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Auth.php';

$pdo  = (new Database())->getConnection();
$auth = new Auth($pdo);
$auth->logout();

header('Location: ../index.php');
exit;