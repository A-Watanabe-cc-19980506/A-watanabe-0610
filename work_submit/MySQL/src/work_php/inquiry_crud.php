<?php

//問い合わせ内容登録
function insertInquiryInfo(PDO $pdo, array $insertData): bool
{
  $pdo->beginTransaction();

  $sql = <<<SQL
    INSERT INTO contact_info (
      name,
      age,
      gender,
      question,
      display_flg,
      request
    ) VALUES (
      :name,
      :age,
      :gender,
      :question,
      :display_flg,
      :request
    )
  SQL;

  try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":name",        $insertData["name"],        PDO::PARAM_STR);
    $stmt->bindValue(":age",         $insertData["age"],         PDO::PARAM_INT);
    $stmt->bindValue(":gender",      $insertData["gender"],      PDO::PARAM_INT);
    $stmt->bindValue(":question",    $insertData["content"],     PDO::PARAM_STR);
    $stmt->bindValue(":display_flg", $insertData["display_flg"], PDO::PARAM_INT);
    $stmt->bindValue(":request",     $insertData["request"],     $insertData["request"] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);

    $res = $stmt->execute();

    if ($res) {
      $pdo->commit();
      return true;
    } else {
      $pdo->rollBack();
      return false;
    }
  } catch (PDOException $e) {
    $pdo->rollBack();
    return false;
  }
}

//問い合わせ内容取得
function selectInquiryInfo(PDO $pdo)
{
  $sql = <<<SQL
    SELECT
        age
      , gender
      , question
    FROM
      contact_info
    WHERE
      display_flg = 1
    ORDER BY
      id DESC
  SQL;

  try {
    $stmt = $pdo->prepare($sql);
    $res = $stmt->execute();

    if ($res) {
      $getData = $stmt->fetchall();
      return $getData;
    }
    return false;
  } catch (PDOException $e) {
    return false;
  }
}
