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
    if(empty($_POST['message'])){
        $_SESSION['flash']['message'] = 'この項目は必須です。';
    }
    if(!$_POST){
      header('Location: /HP/work.php');
      exit();
    }
    if(empty($_POST['name']) || empty($_POST['age']) || empty($_POST['sex']) || empty($_POST['message'])){
      header('Location: /HP/work.php#form');
    }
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
                    <td style="font-family: Meiryo;"><?php echo $_POST['sex']?></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td style="font-family: Meiryo;"><?php echo $_POST['message']?></td>
                </tr>
                <tr>
                    <th>ご要望</th>
                    <td style="font-family: Meiriyo;"><?php echo $_POST['request']?></td>
                </tr>
            </table>
            <div>
                <?php 
                if (isset($_POST['agreement'])){
                    echo '<div class="judge"  id="judge_ok">問い合わせを公開する</div>';
                }else{
                    echo '<div class="judge">問い合わせを公開しない</div>';
                }
                ?>
             </div>
            <div id="last_check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
            <form action="complete.php" method="POST">
                <input type="hidden" name="name" value="<?php echo $_POST['name']; ?>">
                <input type="hidden" name="age" value="<?php echo $_POST['age']; ?>">
                <input type="hidden" name="sex" value="<?php echo $_POST['sex']; ?>">
                <input type="hidden" name="message" value="<?php echo $_POST['message']; ?>">
                <div id="confirm_button">
                    <button class="form_button">送信</button><button class="form_button" type="button" onclick="history.back(-1)">戻る</button>
                </div>
            </form>
        </div>
    </body>
</html>

