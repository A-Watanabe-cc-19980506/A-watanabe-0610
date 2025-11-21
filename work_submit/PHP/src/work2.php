<?php
// 送信ボタンが押されたかどうか
if(isset($_POST['button'])){ // #1

    // POSTされたデータをエスケープ処理して変数に格納
    $name  = htmlspecialchars($_POST['name'],ENT_QUOTES | ENT_HTML5);
    $age = htmlspecialchars($_POST['age'],ENT_QUOTES | ENT_HTML5);
    $gender = htmlspecialchars($_POST['gender'],ENT_QUOTES | ENT_HTML5);
    $content = htmlspecialchars($_POST['content'],ENT_QUOTES | ENT_HTML5);

    // エラー配列がなければ異常なし
    if(count($errors) === 0){ // #2
      echo "入力値に異常はありませんでした";
    }else{
      // エラー配列があればエラーを表示
      echo $errors['name'];
      echo $errors['title'];
      echo $errors['body'];
    } // #2
} // #1
?>

<html>

<head>
<meta charset="utf-8">
<link rel="stylesheet" href="work2.css">
<title>お問い合わせ確認</title>
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </meta>
</head>

<body>
<div class="inquiry">
        <form id="main_form" method="post" action="work.html">
        <div class="form_contents">
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お名前</strong>
                </div>
                <div class="form_content">
                    <?php echo h($_POST['name']); ?>
                    <input type="hidden" name="name" value="<?php echo h($_POST['name']); ?>">
                </div>
            </div>
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">ご年齢</strong>
                </div>
                <div class="form_content">
                    <?php
                    $age_options = [
                        1 => '20歳未満',
                        2 => '20~29歳',
                        3 => '30~39歳',
                        4 => '40~49歳',
                        5 => '50~59歳',
                        6 => '60~69歳',
                        7 => '70歳以上'
                    ];
                    $age_value = isset($_POST['age']) ? (int)$_POST['age'] : 0;
                    echo isset($age_options[$age_value]) ? h($age_options[$age_value]) : '不明';
                    ?>
                    <input type="hidden" name="age" value="<?php echo h($age_value); ?>">
                </div>
            </div>
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content">
                    <?php
                    $gender_options = [
                        1 => '男性',
                        2 => '女性'
                    ];
                    $gender_value = isset($_POST['gender']) ? (int)$_POST['gender'] : 0;
                    echo isset($gender_options[$gender_value]) ? h($gender_options[$gender_value]) : '不明';
                    ?>
                    <input type="hidden" name="gender" value="<?php echo h($gender_value); ?>">
                </div>                                          
            </div>
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <?php echo nl2br(h($_POST['inquiry'])); ?>
                    <input type="hidden" name="inquiry" value="<?php echo h($_POST['inquiry']); ?>">
                </div>


            </div>            
            <div class="form_buttons">
                <button class="form_button" type="button" onclick="history.back()">戻る</button>
                <button class="form_button" type="submit" name="submit" value="送信">送信</button>
            </div> 
        </div>
    </form>
</div>
<?php
// エスケープ処理用関数 
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
</body>
</html>
