<?php
require_once 'db_connect.php';

$pdo = db_connect();

$sql = 'INSERT INTO test_table (name, age) VALUES (:name, :age)';
$stmt = $pdo->prepare($sql);

$stmt->bindValue(':name', 'Taro', PDO::PARAM_STR);
$stmt->bindValue(':age', 25, PDO::PARAM_INT);

$success = $stmt->execute();

if ($success) {
    echo 'レコード追加成功！';
} else {
    echo '追加失敗';
}
