<?php
// セッションの開始
session_start();

//GETアクセス回避
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

// フォームデータをセッションに保存
$_SESSION['form_data']['name'] = $_POST['name'] ?? '';
$_SESSION['form_data']['age'] = $_POST['age'] ?? '';
$_SESSION['form_data']['gender'] = $_POST['gender'] ?? '';
$_SESSION['form_data']['content'] = $_POST['content'] ?? '';


if (!empty($errors)) {
    // エラーをセッションに保存とリダイレクト
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'name' => $name,
        'age' => $age,
        'gender' => $age,
        'content' => $age,
    ];

    header('Location: work1.php');
    exit;
}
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



        <!-- 名前 -->
        <?php


        $name = $_POST['name'] ?? '';
        $errors = [];

        // 必須チェック
        if ($name === '') {
            $errors['name'] = 'この項目は必須です。';
        }
        // 30文字以内チェック
        elseif (mb_strlen($name, 'UTF-8') > 30) {
            $errors['name'] = '30文字以内で入力してください。';
        }

        ?>
        <div class="from_box">
            <div class="from_item">
                <strong class="item_name">お名前</strong>
            </div>
            <div class="from_content">
                <p class="long_text"><?php echo htmlspecialchars($name ?? '', ENT_QUOTES); ?></p>
            </div>
        </div>



        <!-- 年齢 -->
        <?php
        $errors = [];
        $age = $_POST['age'] ?? '';
        $age_labels = [
            '1' => '20歳未満',
            '2' => '20～29歳',
            '3' => '30～39歳',
            '4' => '40～49歳',
            '5' => '50～59歳',
            '6' => '60～69歳',
            '7' => '70～79歳'
        ];

        // 必須チェック
        if ($age === '') {
            $errors['age'] = 'この項目は必須です。';
        }
        // 有効かチェック
        elseif (!array_key_exists($age, $age_labels)) {
            $errors['age'] = '値が不正です。';
        }

       $age_label= $age_labels[$age]?? '';

        ?>

        <div class="from_box">
            <div class="from_item">
                <strong class="item_name">年齢</strong>
            </div>
            <div class="from_content">

                <p class="long_text"><?= htmlspecialchars($age_label, ENT_QUOTES) ?></p>
            </div>
        </div>


        <!-- 性別 -->

        <?php
        $errors = [];
        $gender = $_POST['gender'] ?? '';
        $gender_labels = [
            '1' => '男性',
            '2' => '女性'
        ];

        // 必須チェック
        if ($gender === '') {
            $errors['gender'] = 'この項目は必須です。';
        }
        // 有効かチェック
        elseif (!array_key_exists($gender, $gender_labels)) {
            $errors['gender'] = '値が不正です。';
        }

        $gender_label = $gender_labels[$gender] ?? '';
        ?>

        <div class="from_box">
            <div class="from_item">
                <strong class="item_name">性別</strong>
            </div>
            <div class="from_content">
                <p class="long_text"><?= htmlspecialchars($gender_label , ENT_QUOTES) ?></p>
            </div>
        </div>



        <!-- お問い合わせ内容 -->

        <?php
        $content = $_POST['content'] ?? '';
        $errors = [];

        // 必須チェック
        if ($content === '') {
            $errors['content'] = 'この項目は必須です。';
        }
        // 100文字以内チェック
        elseif (mb_strlen($content, 'UTF-8') > 100) {
            $errors['content'] = '100文字以内で入力してください。';
        }
        ?>


        <div class="from_box">
            <div class="from_item">
                <strong class="item_name">お問い合わせ内容</strong>
            </div>
            <div class="from_content">
                <p class="long_text"><?php echo htmlspecialchars($content ?? '', ENT_QUOTES); ?></p>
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