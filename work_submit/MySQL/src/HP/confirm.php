<?php
    session_start();
    $is_valid = true;
    $ageRange = ["20歳未満","20~29歳","30~39歳","40~49歳","50~59歳","60~69歳","70歳以上"];
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /HP/work.php');
        exit();
    }
    if(empty($_POST['name'])){
        $_SESSION['flash']['name'] = 'お名前は必ず入力してください。';
        $is_valid = false;
    }elseif(mb_strlen($_POST['name'], 'UTF-8') > 30){
        $_SESSION['flash']['name'] = 'お名前は30文字以内で入力してください。'; 
        $is_valid = false;
    }
    if(empty($_POST['age'])){
        $_SESSION['flash']['age'] = 'ご年齢は必ず入力してください。';
        $is_valid = false;
    }elseif (!in_array($_POST['age'], $ageRange, true)) {
        $_SESSION['flash']['age'] = '選択されたご年齢の値が無効です。';
        $is_valid = false;
    }
    if(empty($_POST['sex'])){
        $_SESSION['flash']['sex'] = '性別は必ず入力してください。';
        $is_valid = false;
    }elseif ($_POST['sex'] !== '1' && $_POST['sex'] !== '2') {
        $_SESSION['flash']['sex'] = '選択された性別の値が無効です。';
        $is_valid = false;
    }
    if(empty($_POST['question'])){
        $_SESSION['flash']['question'] = 'お問い合わせ内容は必ず入力してください。';
        $is_valid = false;
    }elseif(mb_strlen($_POST['question'], 'UTF-8') > 1000){
        $_SESSION['flash']['question'] = 'お問い合わせ内容は1000文字以内で入力してください。'; 
        $is_valid = false;
    }
    if(mb_strlen($_POST['request'], 'UTF-8') > 1000){
        $_SESSION['flash']['request'] = 'ご要望は1000文字以内で入力してください。';
        $is_valid = false;
    }
    if($is_valid == false){
        header('Location: /HP/work.php#form');
        exit();
    }

    $form_data_to_save = $_POST; // まずPOSTデータをコピー
    // display_flg はチェックがなければキーが存在しないため、'1'か'0'に整形して格納
    $form_data_to_save['display_flg'] = isset($_POST['display_flg']) ? '1' : '0';
    // work.phpから送られたCSRFトークンは完了画面には不要なので削除
    unset($form_data_to_save['csrf_token']);
    // 整形したデータをセッションに保存
    $_SESSION['form_data'] = $form_data_to_save;
    
    $token = uniqid('', true);
    $_SESSION['csrf_token_complete'] = $token;

?>

<html>
    <head>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <div id="confirm">
            <table  id="table2" border="1" bordercolor="gray" style="border-collapse: collapse;">
                <tr>
                    <th>お名前</th>
                    <td style="font-family: Meiryo;"><?php echo $_POST['name']?>
                </tr>
                <tr>
                    <th>ご年齢</th>
                    <td style="font-family: Meiryo;"><?php echo $_POST['age']?></td>
                </tr>
                <tr>
                    <th>性別</th>
                    <td style="font-family: Meiryo;">
                        <?php 
                        switch ($_POST['sex']) {
                            case 1:
                                echo "男性";
                                break;
                            case 2:
                                echo "女性";
                                break;
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td style="font-family: Meiryo;"><?php echo $_POST['question']?></td>
                </tr>
                <tr>
                    <th>ご要望</th>
                    <td style="font-family: Meiriyo;"><?php echo $_POST['request']?></td>
                </tr>
            </table>
            <div>
                <?php 
                if (isset($_SESSION['form_data']['display_flg']) && $_SESSION['form_data']['display_flg'] == 1) {
                    echo '<div class="judge"  id="judge_ok">問い合わせを公開する</div>';
                }else{
                    echo '<div class="judge">問い合わせを公開しない</div>';
                }
                ?>
             </div>
            <div id="last_check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
            <form action="complete.php" method="POST">
                <div id="confirm_button">
                    <button class="form_button">送信</button><button class="form_button" type="button" onclick="history.back(-1)">戻る</button>
                </div>
            </form>
        </div>
    </body>
</html>