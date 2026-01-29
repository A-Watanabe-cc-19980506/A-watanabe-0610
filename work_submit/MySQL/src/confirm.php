
<?php
  session_start();

  if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
      header('Location: work.php');
      exit;
  }

  $kind = [];
  $kind[1] = '20歳未満';
  $kind[2] = '20~29歳';
  $kind[3] = '30~39歳';
  $kind[4] = '40~49歳';
  $kind[5] = '50~59歳';
  $kind[6] = '60~69歳';
  $kind[7] = '70歳以上';


  $name = trim($_POST['name'] ?? '');
  $age = trim($_POST['age'] ?? '');
  $gender = trim($_POST['gender'] ?? '');
  $contact_body = trim($_POST['contact_body'] ?? '');
  $request = trim($_POST['request'] ?? '');

  //公開チェックボックス判定
  $publicOk = trim($_POST['public_ok']);

  $errors = [];

  if($name === ''){
    $errors['name'] = 'この項目は必須です。';
  } elseif (mb_strlen($name) > 30) {
      $errors['name'] = '名前は30文字以内で入力してください。';
  }

  if($age === ''){
    $errors['age'] = 'この項目は必須です。';
  } elseif (!array_key_exists($age, $kind)) {
      $errors['age'] = '正しい年齢を記載してください。';
  }

  if($gender === ''){
    $errors['gender'] = 'この項目は必須です。';
  }

  if($contact_body === ''){
    $errors['contact_body'] = 'この項目は必須です。';
  } elseif (mb_strlen($contact_body) > 1000) {
      $errors['contact_body'] = '1000文字以内で入力してください。';
  }

  if($request !== '' && mb_strlen($request) > 1000) {
    $errors['request'] = 'ご要望は1000文字以内で入力してください。';
  }

  if(!empty($errors)){

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;

    header('Location: work.php#inquiry_link');
    exit;
  }

  $_SESSION['form'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'contact_body' => $contact_body,
    'public_ok'=> $publicOk,
    'request' => $request,
  ];
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認-</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <div class="inquiry">
      <form class="main_form" method="post" action="complete.php">
        <div class="question_min_box">
          <div class= "form_row">
            <div class="form_item">
              <strong class="form_item_text">
                お名前
              </strong>
            </div>
            <div class="form_content">
              <p class="long_text">
                <?= htmlspecialchars($name, ENT_QUOTES) ?>
              </p>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">
                ご年齢
              </strong>
            </div>
            <div class="form_content">
              <p class>
                <?= htmlspecialchars($kind[$age], ENT_QUOTES) ?>
              </p>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">
                性別
              </strong>
            </div>
            <div class="form_content">
              <div>
                <p class>
                  <?php echo htmlspecialchars($gender, ENT_QUOTES) ?>
                </p>
              </div>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">
                お問い合わせ内容                  
              </strong>
            </div>
            <div class="form_content">
              <p class="long_text">
                <?= htmlspecialchars($contact_body, ENT_QUOTES) ?>
              </p>                    
            </div>
          </div>
          <div class="form_row form_row_last2">
            <div class="form_item">
              <strong class="form_item_text">
                ご要望
              </strong>
            </div>
            <div class="form_content">
              <p class="long_text">
                <?= htmlspecialchars($request, ENT_QUOTES) ?>
              </p>
            </div>
          </div>
          <?php if ($publicOk): ?>
            <p style="font-family: Serif; text-align: center; color:red;">問い合わせを公開する</p>
          <?php else: ?>
            <p style="font-family: Serif; text-align: center;">問い合わせを公開しない</P>
          <?php endif; ?>
          <input type="hidden" name="public_ok" value="<?= $publicOk ? '1' : ''; ?>">
        </div>
        <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
          <input class="form_button" type="submit" value="送信">
          <input class="form_button" type="button" onclick="history.back()" value="戻る">
        </div>
      </form>
    </div>
  </body>
</html>