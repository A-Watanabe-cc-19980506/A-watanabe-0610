<?php
//ゲットメソッドで開いた時の処理
  if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(empty($_POST['name'])) {
      $_SESSION['flash']['name'] = '';
    }
    if(empty($_POST['sex'])) {
      $_SESSION['flash']['sex'] = '';
    }
    if(empty($_POST['content'])) {
      $_SESSION['flash']['content'] = '';
    }
    $age_data = ['20歳未満',
                 '20~29歳',
                 '30~39歳',
                 '40~49歳',
                 '50~59歳',
                 '60~69歳',
                 '70歳以上'
                ];
    if(empty(in_array($age,$age_data))){
      $_SESSION['flash']['age'] = '';
    }
    header("Location: index.php"); 
  }
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="complete.css">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <div class="complete">
            <p>お問い合わせいただき、誠にありがとうございました。</p>
        </div>
        <div class="start">
            <a href="index.php">トップへ戻る</a>
        </div>
    </body>
</html>