<html>
    <head>
        <meta charst="utf-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href=".\work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div class="inquery">
            <form id="main_form" method="POST" action=".\confirm.php"> <!--フォーム確定-->
                <div class="form_contents">
                    <!--お名前-->
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="form_item_text">お名前</strong>
                            </div>
                            <div class="form_content">
                                <input type="hidden" name="name" value="<?php echo htmlspecialchars($_POST['name']);?>">
                                <p>
                                    <?php echo htmlspecialchars($_POST['name']);?> <!--お名前の入力内容-->
                                </p>
                            </div>
                        </div>
                    <!--ご年齢-->
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="form_item_text">ご年齢</strong>
                            </div>
                            <div class="form_content">
                                <input type="hidden" name="age" value="<?php echo htmlspecialchars($_POST['age']);?>"> 
                                <p>
                                    <?php echo htmlspecialchars($_POST['age']);?><!--年齢の入力内容-->
                                </P>
                            </div>
                        </div>
                    <!--性別-->
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="form_item_text">性別</strong>
                            </div>
                            <div class="form_content">
                                <input type="hidden" name="gender" value="<?php echo htmlspecialchars($_POST['gender']);?>"> 
                                <p>
                                    <?php echo htmlspecialchars($_POST['gender']);?><!--性別の入力内容-->
                                </P>
                            </div>
                        </div>
                    <!-- 問い合わせ -->
                            <div class="form_row">
                                <div class="form_item">
                                    <strong class="form_item_text">お問い合わせ内容</strong>
                                </div>
                                <div class="form_content">
                                    <input type="hidden" name="content" value="<?php echo htmlspecialchars($_POST['content']);?>"> 
                                    <p>
                                        <?php echo htmlspecialchars($_POST['content']);?><!--問い合わせlontext入力内容-->
                                    </P>
                                </div>
                            </div>
                </div>
                    <!--送信ボタン-->
                        <p class="confirm_text to_confirm" >上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                        <div class="button_form_confirm">
                            <input class="form_button" type="submit" value="送信">
                            <input class="form_button" type="button" onclick="history.back()" value="戻る"> 
                        </div>
            </form>
        </div>
                    
        </div>
    </body>

