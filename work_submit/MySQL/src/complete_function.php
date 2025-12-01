<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

unset($_SESSION['old']);

$ages = [
    1 => "20歳未満",
    2 => "20〜29歳",
    3 => "30〜39歳",
    4 => "40〜49歳",
    5 => "50〜59歳",
    6 => "60〜69歳",
    7 => "70歳以上"
];

$genders = [
    1 => "男性",
    2 => "女性"
];

require_once 'db_connect.php';
$pdo = db_connect();

$data = $_SESSION['form_data'];

try {
    $sql = "INSERT INTO contact_info 
            (name, age, gender, question, display_flg, request)
            VALUES (:name, :age, :gender, :question, :display_flg, :request)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'        => $data['name'],
        ':age'         => $data['age'],
        ':gender'      => $data['gender'],
        ':question'    => $data['message'],
        ':display_flg' => $data['display_flg'],
        ':request'     => $data['request']
    ]);
} catch (PDOException $e) {
    echo "データベースエラー: " . htmlspecialchars($e->getMessage());
    exit;
}

unset($_SESSION['form_data']);

header('Location: complete.php');
exit;
