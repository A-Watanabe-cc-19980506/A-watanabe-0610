<?php
  session_start();
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    session_destroy();
    header('Location:work.php#form-jump');
    exit();
  }

  $name = $_POST['name'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $content = $_POST['content'];
  
  $fields = ['name', 'age', 'gender', 'content'];
    
  foreach ($fields as $field) {
    if (empty($_POST[$field])) {
     $_SESSION[$field] = 'この項目は必須です。';
    }else{
      $_SESSION[$field] = '';
    }
  }

  foreach ($fields as $field) {
    if (empty($_POST[$field])) {
      header('Location:work.php#form-jump');
    exit();
    }
  }

 ?>
<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
  </head>
  <body>

    <form method="post" action="complete.php" class="conform-area">
      <div class="form-area">
        <label for="name" class="form-name">お名前</label>
        <div class="input-area">
          <div class="conform-name">
            <?php echo $name ?>
          </div>
        </div>
      </div>
      <div class="form-area">
        <label for="age" class="form-name">ご年齢</label>
        <div class="input-area">
          <div class="conform-age"><?php echo $age ?></div>
        </div>
       </div>
       <div class="form-area">
        <div class="form-name">性別</div>
        <div class="input-area input-gender">
          <div class="conform-gender">
            <?php echo $gender ?>
          </div>
        </div>
       </div>
       <div class="form-area">
        <div class="form-name">お問い合わせ内容</div>
        <div class="input-area">
          <div class="conform-content">
            <?php echo $content ?>
          </div>
        </div>
        </div>
       <br>
       <div class="form-submit-area">
        <p class="conform-submit-content">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div>
        <input type="submit" value="送信" class="form-submit">
        <button type="button" onclick=history.back() class="form-submit">戻る</button>
        </div>
       </div>
    </form>
  </body>
</html>
