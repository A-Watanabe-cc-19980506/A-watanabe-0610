<?php
session_start();
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 if(empty($_POST["name"])) {
    $errors["name_error"] = "この項目は必須です。";
  }
  elseif(mb_strlen($_POST["name"]) > 30){
    $errors["name_error"] = "30文字以内で入力してください。";
    }
    if($_POST["age"] === '') {
        $errors["age_error"] = "この項目は必須です。";
   }
   if(empty($_POST["gender"])) {
    $errors["gender_error"] = "この項目は必須です。";
    }
    if(empty($_POST["content"])) {
        $errors["content_error"] = "この項目は必須です。";
    }
    elseif(mb_strlen($_POST["content"]) > 1000) {
        $errors["content_error"] = "1000文字以内で入力してください。";
    }
    if(count($errors) > 0) {
        $_SESSION["errors"] = $errors;
        header("Location: work.php");
        exit();
        }
    else {
        $_SESSION["form"] = $_POST;
        $_SESSION["token"] = bin2hex(random_bytes(32));
    }}

?>
<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="work.css">
        </head>
    <body>
        <div class="inquiry">
            <form id ="main_form" method="post" action="complete.php">
            <input type="hidden" name="_token" value="<?php echo htmlspecialchars($_SESSION["token"]); ?>">
            <div class="form_contents">
                <!--名前-->
                <div class="form_name">
                <div class="form_name_green">
                <strong class="form_name_text">お名前</strong>
                </div>
                <div class="form_content">
                    <input type="hidden" name="name" value="<?php echo htmlspecialchars($_SESSION["form"]["name"]); ?>">
                    <p><?php echo htmlspecialchars($_SESSION["form"]["name"] ); ?></p>
                    </div>
                </div>
                <!--年齢-->
                <div class="form_name">
                <div class="form_name_green">
                <strong class="form_name_text">ご年齢</strong>
                </div>
                <div class="form_content">
                    <input type="hidden" name="age" value="<?php echo htmlspecialchars($_SESSION["form"]["age"]); ?>">
                    <?php
                    $ages = [
                    0 => "20歳未満", 
                    1 => "20~29歳",
                    2 => "30~39歳",
                    3 => "40~49歳",
                    4 => "50~59歳",
                    5 => "60~69歳",
                    6 => "70歳以上",
                    ];
                    $age_key = $_SESSION["form"]["age"] ?? null;
                    if(isset($ages[$age_key])) {
                        echo htmlspecialchars($ages[$age_key]);
                    } else {
                        echo "年齢が選択されていません。";
                    }
                    ?>
                    </div>
                </div>
                <!--性別-->
                <div class="form_name">
                <div class="form_name_green">
                <strong class="form_name_text">性別</strong>
                </div>
                <div class="form_content">
                    <input type="hidden" name="gender" value="<?php echo htmlspecialchars($_SESSION["form"]["gender"]); ?>">
                    <p><?php echo ($_SESSION["form"]["gender"] == 1) ? "男性" : "女性"; ?>
                    </p>
                    </div>
                </div>
                <!--問い合わせ-->
                <div class="form_name">
                <div class="form_name_green">
                <strong class="form_name_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <input type="hidden" name="content"value="<?php echo htmlspecialchars($_SESSION["form"]["content"]); ?>">
                    <p>
                    <?php
                    echo htmlspecialchars($_SESSION["form"]["content"] ?? "");
                    ?>
                    </p>
                    </div>
                </div>
                  <!--ご要望-->
                  <div class="form_name">
                <div class="form_name_green">
                <strong class="form_name_text">ご要望</strong>
                </div>
                <div class="form_content">
                <input type="hidden" name="request" value="<?php echo htmlspecialchars($_SESSION["form"]["request"]); ?>">
                    <p>
                    <?php
                    echo htmlspecialchars($_SESSION["form"]["request"] ?? "");
                    ?>
                    </p>
                </div>
                </div>
                 <!--公開/非公開-->
                 <p>
                 </p>
                 <?php
                  $display_flg = isset($_POST['display_flg']) ? 1 : 0; ?>
                <input type="hidden" name="display_flg" value="<?php echo $display_flg; ?>">
                <p style="font-family: serif; text-align: center; color: <?php echo $display_flg == "1" ? 'red' : 'black'; ?>;">
                <?php echo $display_flg == "1" ? "公開する" : "公開しない"; ?>
                </p>
                </div>
                </div>
                <p class="kakunin">上記の内容でよろしければお間違いなければ、「送信」ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" value="戻る" onclick="history.back()">
                </div>
            </form>
            </div>
            </body>
        </html>