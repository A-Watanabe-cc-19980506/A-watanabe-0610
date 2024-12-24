<?php
  session_start();

  //入力画面からのアクセスでなければ戻す
  if (!isset($_SESSION['form'])) {
    header('Location: work.php');
    exit();
  } else {
      $post = $_SESSION['form'];
  }

  //セッション消す
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['form']);
    header('Location: send.html');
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
    <form action="" method="post">
      <table>
        <tr>
          <th>お名前</th>
          <td>
            <input type="hidden" name="fullname">
            <?php echo htmlspecialchars($post['fullname']); ?>
          </td>
        </tr>
        <tr>
          <th>ご年齢</th>
          <td>
          <input type="hidden" name="age">
          <?php echo htmlspecialchars($post['age']); ?>
          </td>
        </tr>
        <tr>
          <th>性別</th>
          <td>
            <input type="hidden" name="gender">
            <?php echo htmlspecialchars($post['gender']); ?>
          </td>
        </tr>
        <tr>
          <th>お問い合わせ内容</th>
          <td>
            <input type="hidden" name="message">
            <?php echo nl2br(htmlspecialchars($post['message'])); ?>
          </td>
        </tr>
      </table>
      <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button">
        <input type="submit" value="送信">
        <input type="button" value="戻る" onClick="history.back()"/>
      </div>
    </form>  
  </body>
</html>
