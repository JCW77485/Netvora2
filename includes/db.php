<?php
/**
 * db.php - Database connection using PDO with SSL
 */

function get_db_connection() {
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '4000';
    $db   = getenv('DB_NAME') ?: 'netvora';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $ssl_ca = __DIR__ . '/../certs/isrgrootx1.pem';

    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // SSL Required for TiDB Cloud
    if (file_exists($ssl_ca)) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $ssl_ca;
    }

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        // In production, log this and show a generic error
        error_log("Connection failed: " . $e->getMessage());
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }
}
