<?php
declare(strict_types=1);

function config(): array
{
    static $config;
    return $config ??= is_file(__DIR__ . '/../config/local.php')
        ? require __DIR__ . '/../config/local.php'
        : [
            'dsn' => getenv('DESA_DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=desa_paguyangan;charset=utf8mb4',
            'user' => getenv('DESA_DB_USER') ?: 'root',
            'password' => getenv('DESA_DB_PASSWORD') ?: '',
            'demo' => getenv('DESA_DEMO') === '1',
        ];
}

function db(): PDO
{
    static $pdo;
    $config = config();
    return $pdo ??= new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,
    ]);
}

function query(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function containsPattern(string $text): string
{
    return '%' . strtr($text, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
}
