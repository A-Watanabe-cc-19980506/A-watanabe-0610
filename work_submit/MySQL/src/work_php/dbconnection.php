<?php

function dbConnection(): ?PDO
{
  $dbHost = "db";
  $dbName = "database";
  $dbCharset = "utf8";
  $dbUserName = "user";
  $dbPassWord = "password";
  $dsn = "mysql:host=$dbHost; dbname=$dbName; charset=$dbCharset";

  try {
    $pdo = new PDO($dsn, $dbUserName, $dbPassWord);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
  } catch (PDOException $e) {
    return null;
  }
}
