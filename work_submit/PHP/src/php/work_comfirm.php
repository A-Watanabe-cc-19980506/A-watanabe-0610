<?php
    session_start();
    $errors = $_SESSION['errors'] ?? []; /*form_checkでエラーが出た場合に$_SESSION['erros']の値を$errorsに入れる*/
    session_destroy(); /*セッションを破棄*/
?>

<html lang="ja">
    <head>
        <title>お問い合わせ確認</title>
        <meta charset="utf=-8">
        <meta name="description" content="株式会社LWF">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="work_comfirm.css">
    </head>
    <body>
        <!-- INQUIRY -->
        <div id="jump_form" class="title_inquiry">
            <h2>お問い合わせ</h2>
        </div>
        <div class="inquiry_box">
            <form method="post" action="work_comfirm.php">
                <table>
                    <tr>
                        <td class="tableheader">お名前</td>
                        <td class="data">
                            <input class="name" type="text" name="name" maxlength="30" required>
                            <p>例)山田 太郎</p>
                            <p class="error_massage">
                                <?php
                                    echo $errors['name'];
                                ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">ご年齢</td>
                        <td class="data">
                            <select class="age" name="age" required>
                                <?php
                                $age_list = [ /*変数を定義*/
                                    1 => '20歳未満',
                                    2 => '20~29歳',
                                    3 => '30~39歳',
                                    4 => '40~49歳',
                                    5 => '50~59歳',
                                    6 => '60~69歳',
                                    7 => '70歳以上'
                                ];
                                ?>
                                
                                <?php foreach($age_list as $key => $value): ?>
                                    <option value=<?php echo $key; ?>><?php echo $value; ?></option>
                                <?php endforeach; ?>

                            </select>
                            <p class="error_massage">
                                <?php
                                    echo $errors['age'];
                                ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">性別</td>
                        <td class="data">
                            <label><input class="sex" type="radio" name="sex" value="men" required>男性</label>
                            <br>
                            <label><input class="sex" type="radio" name="sex" value="women" required>女性</label>
                            <p class="error_massage">
                                <?php
                                    echo $errors['sex'];
                                ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">お問い合わせ内容</td>
                        <td class="data">
                            <textarea class="textarea" type="text" name="inquirytext" maxlength="1000" required></textarea>
                            <p class="error_massage">
                                <?php
                                    echo $errors['inquirytext'];
                                ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </form>
            <p class="push_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <input class="send" type="submit" value="送信">
        </div>
    <script src="work.js"></script>
    </body>
</html>