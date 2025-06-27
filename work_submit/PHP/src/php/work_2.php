<?php
// セッションの開始
session_start();
?>

<html>

<head>
    <meta charset='utf-8'>
    <title>問い合わせー確認</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' href="work_2.css" type="text/css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="inquiry">
        <?php

        // トークン生成
        $csrfToken = random_bytes(16);
        $csrf_token = bin2hex($toke_byte);
        // ほぞん
        $_SESSION['csrf_token'] = $csrf_token;
        ?>
        <form id="main_from" method="post" action="http://localhost:8080/php/work_3.php">
            <!-- // hiddenで生成したトークンを埋め込む -->
            <input type="hidden" name="_token" value="<?= csrf_token; ?>">

            <div class="from_contents">

                <?php


                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name = $_POST['name'] ?? '';
                    $errors = [];
                }

                if ($name === '') {
                    $errors['name'] = 'このフィールドを入力してください。';
                }

                if (empty($errors)) {
                }

                ?>

                <!-- 名前 -->
                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">お名前</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="name"
                            value="<?php echo htmlspecialchars($name ?? '', ENT_QUOTES); ?>">
                        <p class="long_text"><?php echo htmlspecialchars($name ?? '', ENT_QUOTES); ?></p>
                    </div>
                </div>

                <?php
                $age = $_POST['age'] ?? '';
                $labels = [
                    '1' => '20歳未満',
                    '2' => '20～29歳',
                    '3' => '30～39歳',
                    '4' => '40～49歳',
                    '5' => '50～59歳',
                    '6' => '60～69歳',
                    '7' => '70～79歳'
                ];
                $label = $labels[$age] ?? '';
                ?>

                <!-- 年齢 -->
                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">年齢</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="age" value="<?= htmlspecialchars($age, ENT_QUOTES) ?>">
                        <p class="long_text"><?= htmlspecialchars($label, ENT_QUOTES) ?></p>
                    </div>
                </div>
                <!-- 性別 -->

                <?php
                $gender = $_POST['gender'] ?? '';
                $labels = ['1' => '男性', '2' => '女性'];
                $label = $labels[$gender] ?? '';
                $errors = [];

                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    header('Location: index.php');
                    exit;
                }

                ?>

                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">性別</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="gender" value="<?= htmlspecialchars($gender, ENT_QUOTES) ?>">
                        <p class="long_text"><?= htmlspecialchars($label, ENT_QUOTES) ?></p>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->

                <?php
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    header('Location: form.php');
                    exit;
                }

                $content = $_POST['content'] ?? '';
                ?>


                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">お問い合わせ内容</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="content" value="<?= htmlspecialchars($content, ENT_QUOTES) ?>">
                        <p class="long_text"><?= htmlspecialchars($content, ENT_QUOTES) ?></p>
                    </div>
                </div>
            </div>
            <p class="to_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <!-- ボタン -->
            <div class="button_div">
                <input class="button" type="submit" value="送信">
                <input class="button" type="button" onclick="history.back()" value="戻る">
            </div>
        </form>
    </div>
</body>

</html>