<?php

/**
 * Διαχειρίζεται την εγγραφή / τη σύνδεση / τα PHP sessions και την αποσύνδεση των χρηστών.
 */
class Auth
{
    /**
     * Αρχικοποιεί την κλάση με μια ενεργή σύνδεση PDO.
     *
     * @param PDO $pdo
     */
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Καταχωρεί νέο χρήστη στη βάση με ασφαλές password hash.
     *
     * @param string $username Όνομα χρήστη.
     * @param string $email    Email χρήστη.
     * @param string $password Κωδικός πρόσβασης σε απλό κείμενο (θα γίνει hash).
     * @param int    $roleId   ID ρόλου (ROLE_MEMBER ή ROLE_LIBRARIAN).
     * @return array Αποτέλεσμα ['success' => bool, 'message' => string].
     */
    public function register(string $username, string $email, string $password, int $roleId): array
    {
        $username = trim($username);
        $email    = trim($email);
        $checkStmt = $this->pdo->prepare(
            'SELECT user_id FROM users WHERE email = :email OR username = :username LIMIT 1'
        );
        $checkStmt->execute([
            ':email'    => $email,
            ':username' => $username,
        ]);

        if ($checkStmt->fetch()) {
            return [
                'success' => false,
                'message' => 'Υπάρχει ήδη λογαριασμός με αυτό το email ή username.',
            ];
        }

        // Κρυπτογράφηση κωδικού
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Εισαγωγή νέου χρήστη με prepared statement
        $insertStmt = $this->pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)'
        );
        $insertStmt->execute([
            ':username'      => $username,
            ':email'         => $email,
            ':password_hash' => $passwordHash,
            ':role_id'       => $roleId,
        ]);

        return [
            'success' => true,
            'message' => 'Η εγγραφή ολοκληρώθηκε με επιτυχία! Μπορείτε να συνδεθείτε.',
        ];
    }

    /**
     * Επαληθεύει τα στοιχεία σύνδεσης και ανοίγει το PHP session.
     *
     * @param string $email    Email σύνδεσης.
     * @param string $password Κωδικός πρόσβασης.
     * @return array Αποτέλεσμα ['success' => bool, 'message' => string].
     */
    public function login(string $email, string $password): array
    {
        $email = trim($email);

        $stmt = $this->pdo->prepare(
            'SELECT user_id, username, password_hash, role_id
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        // Έλεγχος ότι βρέθηκε ο χρήστης ΚΑΙ ταιριάζει το password με το hash
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'message' => 'Λάθος email ή κωδικός πρόσβασης.',
            ];
        }

        // Εκκίνηση session αν δεν είναι ήδη ανοιχτό & αλλαγή session ID για ασφάλεια
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_regenerate_id(true);

        $_SESSION['user_id']  = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id']  = (int) $user['role_id'];

        return [
            'success' => true,
            'message' => 'Επιτυχής σύνδεση.',
        ];
    }

    /**
     * Καταστρέφει πλήρως το ενεργό session κατά την αποσύνδεση (logout).
     *
     * @return void
     */
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        // Διαγραφή και του session
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}