<?php
/**
 * MBSoft — MySQL (PDO) connection.
 * Reads credentials from config/db.credentials.php (see db.credentials.sample.php).
 * Returns null on failure instead of throwing, so callers can degrade gracefully
 * (e.g. still email the lead even if the DB insert fails).
 */

function mb_db(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($pdo !== null) {
        return $pdo;
    }
    if ($attempted) {
        return null;
    }
    $attempted = true;

    $credentialsFile = __DIR__ . '/db.credentials.php';
    if (!file_exists($credentialsFile)) {
        error_log('MBSoft DB: missing config/db.credentials.php — copy db.credentials.sample.php and fill it in.');
        return null;
    }

    $creds = require $credentialsFile;

    try {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $creds['host'],
            $creds['name'],
            $creds['charset'] ?? 'utf8mb4'
        );
        $pdo = new PDO($dsn, $creds['user'], $creds['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log('MBSoft DB connection failed: ' . $e->getMessage());
        return null;
    }
}
