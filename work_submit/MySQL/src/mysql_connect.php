<?php
try {
    $dbh = new PDO(
        'mysql:host=db; dbname=database; charset=utf8',
        'user',
        'password'
    );
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
} catch (PDOException $e) {
    header('Content-Type: text/plain; charset=UTF-8', true, 500);
    exit($e->getMessage());
}
?>
