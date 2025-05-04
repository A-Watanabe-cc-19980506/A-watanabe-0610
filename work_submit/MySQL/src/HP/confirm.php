<?php
    session_start();

    if(empty($_POST['name'])){
        $_SESSION['flash']['name'] = 'この項目は必須です。';
    }
    if(empty($_POST['age'])){
        $_SESSION['flash']['age'] = 'この項目は必須です。';
    }
    if(empty($_POST['sex'])){
        $_SESSION['flash']['sex'] = 'この項目は必須です。';
    }
    if(empty($_POST['question'])){
        $_SESSION['flash']['question'] = 'この項目は必須です。';
    }
    if(!$_POST){
      header('Location: /HP/work.php');
      exit();
    }
    if(empty($_POST['name']) || empty($_POST['age']) || empty($_POST['sex']) || empty($_POST['question'])){
        $_SESSION['flash']['error'] = '必須項目が未入力です。';
        header('Location: /HP/work.php#form');
        exit();
      header('Location: /HP/work.php#form');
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