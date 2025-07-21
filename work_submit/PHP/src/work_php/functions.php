<?php

//年齢リスト生成関数
function createAgeList($arrayAge)
{
  $string = "";
  foreach ($arrayAge as $key => $value) {
    $string = $string . '<option value="' . $key . '">' . $value . '</option>';
  }
  return $string;
}

//バリデーション関数（エラーメッセージとバリデーションOKな値を返却）
function validatePostData($postData, $arrayAge)
{
  $errors = [];
  $validatedData = [];
  //名前チェック
  if (empty($postData["name"])) {
    $errors["name"] = ERROR_REQUIRED_FIELD;
  } elseif (mb_strlen($postData["name"]) > USER_NAME_MAX_LENGTH) {
    $errors["name"] = ERROR_USER_NAME_MAX_LENGTH;
  } else {
    $validatedData["name"] = $postData["name"];
  }

  //年齢チェック
  if (empty($postData["age"])) {
    $errors["age"] = ERROR_REQUIRED_FIELD;
  }
  //POST値が年齢リストになければ「値が不正です。」エラーを返す
  elseif (!array_key_exists($postData["age"], $arrayAge)) {
    $errors["age"] = ERROR_INVALID_VALUE;
  } else {
    $validatedData["age"] = $postData["age"];
  }

  //性別チェック
  if (empty($postData["gender"])) {
    $errors["gender"] = ERROR_REQUIRED_FIELD;
  }
  //男性：1、女性：2以外は「値が不正です。」エラーを返す
  elseif (($postData["gender"] !== GENDER_CODE_MALE) && ($postData["gender"] !== GENDER_CODE_FEMALE)) {
    $errors["gender"] = ERROR_INVALID_VALUE;
  } else {
    $validatedData["gender"] = $postData["gender"];
  }

  //問い合わせ内容チェック
  if (empty($postData["content"])) {
    $errors["content"] = ERROR_REQUIRED_FIELD;
  } elseif (mb_strlen($postData["content"]) > INQUIRY_CONTENT_MAX_LENGTH) {
    $errors["content"] = ERROR_INQUIRY_CONTENT_MAX_LENGTH;
  } else {
    $validatedData["content"] = $postData["content"];
  }

  return ["errors" => $errors, "validatedData" => $validatedData];
}

//エスケープ関数
function escapeHtml($string)
{
  return htmlspecialchars($string, ENT_QUOTES, "UTF-8");
}

//トークンチェック関数
function isValidToken($postTokenKey, $sessionTokenKey)
{
  return isset($postTokenKey, $sessionTokenKey) && hash_equals($postTokenKey, $sessionTokenKey);
}
