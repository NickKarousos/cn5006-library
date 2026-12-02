<?php

require_once __DIR__ . '/../config/config.php';

/**
 * Παρέχει στατικές μεθόδους για καθαρισμό και server-side έλεγχο εγκυρότητας φορμών.
 */
class Validator
{
    /**
     * Αφαιρεί περιττά κενά από την αρχή και το τέλος ενός string.
     *
     * @param string $value Η αρχική τιμή εισόδου.
     * @return string Το καθαρισμένο κείμενο.
     */
    public static function clean(string $value): string
    {
        return trim($value);
    }
    /**
     * Ελέγχει τα πεδία της φόρμας εγγραφής.
     *
     * @param array $data Τα δεδομένα της φόρμας.
     * @return array Λίστα με μηνύματα σφάλματος.
     */
    public static function validateRegistration(array $data): array
    {
        $errors = [];

        $username = self::clean((string) ($data['username'] ?? ''));
        $email    = self::clean((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $roleId   = (int) ($data['role_id'] ?? 0);
        $regCode  = self::clean((string) ($data['reg_code'] ?? ''));

        if ($username === '') {
            $errors[] = 'Το username είναι υποχρεωτικό.';
        } elseif (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $errors[] = 'Το username πρέπει να έχει από 3 έως 50 χαρακτήρες.';
        }
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Παρακαλώ εισάγετε ένα έγκυρο email.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.';
        }
        if ($roleId === ROLE_MEMBER) {
            if ($regCode !== REG_CODE_MEMBER) {
                $errors[] = 'Μη έγκυρος ειδικός κωδικός εγγραφής για μέλος.';
            }
        } elseif ($roleId === ROLE_LIBRARIAN) {
            if ($regCode !== REG_CODE_LIBRARIAN) {
                $errors[] = 'Μη έγκυρος ειδικός κωδικός εγγραφής για βιβλιοθηκονόμο.';
            }
        } else {
            $errors[] = 'Επιλέξτε έγκυρο ρόλο χρήστη.';
        }

        return $errors;
    }
    /**
     * Ελέγχει τα πεδία της φόρμας σύνδεσης.
     *
     * @param string $email    Το email σύνδεσης.
     * @param string $password Ο κωδικός πρόσβασης.
     * @return array Λίστα με μηνύματα σφάλματος.
     */
    public static function validateLogin(string $email, string $password): array
    {
        $errors = [];
        $cleanEmail = self::clean($email);

        if ($cleanEmail === '' || filter_var($cleanEmail, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Παρακαλώ εισάγετε ένα έγκυρο email.';
        }

        if ($password === '') {
            $errors[] = 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.';
        }

        return $errors;
    }
}