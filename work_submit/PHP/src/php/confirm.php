<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$errors = [];

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';

// 年齢配列（表示用）
$ages = [
  1 => '20歳未満',
  2 => '20~29歳',
  3 => '30~39歳',
  4 => '40~49歳',
  5 => '50~59歳',
  6 => '60~69歳',
  7 => '70歳以上'
];

// 性別変換
$genders = [
  1 => '男性',
  2 => '女性'
];
//名前は必須です。
if(empty($name)) {
  $errors[] = "名前は必須です。";
} elseif (mb_strlen($name) > 30) {
  $errors[] = '名前は30文字以内で入力してください。';
}
//年齢必須
if(empty($ages)){
  $errors[] = "年齢は必須です。";
} 
//性別必須
if(empty($gender)){
  $errors[] = "性別は必須です。";
}
//コメント必須
if(empty($content)) {
  $errors[] = "コメントは必須です。";}
elseif (mb_strlen($content) > 1000) {
        $errors[] = 'は1000文字以内で入力してください。';
    }
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>お問い合わせ‐確認</title>
<link rel="stylesheet" href="work.css">
</head>
<body>

<?php if (!empty($errors)): ?>

  <h2>エラーがあります</h2>
  <?php foreach ($errors as $e): ?>
    <p style="color:red;"><?php echo $e; ?></p>
  <?php endforeach; ?>

  <a href="work.php">戻る</a>

<?php else: ?>
<h2>確認画面</h2>

   <div class="inquiry">
        <form id="main_form" method="post" action="Finish.php">
          <div class="form_contents">
            <!-- 名前 -->
            <div class="form_row">
              <div class="form_item">
                <strong class="form_item_text">お名前</strong>
              </div>
              <div class="form_content">
                <p><?php echo htmlspecialchars($name); ?></p>
              </div>
            </div>
            <div class="form_row">
              <div class="form_item">
                <strong class="form_item_text">ご年齢</strong>
              </div>
              <div class="form_content">
              <p><?php echo $ages[$age]; ?></p>
              </div>
            </div>
            <div class="form_row">
              <div class="form_item">
                <strong class="form_item_text">性別</strong>
              </div>
              <div class="form_content">
                <p><?php echo $genders[$gender]; ?></p>
              </div>
            </div>
            <div class="form_row">
              <div class="form_item">
                <strong class="form_item_text">お問い合わせ内容</strong>
              </div>
               <div class="form_content">
                 <p><?php echo nl2br(htmlspecialchars($content)); ?></p>
               </div>
            </div>
   </div>
           <div>
             <h2 class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</h2>
           </div>
          <div class="button_div">
            <input class="form_button" type="submit" value="送信"> 
            <input class="form_button" type="button" onclick="history.back()" value="戻る">
          </div>

<?php endif; ?>

</body>
</html>