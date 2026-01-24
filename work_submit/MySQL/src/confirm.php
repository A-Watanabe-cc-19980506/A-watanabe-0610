<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
} else {
    $name = $_POST['name']??'';
    $age = intval($_POST['age']?? 0);
    $gender = $_POST['gender']??'';
    $content = $_POST['content']??'';
    $request = $_POST['request']??'';
    $display_flg = $_POST['display_flg'] ?? '0';
}

$name = $_POST["name"] ?? "";
$age = $_POST["age"] ?? "";
$gender = $_POST["gender"] ?? "";
$content = $_POST["content"] ?? "";
$request = $_POST["request"] ?? "";

$gender_list = ['1' => '男性', '2' => '女性'];

$age_list = [
    '1' => '20歳未満',
    '2' => '20~29歳',
    '3' => '30~39歳',
    '4' => '40~49歳',
    '5' => '50~59歳',
    '6' => '60~69歳',
    '7' => '70歳以上',
];
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$_SESSION['posted_data'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'content' => $content,
    'request' => $request,
    'display_flg' => $display_flg,
];

// エラー配列初期化
$errors = [];

// 名前
if ($name === "") {
    $errors['name'] = "この項目は必須です。";
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = "30文字以内で入力してください。";
}

// 年齢
if ($age === "") {
    $errors['age'] = "この項目は項目です。";
} elseif (!array_key_exists($age, $age_list)) {
    $errors['age'] = "値が不正です。";
}

// 性別
if ($gender === "") {
    $errors['gender'] = "この項目は必須です。";
} elseif (!array_key_exists($gender, $gender_list)) {
    $errors['gender'] = "値が不正です。";
}

// 内容
if ($content === "") {
    $errors['content'] = "この項目は必須です。";
} elseif (mb_strlen($content) > 1000) {
    $errors['content'] = "1000文字以内で入力してください。";
}

// 要望
if ($request === "") {
    $errors['request'] = "この項目は必須です。";
} elseif (mb_strlen($request) > 1000) {
    $errors['request'] = "1000文字以内で入力してください。";
}

// 公開・非公開の表示用
$display_flg = $_POST['display_flg'] ?? '0';

if ($display_flg === '1') {
    $display_text = '問い合わせ内容を公開する';
    $class = 'public-on';
} else {
    $display_text = '問い合わせ内容を非公開にする';
    $class = 'public-off';
}

// エラーがある場合
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;

    //入力値を保存
    $_SESSION['old'] = [
        'name' => $name,
        'age' => $age,
        'gender' => $gender,
        'content' => $content,
        'request' => $request,
    ];

    header("Location: index.php#inquiry_link");
    exit;
}
?>
<html>

<head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="confirm.css">
</head>

<body>
    <div class="inquiry">
        <form id="main_form" method="post" action="complete.php">
            <input type="hidden" name="_token" value="lNzr1uO0YzJT5zRjoqcwWE7hHpRs07tSsdVadGZc">
            <div class="form_contents">

                <!-- 名前 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <div <? echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>></div>
                        <div class="long_text">
                            <?= h($name) ?>
                        </div>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <div <? echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>></div>
                        <p class="long_text">
                            <?= h($age_list[$age] ?? '') ?>
                        </p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <div <? echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>></div>
                        <p class="long_text">
                            <?= h($gender_list[$gender] ?? '') ?>
                        </p>
                    </div>
                </div>
                <!-- 問い合わせ -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <div <? echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>></div>
                        <p class="long_text">
                            <?= nl2br(h($content)) ?>
                        </p>
                    </div>
                </div>
            </div>
            <!-- ご要望 -->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">ご要望</strong>
                </div>
                <div class="form_content">
                    <div <? echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>></div>
                    <p class="long_text">
                        <?= nl2br(h($request)) ?>
                    </p>
                </div>
            </div>
            <p class="<?= $class ?>">
                <?= htmlspecialchars($display_text, ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <form action="complete.php" method="post">
                <input type="hidden" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES); ?>">
                <input type="hidden" name="age" value="<?= htmlspecialchars($age, ENT_QUOTES); ?>">
                <input type="hidden" name="gender" value="<?= htmlspecialchars($gender, ENT_QUOTES); ?>">
                <input type="hidden" name="content" value="<?= htmlspecialchars($content, ENT_QUOTES); ?>">
                <input type="hidden" name="request" value="<?= htmlspecialchars($request, ENT_QUOTES); ?>">
                <input type="hidden" name="display_flg" value="<?= htmlspecialchars($display_flg, ENT_QUOTES); ?>">

                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" onclick="history.back()" value="戻る">
                </div>
            </form>
    </div>

</body>

</html>