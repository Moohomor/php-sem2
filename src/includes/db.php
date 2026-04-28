<?php

declare(strict_types=1);

if (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'db.php') {
    http_response_code(404);
    exit;
}

function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: 'postgres';
    $port = getenv('DB_PORT') ?: '5432';
    $dbName = getenv('DB_NAME') ?: 'contacts_db';
    $user = getenv('DB_USER') ?: 'contacts_user';
    $password = getenv('DB_PASSWORD') ?: 'contacts_password';

    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $dbName);

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}
