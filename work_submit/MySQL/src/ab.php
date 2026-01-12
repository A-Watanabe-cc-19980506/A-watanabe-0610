<?php
// DB接続用関数（どこからでも呼べるように）
function getPdo()
{
    $dsn      = 'mysql:host=db;dbname=database;charset=utf8mb4';
    $user     = 'user';
    $password = 'password';

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    return new PDO($dsn, $user, $password, $options);
}
