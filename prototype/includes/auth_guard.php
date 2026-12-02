<?php

require_once __DIR__ . '/../config/config.php';

/**
 * Ξεκινάει το PHP session αν δεν έχει ήδη ξεκινήσει.
 *
 * @return void
 */
function ensureSessionStarted(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Ελέγχει αν υπάρχει συνδεδεμένος χρήστης με τα 3 απαραίτητα session κλειδιά.
 *
 * @return bool True αν ο χρήστης είναι συνδεδεμένος, αλλιώς false.
 */
function isLoggedIn(): bool
{
    ensureSessionStarted();

    return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
}

/**
 * Απαιτεί ενεργή σύνδεση χρήστη. Χωρίς session ανακατευθύνει στη σελίδα login.
 *
 * @param string $loginPath Σχετική διαδρομή προς τη σελίδα σύνδεσης.
 * @return void
 */
function requireLogin(string $loginPath = 'auth/login.php'): void
{
    if (!isLoggedIn()) {
        header('Location: ' . $loginPath);
        exit;
    }
}

/**
 * Επιβάλλει Role-Based Access Control: επιτρέπει πρόσβαση μόνο στον ζητούμενο ρόλο.
 * Αν ο ρόλος δεν ταιριάζει, εμφανίζει "Forbidden Action" με HTTP 403 και τερματίζει.
 *
 * @param int    $allowedRoleId Ο επιτρεπόμενος ρόλος.
 * @param string $loginPath     Σχετική διαδρομή προς το login για μη συνδεδεμένους χρήστες.
 * @param string $dashboardPath Σχετική διαδρομή επιστροφής στο κοινό dashboard.
 * @return void
 */
function requireRole(
    int $allowedRoleId,
    string $loginPath = '../auth/login.php',
    string $dashboardPath = '../dashboard.php'
): void {
    requireLogin($loginPath);

    if ((int) $_SESSION['role_id'] !== $allowedRoleId) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="el"><head><meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
            . '<title>Forbidden Action</title></head><body style="font-family:sans-serif;padding:2rem;">'
            . '<h1>Forbidden Action</h1>'
            . '<p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>'
            . '<a href="' . e($dashboardPath) . '">Επιστροφή στο Dashboard</a>'
            . '</body></html>';
        exit;
    }
}

/**
 * Μετατρέπει ειδικούς HTML χαρακτήρες για ασφαλή εμφάνιση κειμένου.
 *
 * @param string $value Το κείμενο προς εμφάνιση.
 * @return string Ασφαλές κείμενο για HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}