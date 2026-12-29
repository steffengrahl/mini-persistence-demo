<?php

declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'todo';

return new PDO(
    "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
    getenv('DB_USERNAME') ?: 'todo',
    getenv('DB_PASSWORD') ?: 'todo',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);