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

//名前チェック
function validateName($name)
{
  if (empty($name)) {
    return [ERROR_REQUIRED_FIELD, null];
  }
  if (mb_strlen($name) > INPUT_MAX_LENGTH_30) {
    return [ERROR_INPUT_MAX_LENGTH_30, null];
  }
  return [null, $name];
}

//年齢チェック
function validateAge($age, $arrayAge)
{
  if (empty($age)) {
    return [ERROR_REQUIRED_FIELD, null];
  }
  //POST値が年齢リストのキーになければエラーを返す
  if (!array_key_exists($age, $arrayAge)) {
    return [ERROR_INVALID_VALUE, null];
  }
  return [null, $age];
}

//性別チェック
function validateGender($gender)
{
  if (empty($gender)) {
    return [ERROR_REQUIRED_FIELD, null];
  }
  //男性：1、女性：2以外の値はエラーを返す
  if (($gender !== GENDER_CODE_MALE) && ($gender !== GENDER_CODE_FEMALE)) {
    return [ERROR_INVALID_VALUE, null];
  }
  return [null, $gender];
}

//問い合わせ内容チェック
function validateContent($content)
{
  if (empty($content)) {
    return [ERROR_REQUIRED_FIELD, null];
  }
  if (mb_strlen($content) > INPUT_MAX_LENGTH_1000) {
    return [ERROR_INPUT_MAX_LENGTH_1000, null];
  }
  return [null, $content];
}

//ご要望チェック
function validateRequest($request)
{
  if (mb_strlen($request) > INPUT_MAX_LENGTH_1000) {
    return [ERROR_INPUT_MAX_LENGTH_1000, null];
  }
  return [null, $request];
}

//公開/非公開チェック
function validateDisplayFlg($display_flg)
{
  if (!isset($display_flg)) {
    return [ERROR_REQUIRED_FIELD, null];
  }
  if (($display_flg !== "0") && ($display_flg !== "1")) {
    return [ERROR_INVALID_DISPLAY_FLG, null];
  }
  return [null, $display_flg];
}

//バリデーション結果をエラー配列または validatedData 配列に格納する
function applyValidateResult(&$errors, &$validatedData, $key, $result)
{
  [$error, $value] = $result;
  if ($error) {
    $errors[$key] = $error;
  } else {
    $validatedData[$key] = $value;
  }
}

//各バリデーション関数の実行
function validatePostData($postData, $arrayAge)
{
  $errors = [];
  $validatedData = [];
  applyValidateResult($errors, $validatedData, "name", validateName($postData["name"] ?? ""));
  applyValidateResult($errors, $validatedData, "age", validateAge($postData["age"] ?? "", $arrayAge));
  applyValidateResult($errors, $validatedData, "gender", validateGender($postData["gender"] ?? ""));
  applyValidateResult($errors, $validatedData, "content", validateContent($postData["content"] ?? ""));
  applyValidateResult($errors, $validatedData, "request", validateRequest($postData["request"] ?? ""));
  applyValidateResult($errors, $validatedData, "display_flg", validateDisplayFlg($postData["display_flg"] ?? null));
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

//性別コード変換
function getGenderValue($genderCode)
{
  return $genderCode === GENDER_CODE_MALE ? "男性" : "女性";
}
