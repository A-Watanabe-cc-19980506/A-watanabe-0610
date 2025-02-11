<?php
  session_start();

  if (isset($_POST)) {
    if (empty($_POST['name'])) {
      $_SESSION['name'] = 'この項目は必須です。';
    }else{ 
      $_SESSION['name'] = '';
    }
    if (empty($_POST['age'])) {
      $_SESSION['age'] = 'この項目は必須です。';
    }else{ 
      $_SESSION['age'] = '';
    }
      if (empty($_POST['gender'])) {
      $_SESSION['gender'] = 'この項目は必須です。';
    }else{ 
      $_SESSION['gender'] = '';
    }
    if (empty($_POST['content'])) {
      $_SESSION['content'] = 'この項目は必須です。';
    }else{ 
      $_SESSION['content'] = '';
    }
  }
?>
<?php
  if (empty($_POST['name']) || empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['content'])){
    header('Location:work.php#form-jump');
    exit();
  }
?>
<?php
  $allowed_method = 'POST';
  $_request_method = $_SERVER['REQUEST_METHOD'];
  if ($allowed_method != $_request_method) {
    header('Location:work.php');
    exit();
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
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
      $name = $_POST["name"];
      $ages = $_POST["age"];
      $gender = $_POST["gender"];
      $content = $_POST["content"];
    }
    ?>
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
          <div class="conform-age"><?php echo $ages ?></div>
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
<?php
session_destroy();
?>
