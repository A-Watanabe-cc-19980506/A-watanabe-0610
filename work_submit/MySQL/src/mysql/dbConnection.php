<?php

try{
  $dbHost = 'db';
  $dbName = 'database';
  $dbUser = 'user';
  $dbPassword = 'password';

  $dsn="mysql:host=$dbHost;dbname=$dbName";

  $db  = new PDO($dsn, $dbUser, $dbPassword);
  
}catch(PDOException $d){
    echo '失敗';
    exit();
}
