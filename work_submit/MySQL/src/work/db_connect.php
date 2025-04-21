<?php
define('DB_USERNAME', 'user');
define('DB_PASSWORD', 'password');
define('DSN', 'mysql:host=db; dbname=database; charset=utf8');
function db_connect()
{
    $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
    return $dbh;
}
?>          