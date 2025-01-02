<?php
include "constants.php";

session_start();

# エラーメッセージ用配列
$errors = [];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: work.php');
    exit;
}

// name を取得
$name = $_POST["name"] ?? "";
// バリデーション
if (trim($name) === "") {
    $errors["name"] = "この項目は必須です。";
}
if (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

// age を取得
$age = $_POST["age"] ?? "";
// バリデーション
if (trim($age) === "") {
    $errors["age"] = "この項目は必須です。";
}
if (!array_key_exists($age, $OPTIONS)) {
    $errors["age"] = "値が不正です。";
}

// gender を取得
$gender = $_POST["gender"] ?? "";
// バリデーション
if (trim($gender) === "") {
    $errors["gender"] = "この項目は必須です。";
}
if (!in_array($gender, ["1", "2"], true)) {
    $errors["gender"] = "値が不正です。";
}

// content を取得
$content = $_POST["content"] ?? "";
// バリデーション
if (trim($content) === "") {
    $errors["content"] = "この項目は必須です。";
}
if (mb_strlen($content) > 1000) {
    $errors['content'] = '1000文字以内で入力してください。';
}

# バリデーションエラーの場合、入力画面にリダイレクト
if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $_POST;
    header('Location: work.php#inquiry_link');
    exit;
}

$_SESSION["name"] = $name;
$_SESSION["age"] = $age;
$_SESSION["gender"] = $gender;
$_SESSION["content"] = $content;

header('Location: confirm.php');

exit;
?>