
<?php

$databaseUrl = getenv('DATABASE_URL');

if (!$databaseUrl) {
    http_response_code(500);
    exit("Database configuration is missing.");
}

try {
    $url = parse_url($databaseUrl);

    $host = $url['host'];
    $port = $url['port'] ?? 5432;
    $dbname = ltrim($url['path'], '/');
    $username = rawurldecode($url['user']);
    $password = rawurldecode($url['pass']);

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";

    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Create the contact table if it doesn't exist.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id SERIAL PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(254) NOT NULL,
            subject VARCHAR(200) NOT NULL,
            message TEXT NOT NULL,
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status VARCHAR(50) DEFAULT 'new'
        )
    ");

} catch (Throwable $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}
