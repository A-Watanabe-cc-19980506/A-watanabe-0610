<?php

define('DB_USERNAME', 'user');
define('DB_PASSWORD', 'password');
define('DSN', 'mysql:host=db;dbname=database;charset=utf8mb4');

function db_connect(): PDO {
    $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $dbh;
}

?>
