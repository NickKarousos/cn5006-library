<?php

require_once __DIR__ . '/../config/config.php';

/**
 * Διαχειρίζεται τη σύνδεση με τη βάση δεδομένων μέσω PDO.
 */
class Database
{
    /** @var PDO|null Αποθηκεύει την σύνδεση μας για να μπορουμε να τη χρησιμοποιήσουμε ξανά */
    private ?PDO $pdo = null;

    /**
     * Επιστρέφει ένα ενεργό αντικείμενο PDO σύνδεσης.
     *
     * @return PDO
     * @throws RuntimeException Αν αποτύχει η σύνδεση.
     */
    public function getConnection(): PDO
    {
        // Αμα υπάρχει ήδη ανοιχτή σύνδεση, την επιστρέφουμε χωρίς να ανοίγουμε νέα
        if ($this->pdo !== null) {
            return $this->pdo;
        }

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // exception σε SQL λάθη
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statements
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            return $this->pdo;
        } catch (PDOException $e) {
            // Καταγράφουμε το τεχνικό σφάλμα στο server log
            error_log('Database connection error: ' . $e->getMessage());
            throw new RuntimeException('Σφάλμα σύνδεσης με τη βάση δεδομένων.');
        }
    }
}