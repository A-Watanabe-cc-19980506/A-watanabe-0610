<?php
  session_start();

  /*バリデーションエラー*/
  if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = [];

    if(empty($_POST['name'])) {
      $error['name'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['name']) > 30) {
      $error['name'] = '30文字以内で入力してください。';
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

    if(mb_strlen($_POST['request']) > 1000) {
      $error['request'] = '1000文字以内で入力してください。';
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

  $_SESSION['flg'] = $_POST['flg'];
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
          <?php echo $_POST["name"]; ?>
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
            <?php
              if ($_POST['gender'] === '1') {
                echo '男性';
              } else {
                echo '女性';
              }
            ?>
          </td>
        </tr>
        <tr>
          <th>お問い合わせ内容</th>
          <td>
          <?php echo $_POST["message"]; ?>
          </td>
        </tr>
        <tr>
          <th>ご要望</th>
          <td>
          <?php echo $_POST["request"]; ?>
          </td>
        </tr>
      </table>

      <div class="check">
        <?php if (isset($_SESSION['flg']) && $_SESSION['flg'] === '1'): ?>
        <p style="color: red;">問い合わせを公開する</p>
        <?php else: ?>
        <p>問い合わせを公開しない</p>
        <?php endif; ?>
      </div>
      <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button">
        <input type="submit" value="送信">
        <input type="button" value="戻る" onclick="history.back()">
      </div>
    </form>  
  </body>
</html>

