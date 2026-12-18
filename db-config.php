<?php
/**
 * Database Configuration — DHM Certificate Verification System
 *
 * UPDATE these values to match your server credentials.
 * Ideally place this file OUTSIDE the web root for security.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'gncdhm_local');   // or your existing GNC database name
define('DB_USER', 'root');               // change to your DB username
define('DB_PASS', '');                   // change to your DB password
define('DB_CHARSET', 'utf8mb4');

// Rate limit: max verification attempts per IP
define('RATE_LIMIT_MAX', 10);            // max attempts
define('RATE_LIMIT_WINDOW', 300);        // within 5 minutes (seconds)

/**
 * Get PDO database connection
 */
function getDBConnection() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error but don't expose details to users
            error_log("DB Connection Error: " . $e->getMessage());
            return null;
        }
    }

    return $pdo;
}
