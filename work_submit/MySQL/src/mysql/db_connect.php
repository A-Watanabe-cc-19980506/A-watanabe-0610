<?php

define('DSN', 'mysql:host=mysql-db-1; dbname=database; charset=utf8');
define('DB_USERNAME', 'user');
define('DB_PASSWORD', 'password');

function db_connect() {
    $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
    return $dbh;
}

?>