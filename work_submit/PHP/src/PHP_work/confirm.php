<?php
  session_start();

  /*バリデーションエラー*/
  if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = [];

    if(empty($_POST['fullname'])) {
      $error['fullname'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['fullname']) > 30) {
      $error['fullname'] = '30文字以内で入力してください。';
    }

    if(empty($_POST['age'])) {
      $error['age'] = 'この項目は必須です。';
    }

    if(empty($_POST['gender'])) {
      $error['gender'] = 'この項目は必須です。';
    }

    if(empty($_POST['message'])) {
      $error['message'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['message']) > 1000) {
      $error['message'] = '1000文字以内で入力してください。';
    }

    //エラーあれば戻る 
    if(count($error) > 0) {
      $_SESSION['error'] = $error;
      header('Location: work.php#inquiry');
      exit();
    }
  }else {
    header('Location: work.php');
    exit();
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <title>お問い合わせ-確認</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
      <link rel="stylesheet" href="confirm.css">
  </head>
  <body>
    <form action="send.php" method="post">
      <table>
        <tr>
          <th>お名前</th>
          <td>
          <?php echo $_POST["fullname"]; ?>
          </td>
        </tr>
        <tr>
          <th>ご年齢</th>
          <td>
          <?php echo $_POST["age"]; ?>
          </td>
        </tr>
        <tr>
          <th>性別</th>
          <td>
            <?php echo $_POST["gender"]; ?>
          </td>
        </tr>
        <tr>
          <th>お問い合わせ内容</th>
          <td>
          <?php echo $_POST["message"]; ?>
          </td>
        </tr>
      </table>
      <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button">
        <input type="submit" value="送信">
        <input type="button" value="戻る" onclick="history.back()">
      </div>
    </form>  
  </body>
</html>
