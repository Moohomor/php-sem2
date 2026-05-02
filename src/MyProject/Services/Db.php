<?php

namespace MyProject\Services;

class Db
{
    private static $instance;

    /** @var \PDO */
    private $pdo;

    private function __construct()
    {
        $dbOptions = (require __DIR__ . '/../../settings.php')['db'];

        if (($dbOptions['driver'] ?? 'mysql') === 'sqlite') {
            $this->pdo = new \PDO('sqlite:' . $dbOptions['path']);
            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            $this->createDemoData();

            return;
        }

        $this->pdo = new \PDO(
            'mysql:host=' . $dbOptions['host'] . ';dbname=' . $dbOptions['dbname'],
            $dbOptions['user'],
            $dbOptions['password']
        );
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec('SET NAMES UTF8');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function query(string $sql, array $params = [], string $className = 'stdClass'): ?array
    {
        $sth = $this->pdo->prepare($sql);
        $result = $sth->execute($params);

        if (false === $result) {
            return null;
        }

        return $sth->fetchAll(\PDO::FETCH_CLASS, $className);
    }

    public function getLastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    private function createDemoData(): void
    {
        $this->pdo->exec(
            "CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nickname TEXT NOT NULL UNIQUE,
                email TEXT NOT NULL UNIQUE,
                is_confirmed INTEGER NOT NULL DEFAULT 0,
                role TEXT NOT NULL CHECK(role IN ('admin', 'user')),
                password_hash TEXT NOT NULL,
                auth_token TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )"
        );

        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS articles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                author_id INTEGER NOT NULL,
                name TEXT NOT NULL,
                text TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )'
        );

        $usersCount = (int) $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

        if ($usersCount === 0) {
            $this->pdo->exec(
                "INSERT INTO users (nickname, email, is_confirmed, role, password_hash, auth_token, created_at) VALUES
                    ('admin', 'admin@gmail.com', 1, 'admin', 'hash1', 'token1', CURRENT_TIMESTAMP),
                    ('user', 'user@gmail.com', 1, 'user', 'hash2', 'token2', CURRENT_TIMESTAMP)"
            );
        }

        $count = (int) $this->pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn();

        if ($count > 0) {
            return;
        }

        $this->pdo->exec(
            "INSERT INTO articles (author_id, name, text, created_at) VALUES
                (1, 'Статья №1', 'Можно взять что-то вроде Lorem Ipsum', CURRENT_TIMESTAMP),
                (1, 'Статья №2', 'Можно взять что-то вроде Lorem Ipsum', CURRENT_TIMESTAMP)"
        );
    }
}
