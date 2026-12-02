<?php
/**
 * Σελίδα εγγραφής νέου χρήστη.
 * Εφαρμόζει client-side JS έλεγχο και server-side PHP validation.
 */

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../classes/Auth.php';

ensureSessionStarted();

// Αν είναι ήδη συνδεδεμένος, πάει κατευθείαν στο dashboard
if (isLoggedIn()) {
    header('Location: ../dashboard.php');
    exit;
}

$errors         = [];
$successMessage = '';
$old            = [
    'username' => '',
    'email'    => '',
    'role_id'  => (string) ROLE_MEMBER,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['username'] = Validator::clean((string) ($_POST['username'] ?? ''));
    $old['email']    = Validator::clean((string) ($_POST['email'] ?? ''));
    $old['role_id']  = (string) ($_POST['role_id'] ?? ROLE_MEMBER);

    // 1. Server-side έλεγχος εγκυρότητας και ειδικού κωδικού
    $errors = Validator::validateRegistration($_POST);

    // 2. Αν δεν υπάρχουν λάθη, προχωράει σε καταχώρηση στη βάση
    if (empty($errors)) {
        try {
            $pdo    = (new Database())->getConnection();
            $auth   = new Auth($pdo);
            $result = $auth->register(
                $old['username'],
                $old['email'],
                (string) ($_POST['password'] ?? ''),
                (int) $old['role_id']
            );

            if ($result['success']) {
                $successMessage = $result['message'];
                $old = ['username' => '', 'email' => '', 'role_id' => (string) ROLE_MEMBER];
            } else {
                $errors[] = $result['message'];
            }
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }
}

$pageTitle   = 'Εγγραφή Χρήστη — Δημοτική Βιβλιοθήκη';
$basePath    = '../';
$pageScripts = ['assets/js/validation.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="card auth-card shadow-sm bg-white p-4 p-md-5">
        <h1 class="h3 fw-bold mb-2 text-center">Εγγραφή Χρήστη</h1>
        <p class="text-muted small text-center mb-4">
            Δημιουργήστε λογαριασμό Μέλους ή Βιβλιοθηκονόμου με τον ειδικό κωδικό εγγραφής.
        </p>

        <div id="js-register-errors" class="alert alert-danger d-none" role="alert"></div>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($successMessage !== ''): ?>
            <div class="alert alert-success" role="alert">
                <?= e($successMessage) ?>
                <div class="mt-2">
                    <a href="login.php" class="btn btn-sm btn-success">Μετάβαση στη Σύνδεση</a>
                </div>
            </div>
        <?php endif; ?>

        <form id="register-form" method="POST" action="" novalidate>
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Όνομα Χρήστη (Username)</label>
                <input type="text"
                       class="form-control"
                       id="username"
                       name="username"
                       value="<?= e($old['username']) ?>"
                       placeholder="π.χ. nikos_k"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       value="<?= e($old['email']) ?>"
                       placeholder="name@example.com"
                       required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Κωδικός Πρόσβασης (min 6 χαρακτήρες)</label>
                <input type="password"
                       class="form-control"
                       id="password"
                       name="password"
                       required>
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label fw-semibold">Ρόλος</label>
                <select class="form-select" id="role_id" name="role_id" required>
                    <option value="<?= ROLE_MEMBER ?>" <?= $old['role_id'] === (string) ROLE_MEMBER ? 'selected' : '' ?>>
                        Μέλος Βιβλιοθήκης
                    </option>
                    <option value="<?= ROLE_LIBRARIAN ?>" <?= $old['role_id'] === (string) ROLE_LIBRARIAN ? 'selected' : '' ?>>
                        Βιβλιοθηκονόμος
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label for="reg_code" class="form-label fw-semibold">Ειδικός Κωδικός Εγγραφής</label>
                <input type="text"
                       class="form-control"
                       id="reg_code"
                       name="reg_code"
                       placeholder="Κωδικός από τη Διεύθυνση βιβλιοθήκης"
                       required>
                <div class="form-text">Εισάγετε τον κωδικό που αντιστοιχεί στον ρόλο που επιλέξατε.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                Ολοκλήρωση Εγγραφής
            </button>
        </form>

        <p class="text-center text-muted small mt-4 mb-0">
            Έχετε ήδη λογαριασμό; <a href="login.php">Συνδεθείτε εδώ</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>