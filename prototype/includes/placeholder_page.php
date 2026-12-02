<?php
/**
 * Universal template για τις placeholder σελίδες.
 * Καλείται αφού προηγηθεί ο έλεγχος requireRole(...) στη σελίδα.
 */

$sectionTitle       = $sectionTitle ?? 'Υπό Κατασκευή';
$sectionDescription = $sectionDescription ?? 'Η λειτουργικότητα αυτής της σελίδας θα υλοποιηθεί στο Μέρος Β\'.';
$roleBadge          = $roleBadge ?? '';

$pageTitle = $sectionTitle . ' — Δημοτική Βιβλιοθήκη';
$basePath  = '../';

require_once __DIR__ . '/header.php';
?>

<div class="container">
    <div class="card shadow-sm bg-white p-4 p-md-5">
        <div class="mb-3">
            <a href="../dashboard.php" class="btn btn-outline-secondary btn-sm">&larr; Επιστροφή στο Dashboard</a>
        </div>

        <?php if ($roleBadge !== ''): ?>
            <div class="mb-2">
                <span class="badge bg-primary-subtle text-primary"><?= e($roleBadge) ?></span>
            </div>
        <?php endif; ?>

        <h1 class="h3 fw-bold mb-2"><?= e($sectionTitle) ?></h1>
        <p class="text-muted mb-4"><?= e($sectionDescription) ?></p>

        <div class="alert alert-info mb-0" role="alert">
            <strong>Placeholder (Μέρος Α'):</strong> Η πρόσβαση επαληθεύτηκε μέσω Role-Based Access Control (RBAC).
            Η πλήρης λειτουργικότητα της ενότητας θα προστεθεί στο Μέρος Β'.
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>