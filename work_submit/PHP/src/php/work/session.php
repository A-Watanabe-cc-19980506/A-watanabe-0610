<?php
  session_start();
  $name = "";
  $age = "";
  $gender = "";
  $content = "";

  $error = [];

  if (isset($_POST)) {
    if (empty($_POST['name'])) {
      $error[] = 'この項目は必須です。';
    }
    if (empty($_POST['age'])) {
      $error[] = 'この項目は必須です。';
    }
    if (empty($_POST['gender'])) {
      $error[] = 'この項目は必須です。';
    }
    if (empty($_POST['content'])) {
      $error[] = 'この項目は必須です。';
    }
  }

  require("work.php");
?>