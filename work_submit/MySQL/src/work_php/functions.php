<?php

//年齢リスト生成関数
function generateAgeOptions($arrayAge)
{
  $string = "";
  foreach ($arrayAge as $key => $value) {
    $string = $string . '<option value="' . $key . '">' . $value . '</option>';
  }
  return $string;
}

//名前チェック
function validateName($name)
{
  if (empty($name)) {
    return ERROR_REQUIRED_FIELD;
  }
  if (mb_strlen($name) > MAX_LENGTH_NAME) {
    return sprintf(ERROR_MAX_LENGTH, MAX_LENGTH_NAME);
  }
  return null;
}

//年齢チェック
function validateAge($age, $arrayAge)
{
  if (empty($age)) {
    return ERROR_REQUIRED_FIELD;
  }
  //POST値が年齢リストのキーになければエラーを返す
  if (!array_key_exists($age, $arrayAge)) {
    return ERROR_INVALID_VALUE;
  }
  return null;
}

//性別チェック
function validateGender($gender)
{
  if (empty($gender)) {
    return ERROR_REQUIRED_FIELD;
  }
  //男性：1、女性：2以外の値はエラーを返す
  if (($gender !== GENDER_CODE_MALE) && ($gender !== GENDER_CODE_FEMALE)) {
    return ERROR_INVALID_VALUE;
  }
  return null;
}

//問い合わせ内容チェック
function validateContent($content)
{
  if (empty($content)) {
    return ERROR_REQUIRED_FIELD;
  }
  if (mb_strlen($content) > MAX_LENGTH_LONG_TEXT) {
    return sprintf(ERROR_MAX_LENGTH, MAX_LENGTH_LONG_TEXT);
  }
  return null;
}

//ご要望チェック
function validateRequest($request)
{
  if (mb_strlen($request) > MAX_LENGTH_LONG_TEXT) {
    return sprintf(ERROR_MAX_LENGTH, MAX_LENGTH_LONG_TEXT);
  }
  return null;
}

//各バリデーション関数の実行
function validatePostData($postData, $arrayAge)
{
  $errors = [];

  //名前
  $error = validateName($postData["name"] ?? "");
  if ($error) {
    $errors["name"] = $error;
  }

  //年齢
  $error = validateAge($postData["age"] ?? "", $arrayAge);
  if ($error) {
    $errors["age"] = $error;
  }

  //性別
  $error = validateGender($postData["gender"] ?? "");
  if ($error) {
    $errors["gender"] = $error;
  }

  //問い合わせ内容
  $error = validateContent($postData["content"] ?? "");
  if ($error) {
    $errors["content"] = $error;
  }

  //ご要望
  $error = validateRequest($postData["request"] ?? "");
  if ($error) {
    $errors["request"] = $error;
  }

  return $errors;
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

//性別コード変換
function getGenderValue($genderCode)
{
  return $genderCode === GENDER_CODE_MALE ? "男性" : "女性";
}
