<?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
// POST データを受け取る
$name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$age = htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8');
$gender = htmlspecialchars($_POST['gender'], ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($_POST['$message'], ENT_QUOTES, 'UTF-8');
?>

<html>
  <head>
    <meta charset="utf=8">
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
      <div class="last_section">
        <form id="main_form" method="post" action="complete.php">
          <input type="hidden" name="token" value="work.php.form">
          <div class="form_box">
            <div class="form_little_box"> 
              <div class="form_left_title">
                <strong class="left_box_name">お名前</strong>
              </div>
              <div class="right_box">
                <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
                <p class="name_text"><?php echo $age; ?>
                </p>
              </div>  
            </div>

            <div class="form_little_box">
              <div class="form_left_title">
                <strong class="left_box_name">ご年齢</strong>
              </div>
              <div class="right_box">
                <input type="hidden" name="age" value="<?php echo htmlspecialchars($age); ?>">
                <p class="name_text"><?php echo $age; ?>
                </p>
              </div>
            </div>

            <div class="form_little_box">
              <div class="form_left_title">
                <strong class="left_box_name">性別</strong>
              </div>
              <div class="right_box">
                <div>
                  <input id="male" type="radio" name="gender" value="1" required><label for="male">男性</label>
                </div>
                <div>
                  <input id="female" type="radio" name="gender" value="2" required><label for="female">女性</label>
                </div>
              </div>
            </div>
            <div class="form_little_box">
              <div class="form_left_title left_bottom">
                <strong class="left_box_name">お問い合わせ内容</strong>
              </div>
              <div class="right_box right_bottom">
                <?php echo $message; ?>
              </div>
            </div>
          </div>
          <p class="confirm_last_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
          <div class="button">
            <input class="form_button" type="submit" value="送信">
          </div>