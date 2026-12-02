<?php
/**
 * Universal αρχική σελίδα της Δημοτικής Βιβλιοθήκης.
 * Παρουσιάζει πληροφορίες, φωτογραφίες, χάρτη Leaflet και επιλογές Σύνδεσης / Εγγραφής.
 */

$pageTitle   = 'Αρχική — Δημοτική Βιβλιοθήκη';
$basePath    = '';
$loadLeaflet = true;
$pageScripts = ['assets/js/map.js'];

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <section class="card hero-card shadow-sm mb-4 bg-white">
        <div class="row g-0">
            <div class="col-lg-7 p-4 p-md-5">
                <span class="badge bg-primary-subtle text-primary mb-2">Καλώς ήρθατε</span>
                <h1 class="display-6 fw-bold mb-3">Δημοτική Βιβλιοθήκη</h1>
                <p class="lead text-muted mb-4">
                    Ανακαλύψτε χιλιάδες τίτλους βιβλίων, ήσυχους χώρους μελέτης και εύκολη online κράτηση αντιτύπων.
                    Συνδεθείτε ή εγγραφείτε ως μέλος για πρόσβαση στο σύστημα διαχείρισης της βιβλιοθήκης.
                </p>

                <?php if (isLoggedIn()): ?>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="dashboard.php" class="btn btn-primary btn-lg">Μετάβαση στο Dashboard</a>
                        <a href="auth/logout.php" class="btn btn-outline-secondary btn-lg">Αποσύνδεση</a>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="auth/login.php" class="btn btn-primary btn-lg">Σύνδεση</a>
                        <a href="auth/register.php" class="btn btn-outline-primary btn-lg">Εγγραφή Χρήστη</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-5">
                <img src="pictures/library-exterior.jpg"
                     alt="Εξωτερική άποψη της Δημοτικής Βιβλιοθήκης"
                     class="img-fluid w-100 h-100"
                     style="object-fit: cover; min-height: 260px;">
            </div>
        </div>
    </section>

    <section class="mb-4">
        <h2 class="h4 fw-bold mb-3">Οι Χώροι και οι Υπηρεσίες μας</h2>
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="pictures/reading-room.jpg"
                         alt="Κεντρικό αναγνωστήριο της Δημοτικής Βιβλιοθήκης"
                         class="card-img-top library-photo"
                         loading="lazy">
                    <div class="card-body">
                        <h3 class="h5 card-title fw-bold">Αναγνωστήριο</h3>
                        <p class="card-text text-muted">
                            Φωτεινοί χώροι μελέτης με δωρεάν Wi-Fi, θέσεις ανάγνωσης και πρόσβαση στον κατάλογο.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="pictures/study-corner.jpg"
                         alt="Ράφια βιβλίων και γραφείο μελέτης"
                         class="card-img-top library-photo"
                         loading="lazy">
                    <div class="card-body">
                        <h3 class="h5 card-title fw-bold">Συλλογή &amp; Δανεισμός</h3>
                        <p class="card-text text-muted">
                            Λογοτεχνία, επιστημονικά συγγράμματα και παρακολούθηση διαθεσιμότητας κάθε αντιτύπου.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h3 class="h5 card-title fw-bold mb-3">Ωράριο &amp; Επικοινωνία</h3>
                        <ul class="list-unstyled text-muted mb-0">
                            <li class="mb-2"><strong>Δευτέρα – Παρασκευή:</strong> 08:30 – 20:00</li>
                            <li class="mb-2"><strong>Σάββατο:</strong> 09:30 – 14:30</li>
                            <li class="mb-2"><strong>Διεύθυνση:</strong> Κεντρική Πλατεία Βιβλιοθήκης 12</li>
                            <li class="mb-0"><strong>Email:</strong> info@municipal-library.local</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="card shadow-sm border-0 p-4 bg-white">
        <h2 class="h4 fw-bold mb-2">Πού θα μας βρείτε</h2>
        <p class="text-muted mb-3">Χρησιμοποιήστε τον διαδραστικό χάρτη για να δείτε τη θέση της βιβλιοθήκης.</p>
        <div id="library-map"></div>
    </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>