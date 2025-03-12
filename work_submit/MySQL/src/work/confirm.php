<?php
  session_start();
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    session_destroy();
    header('Location:work.php#form-jump');
    exit();
  }

  $_SESSION['name'] = $_POST['name'];
  $_SESSION['age'] = $_POST['age'];
  $_SESSION['gender'] = $_POST['gender'];
  $_SESSION['content'] = $_POST['content'];
  $_SESSION['request'] = $_POST['request'];
  $_SESSION['open'] = isset($_POST['content-open']) ? $_POST['content-open'] : '';
  
  $fields = ['name', 'age', 'gender', 'content'];
    
  foreach ($fields as $field) {
    if (empty($_SESSION[$field])) {
     $_SESSION["error_$field"] = 'この項目は必須です。';
    }else{
      $_SESSION["error_$field"] = '';
    }
  }

  foreach ($fields as $field) {
    if (empty($_POST[$field])) {
      header('Location:work.php#form-jump');
    exit();
    }
  }
  
  if(!in_array($_SESSION['gender'], ['male','female'])){
    header('Location:work.php#form-jump');
    exit();
  }

  if( 1000 < mb_strlen($_SESSION['content'], 'UTF-8') ||  1000 < mb_strlen($_SESSION['request'], 'UTF-8')){
    header('Location:work.php#form-jump');
    exit();
  }

  $name = $_SESSION["name"];
  $age = $_SESSION["age"];
  $gender = $_SESSION["gender"];
  $content = $_SESSION["content"];
  $request = $_SESSION["request"];
  $open = $_SESSION["open"];

?>
<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
  </head>
  <body>

    <form method="post" action="complete.php" class="confirm-area">
      <div class="confirm-form-area">
        <label for="name" class="form-name">お名前</label>
        <div class="confirm-input-area">
          <div class="confirm-name">
            <?php echo $name ?>
          </div>
        </div>
      </div>
      <div class="confirm-form-area">
        <label for="age" class="form-name">ご年齢</label>
        <div class="confirm-input-area">
          <div class="confirm-age"><?php echo $age ?></div>
        </div>
       </div>
       <div class="confirm-form-area">
        <div class="form-name">性別</div>
        <div class="confirm-input-area input-gender">
          <div class="confirm-gender">
            <?php 
              if($gender == 'male'){
                echo '男性';
                } else {
                echo '女性';
                }
                ?>
          </div>
        </div>
       </div>
       <div class="confirm-form-area">
        <div class="form-name">お問い合わせ内容</div>
        <div class="confirm-input-area">
          <div class="confirm-content">
            <?php echo $content ?>
          </div>
        </div>
        </div>
        <div class="confirm-form-area">
        <div class="form-name">ご要望</div>
        <div class="confirm-input-area">
          <div class="confirm-request">
            <?php echo $request ?>
          </div>
        </div>
        </div>
      </div>
      <?php
      if (empty($open)){
        echo "<p class='confirm-close'>問い合わせ内容を公開しない</p>";
      } else {
        echo "<p class='confirm-open'>問い合わせ内容を公開する</p>";
      }
      ?>
       <br>
       <div class="form-submit-area">
        <p class="confirm-submit-content">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div>
        <input type="submit" value="送信" class="form-submit">
        <button type="button" onclick=history.back() class="form-submit">戻る</button>
        </div>
       </div>
    </form>
  </body>
</html>
