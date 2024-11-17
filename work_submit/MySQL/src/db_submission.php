<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: work.php");
    exit;
}

$_SESSION['submitted'] = "";

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$display_flg = $_POST['display_flg'] ?? '';

require 'db_connect.php';

$sql = "INSERT INTO contact_info
  (name, age, gender, question, display_flg, request)  
  VALUES  (:name, :age, :gender, :question, :display_flg, :request)";

try{
  $stmt = $pdo->prepare($sql);

  $stmt->bindParam(':name', $name, PDO::PARAM_STR);
  $stmt->bindParam(':age', $age, PDO::PARAM_INT);
  $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
  $stmt->bindParam(':question', $content, PDO::PARAM_STR);
  $stmt->bindValue(':display_flg', $display_flg, PDO::PARAM_BOOL); 
  $stmt->bindParam(':request', $request, PDO::PARAM_STR); 

  $stmt->execute();

  $_SESSION['submitted'] = true; 
  header("Location: complete.php"); 
  exit; 
} catch (PDOException $e) {
  echo 'データベースへの保存に失敗しました: ' . $e->getMessage();
}
?>
