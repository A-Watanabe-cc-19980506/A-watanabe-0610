<?php

//問い合わせ内容登録
function insertInquiryInfo(PDO $pdo, array $insertData): bool
{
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
    //トランザクションを開始
    $pdo->beginTransaction();

    $stmt = $pdo->prepare($sql);

    //型指定と値のバインド
    $stmt->bindValue(":name",        $insertData["name"],        PDO::PARAM_STR);
    $stmt->bindValue(":age",         $insertData["age"],         PDO::PARAM_INT);
    $stmt->bindValue(":gender",      $insertData["gender"],      PDO::PARAM_INT);
    $stmt->bindValue(":question",    $insertData["content"],     PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', $insertData['display_flg'], PDO::PARAM_BOOL);
    //"request"が空文字またはnullの場合、DBにはNULLをセットする
    if (empty($insertData["request"])) {
      $stmt->bindValue(":request", null, PDO::PARAM_NULL);
    } else {
      $stmt->bindValue(":request", $insertData["request"], PDO::PARAM_STR);
    }

    //SQL実行
    $stmt->execute();

    //成功したらコミット
    $pdo->commit();

    return true;
  } catch (PDOException $e) {
    //エラーが発生した場合はロールバックする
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

    //SQL実行
    $stmt->execute();

    //結果を全て配列として取得して返す
    return $stmt->fetchall();
  } catch (PDOException $e) {

    return false;
  }
}
