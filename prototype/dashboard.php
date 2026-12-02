<?php
/**
 * Universal Dashboard της εφαρμογής — προσβάσιμο μόνο σε συνδεδεμένους χρήστες.
 * Προσαρμόζει δυναμικά το μενού ανάλογα με τον ρόλο.
 */

require_once __DIR__ . '/includes/auth_guard.php';
requireLogin('auth/login.php');

$roleId   = (int) $_SESSION['role_id'];
$username = (string) $_SESSION['username'];

if ($roleId !== ROLE_MEMBER && $roleId !== ROLE_LIBRARIAN) {
    http_response_code(403);
    exit('Forbidden Action');
}

$isMember  = ($roleId === ROLE_MEMBER);
$roleLabel = $isMember ? 'Μέλος Βιβλιοθήκης' : 'Βιβλιοθηκονόμος';

$pageTitle = 'Dashboard — Δημοτική Βιβλιοθήκη';
$basePath  = '';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <section class="card shadow-sm bg-white p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge <?= $isMember ? 'bg-info-subtle text-info-emphasis' : 'bg-warning-subtle text-warning-emphasis' ?> mb-2">
                    <?= e($roleLabel) ?>
                </span>
                <h1 class="h3 fw-bold mb-1">Καλώς ήρθες, <?= e($username) ?>!</h1>
                <p class="text-muted mb-0">
                    Κοινό περιβάλλον διαχείρισης (Dashboard) — Σκελετός Μέρους Α'.
                </p>
            </div>
            <div>
                <a href="auth/logout.php" class="btn btn-outline-danger">Αποσύνδεση</a>
            </div>
        </div>
    </section>

    <!-- Διαφορετικό Μενού ανά Ρόλο -->
    <?php if ($isMember): ?>
        <section>
            <h2 class="h5 fw-bold mb-3">Μενού Μέλους</h2>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card h-100 shadow-sm bg-white p-4">
                        <h3 class="h5 fw-bold">Κατάλογος Βιβλίων</h3>
                        <p class="text-muted flex-grow-1">Προβολή διαθέσιμων αντιτύπων βιβλίων και αναζήτηση τίτλων.</p>
                        <a href="member/catalogue.php" class="btn btn-primary">Άνοιγμα</a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card h-100 shadow-sm bg-white p-4">
                        <h3 class="h5 fw-bold">Οι Κρατήσεις μου</h3>
                        <p class="text-muted flex-grow-1">Προβολή ενεργών κρατήσεων και δυνατότητα ακύρωσης.</p>
                        <a href="member/reservations.php" class="btn btn-primary">Άνοιγμα</a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card h-100 shadow-sm bg-white p-4">
                        <h3 class="h5 fw-bold">Δανεισμοί &amp; Ιστορικό</h3>
                        <p class="text-muted flex-grow-1">Έλεγχος τρεχόντων δανεισμών, ημερομηνιών επιστροφής και ιστορικού.</p>
                        <a href="member/loans.php" class="btn btn-primary">Άνοιγμα</a>
                    </div>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section>
            <h2 class="h5 fw-bold mb-3">Μενού Βιβλιοθηκονόμου</h2>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card h-100 shadow-sm bg-white p-4">
                        <h3 class="h5 fw-bold">Διαχείριση Βιβλίων</h3>
                        <p class="text-muted flex-grow-1">Προσθήκη, επεξεργασία και διαγραφή αντιτύπων βιβλίων.</p>
                        <a href="librarian/manage_books.php" class="btn btn-primary">Άνοιγμα</a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card h-100 shadow-sm bg-white p-4">
                        <h3 class="h5 fw-bold">Κρατήσεις Μελών</h3>
                        <p class="text-muted flex-grow-1">Παρακολούθηση όλων των ενεργών κρατήσεων των μελών.</p>
                        <a href="librarian/reservations.php" class="btn btn-primary">Άνοιγμα</a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card h-100 shadow-sm bg-white p-4">
                        <h3 class="h5 fw-bold">Δανεισμοί &amp; Επιστροφές</h3>
                        <p class="text-muted flex-grow-1">Καταχώριση νέων δανεισμών βάσει κρατήσεων και επιστροφών.</p>
                        <a href="librarian/loans.php" class="btn btn-primary">Άνοιγμα</a>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>