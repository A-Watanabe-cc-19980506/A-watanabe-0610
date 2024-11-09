<?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        $name = $_POST["name"];
        $age = $_POST["age"];
        $gender = $_POST["gender"];
        $content = $_POST["content"]; 
    } else { 
        header("Location: work_index.php"); 
    } 
?>

<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="work_php.css">
    </head>
    <body>
        <div class="form-link">
            <form action="work_send.php" method="POST" class="form-main">
                <div class="form">
                    <!--名前-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">お名前</strong>
                        </div>
                        <div class="form-content">
                            <p class="sentences">
                                <?php 
                                    echo htmlspecialchars($name, ENT_QUOTES, 'utf-8');
                                ?>
                                <br/>
                            </p>
                        </div>
                    </div>
                    <!--年齢-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">ご年齢</strong>
                        </div>
                        <div class="form-content">
                            <p class>
                                <?php
                                    echo htmlspecialchars($age, ENT_QUOTES, 'utf-8');
                                ?>
                                <br/>
                            </p>
                        </div>
                    </div>
                    <!--性別-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">性別</strong>
                        </div>
                        <div class="form-content">
                            <div>
                                <p class>
                                    <?php
                                        echo htmlspecialchars($gender, ENT_QUOTES, 'utf-8');
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!--お問合せ内容-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">お問い合わせ内容</strong>
                        </div>
                        <div class="form-content">
                            <p class="sentences">
                                <?php
                                    echo htmlspecialchars($content, ENT_QUOTES, 'utf-8');
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                <p class="complete_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="submit_button">
                    <input class="submit" type="submit" value="送信">
                    <input class="submit" type="button" onclick="history.back()" value="戻る">
                </div>
            </form>
        </div>
    </body>
</html>