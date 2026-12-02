<?php
/**
 * Universal Header.
 */

require_once __DIR__ . '/auth_guard.php';
ensureSessionStarted();

// Προεπιλογές αν η σελίδα που καλεί το header δεν τις έχει ορίσει
$pageTitle   = $pageTitle ?? 'Δημοτική Βιβλιοθήκη';
$basePath    = $basePath ?? '';
$loadLeaflet = $loadLeaflet ?? false;
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">

    <?php if ($loadLeaflet): ?>
        <link rel="stylesheet"
              href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin="">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e($basePath) ?>assets/css/style.css?v=2">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e($basePath) ?>index.php">
            Δημοτική Βιβλιοθήκη
        </a>
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav"
                aria-controls="mainNav"
                aria-expanded="false"
                aria-label="Μενού πλοήγησης">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link" href="<?= e($basePath) ?>index.php">Αρχική</a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e($basePath) ?>dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text text-white-50 px-lg-2">
                            Χρήστης: <strong class="text-white"><?= e((string) $_SESSION['username']) ?></strong>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm ms-lg-1" href="<?= e($basePath) ?>auth/logout.php">
                            Αποσύνδεση
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e($basePath) ?>auth/login.php">Σύνδεση</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm ms-lg-1 text-primary fw-semibold" href="<?= e($basePath) ?>auth/register.php">
                            Εγγραφή
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-4">