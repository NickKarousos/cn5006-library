<?php
/**
 * Σελίδα σύνδεσης χρήστη με έλεγχο στοιχείων και δημιουργία PHP session.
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

$errors   = [];
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldEmail = Validator::clean((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $errors = Validator::validateLogin($oldEmail, $password);

    if (empty($errors)) {
        try {
            $pdo    = (new Database())->getConnection();
            $auth   = new Auth($pdo);
            $result = $auth->login($oldEmail, $password);

            if ($result['success']) {
                header('Location: ../dashboard.php');
                exit;
            }

            $errors[] = $result['message'];
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }
}

$pageTitle   = 'Σύνδεση — Δημοτική Βιβλιοθήκη';
$basePath    = '../';
$pageScripts = ['assets/js/validation.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="card auth-card shadow-sm bg-white p-4 p-md-5">
        <h1 class="h3 fw-bold mb-2 text-center">Σύνδεση Χρήστη</h1>
        <p class="text-muted small text-center mb-4">
            Συνδεθείτε με το email και τον κωδικό σας για πρόσβαση στο dashboard.
        </p>

        <div id="js-login-errors" class="alert alert-danger d-none" role="alert"></div>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="login-form" method="POST" action="" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       value="<?= e($oldEmail) ?>"
                       placeholder="name@example.com"
                       required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Κωδικός Πρόσβασης</label>
                <input type="password"
                       class="form-control"
                       id="password"
                       name="password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                Είσοδος
            </button>
        </form>

        <p class="text-center text-muted small mt-4 mb-0">
            Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφείτε εδώ</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>