<?php
declare(strict_types=1);

/**
 * Manages the PDO connection to the MySQL or MariaDB database.
 */
class Database
{
    /** @var PDO|null Cached PDO connection instance */
    private ?PDO $pdo = null;

    /**
     * Returns an active PDO connection using configured credentials.
     *
     * @return PDO Active database connection
     * @throws PDOException When the connection fails
     */
    public function getConnection(): PDO
    {
        if ($this->pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        }

        return $this->pdo;
    }
}
