<?php

function portfolio_database(): PDO
{
    static $database;

    if ($database instanceof PDO) {
        return $database;
    }

    $driver = \App\Core\Settings::get('db_driver', 'sqlite');
    if (!\is_string($driver) || !in_array($driver, ['sqlite', 'mysql'], true)) {
        throw new RuntimeException('The configured database driver is not supported.');
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    if ($driver === 'sqlite') {
        $databasePath = \App\Core\Settings::get('db_path', __DIR__ . '/../data/portfolio.sqlite');
        if (!\is_string($databasePath) || $databasePath === '') {
            throw new RuntimeException('The SQLite database path is not configured.');
        }

        $databaseDirectory = dirname($databasePath);
        if (!is_dir($databaseDirectory) && !mkdir($databaseDirectory, 0770, true) && !is_dir($databaseDirectory)) {
            throw new RuntimeException('Unable to create the database directory.');
        }

        $database = new PDO('sqlite:' . $databasePath, null, null, $options);
        $database->exec('PRAGMA foreign_keys = ON');
        $database->exec('CREATE TABLE IF NOT EXISTS application_meta (key TEXT PRIMARY KEY, value TEXT NOT NULL)');
        $database->exec('BEGIN IMMEDIATE TRANSACTION');

        try {
            initialize_portfolio_schema($database, $driver);
            $database->exec('COMMIT');
        } catch (Throwable $exception) {
            if ($database->inTransaction()) {
                $database->exec('ROLLBACK');
            }
            throw $exception;
        }

        return $database;
    }

    $host = \App\Core\Settings::get('db_host', '');
    $name = \App\Core\Settings::get('db_name', '');
    $username = \App\Core\Settings::get('db_user', '');
    $password = \App\Core\Settings::get('db_password', '');
    $port = filter_var(\App\Core\Settings::get('db_port', 3306), FILTER_VALIDATE_INT);

    if (
        !\is_string($host) || $host === ''
        || !\is_string($name) || $name === ''
        || !\is_string($username) || $username === ''
        || !\is_string($password)
        || $port === false || $port < 1 || $port > 65535
    ) {
        throw new RuntimeException('MySQL settings are incomplete. Configure config/hosting.php.');
    }

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $name);
    $database = new PDO($dsn, $username, $password, $options);
    $database->exec(
        'CREATE TABLE IF NOT EXISTS application_meta (
            meta_key VARCHAR(64) NOT NULL PRIMARY KEY,
            meta_value VARCHAR(16) NOT NULL
         ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );
    initialize_portfolio_schema($database, $driver);

    return $database;
}

function initialize_portfolio_schema(PDO $database, string $driver): void
{
    $keyColumn = $driver === 'sqlite' ? 'key' : 'meta_key';
    $valueColumn = $driver === 'sqlite' ? 'value' : 'meta_value';
    $statement = $database->prepare(
        "SELECT {$valueColumn} FROM application_meta WHERE {$keyColumn} = :key"
    );
    $statement->execute(['key' => 'schema_version']);

    if ($statement->fetchColumn() !== false) {
        return;
    }

    $schemaPath = __DIR__ . ($driver === 'mysql' ? '/schema.mysql.sql' : '/schema.sql');
    $schema = file_get_contents($schemaPath);
    if ($schema === false) {
        throw new RuntimeException('Unable to read the database schema.');
    }

    foreach (explode(';', $schema) as $sqlStatement) {
        $sqlStatement = trim($sqlStatement);
        if ($sqlStatement !== '') {
            $database->exec($sqlStatement);
        }
    }

    $insertMode = $driver === 'sqlite' ? 'INSERT OR IGNORE' : 'INSERT IGNORE';
    $metadataInsert = $database->prepare(
        "{$insertMode} INTO application_meta ({$keyColumn}, {$valueColumn}) VALUES (:key, :value)"
    );
    $metadataInsert->execute(['key' => 'schema_version', 'value' => '1']);
}
