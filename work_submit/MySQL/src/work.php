<?php
session_start();
$name   = $_SESSION["name"]   ?? "";
$age    = $_SESSION["age"]    ?? "";
$gender = $_SESSION["gender"] ?? "";
$detail = $_SESSION["detail"] ?? "";
$request = $_SESSION["request"] ?? "";
$nameErr   = $_SESSION["input-name-err"]   ?? "";
$ageErr    = $_SESSION["age-err"]          ?? "";
$genderErr = $_SESSION["gender-err"]       ?? "";
$detailErr = $_SESSION["input-detail-err"] ?? "";
$requestErr = $_SESSION["input-request-err"] ?? "";
$is_public  = $_SESSION["is_public"] ?? "0";
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>株式会社LWF</title>
</head>

<body>
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <div id="hamburger_nav">
        <ul class="link_collection">
            <li class="grobal_link"><a href="#fruits_life" class="grobal_anchor">果物のある生活</a></li>
            <li class="grobal_link"><a href="#fruits_introduction" class="grobal_anchor">果物紹介</a></li>
            <li class="grobal_link"><a href="#toiawase" class="grobal_anchor">お問い合わせ</a></li>
            <li class="grobal_link"><a href="http://localhost:8080/question_list.php" class="grobal_anchor">お問い合わせ一覧</a></li>
        </ul>
    </div>
    <nav id="nav">
        <p class="logo">株式会社LWF</p>
        <div class="nav_box" id="nav_box">
            <ul class="menu">
                <li class="link">
                    <a href="#fruits_life" class="link_name">果物のある生活</a>
                </li>
                <li class="link">
                    <a href="#fruits_introduction" class="link_name">果物紹介</a>
                </li>
                <li class="link">
                    <a href="#toiawase" class="link_name">お問い合わせ</a>
                </li>
                <li class="link">
                    <a href="http://localhost:8080/question_list.php" class="link_name">お問い合わせ一覧</a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="mask" id="mask"></div>
    <div class="top_fruits">
        <div class="text_box">
            <p class="fruits_life">果物のある生活を</p>
        </div>
    </div>
    <h2 id="fruits_life" class="life_title">果物のある生活</h2>
    <div class="life">
        <div class="card">
            <div class="title">
                <h2 class="circle_title circle_title_1">健康</h2>
            </div>
            <div>
                <div class="explain">
                    <h3 class="content_h3">健康的な生活の助けに</h3>
                    <p class="content_text_1 ">いつの時代も、健康の悩みは尽きないものです。</p>
                    <p class="content_text_1 ">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                    <p class="content_text_1 ">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                    <p class="content_text_1 ">
                        認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                    </p>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="title">
                <h2 class="circle_title circle_title_2">美容</h2>
            </div>
            <div>
                <div class="explain">
                    <h3 class="content_h3">内側からキレイに</h3>
                    <p class="content_text_2 ">果物には美容効果もあります。</p>
                    <p class="content_text_2 ">酸化はシミ・シワ・たるみの原因になりますが、ぶどうに含まれるアントシアンは体の酸化を防ぎます。</p>
                    <p class="content_text_2 ">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                    <p class="content_text_2 ">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                    <p class="content_text_2 ">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="title">
                <h2 class="circle_title circle_title_3">贈品</h2>
            </div>
            <div>
                <div class="explain">
                    <h3 class="content_h3">友達から大切な人まで</h3>
                    <p class="content_text_3 ">最近果物を食べましたか？</p>
                    <p class="content_text_3 ">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                    <p class="content_text_3 ">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                    <p class="content_text_3 ">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                    <p class="content_text_3 ">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                </div>
            </div>
        </div>
    </div>
    <h2 id="fruits_introduction" class="sub_title">果物紹介</h2>
    <div class="gallery">
        <div class="slider_div">
            <div class="photo_div">
                <img class="photo" src="img/orange.jpg" alt="オレンジの画像及び効能と選び方の説明">
            </div>
            <div class="slider_content slider_content_1">
                <h3 class="content_title">オレンジ</h3>
                <h4 class="content_subtitle">効能</h4>
                <ul class="content_ul">
                    <li class="slider_text">豊富なビタミンCには美容効果がある</li>
                    <li class="slider_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                    <li class="slider_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                </ul>
                <h4 class="content_subtitle">良いオレンジの選び方</h4>
                <ul class="content_ul">
                    <li class="slider_text">濃いオレンジ色でツヤがある</li>
                    <li class="slider_text">持つと重量感がある</li>
                    <li class="slider_text">皮が薄めでなめらか</li>
                </ul>
            </div>
        </div>
        <div class="slider_div slider_div_hide">
            <div class="photo_div">
                <img class="photo" src="img/grape.jpg" alt="ブドウの画像及び効能と選び方の説明">
            </div>
            <div class="slider_content slider_content_2">
                <h3 class="content_title">ブドウ</h3>
                <h4 class="content_subtitle">効能</h4>
                <ul class="content_ul">
                    <li class="slider_text">眼精疲労に効果があるアントシアンを多く含む</li>
                    <li class="slider_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                    <li class="slider_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                </ul>
                <h4 class="content_subtitle">良いブドウの選び方</h4>
                <ul class="content_ul">
                    <li class="slider_text">軸がきれいな緑色をしている</li>
                    <li class="slider_text">皮にブルーム(白い粉)がついている</li>
                    <li class="slider_text">ハリがある</li>
                </ul>
            </div>
        </div>
        <div class="slider_div slider_div_hide">
            <div class="photo_div">
                <img class="photo" src="img/strawberry.jpg" alt="イチゴの画像及び効能と選び方の説明">
            </div>
            <div class="slider_content slider_content_3">
                <h3 class="content_title">イチゴ</h3>
                <h4 class="content_subtitle">効能</h4>
                <ul class="content_ul">
                    <li class="slider_text">豊富なビタミンCには美容効果がある</li>
                    <li class="slider_text">貧血予防になる葉酸を含む</li>
                    <li class="slider_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                </ul>
                <h4 class="content_subtitle">良いイチゴの選び方</h4>
                <ul class="content_ul">
                    <li class="slider_text">ヘタがピンとしている</li>
                    <li class="slider_text">果実の先端まで赤い</li>
                    <li class="slider_text">甘い香りがする</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="select_area">
        <div class="button_cover">
            <div class="select_button select_1"></div>
        </div>
        <div class="button_cover">
            <div class="select_button select_2"></div>
        </div>
        <div class="button_cover">
            <div class="select_button select_3"></div>
        </div>
    </div>
    <h2 id="toiawase">お問い合わせ</h2>
    <div class="inquiry">
        <form id="main_form" action="confirm.php" method="post"> <!-- actionとmethod追加 -->
            <div class="form">
                <div class="form_block">
                    <div class="form_item">
                        <label class="form_item_text" for="name">お名前</label>
                    </div>
                    <div class="form_content">
                        <!-- requiredとmaxlength追加 -->
                        <input class="form_input" type="text" name="name" id="name" required maxlength="30"
                            value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="form_text">例)山田 太郎</p>
                        <p class="error-msg"><?php echo $nameErr; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_item">
                        <label class="form_item_text" for="age">ご年齢</label>
                    </div>
                    <div class="form_content">
                        <select class="form_select" name="age" id="age" required>
                            <?php
                            $ages = [
                                0 => '20歳未満',
                                1 => '20~29歳',
                                2 => '30~39歳',
                                3 => '40~49歳',
                                4 => '50~59歳',
                                5 => '60~69歳',
                                6 => '70歳以上',
                            ];
                            foreach ($ages as $value => $label): ?>
                                <option value="<?= $value ?>"
                                    <?php if ($value == $age) echo 'selected'; ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="error-msg"><?php echo $ageErr; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_item">
                        <label class="form_item_text">性別</label>
                    </div>
                    <div class="form_content">
                        <div>
                            <input class="form_radio" id="radio1" type="radio" name="gender" value="1" required
                                <?php if ($gender == "1") echo 'checked'; ?>>
                            <label for="radio1">男性</label>
                        </div>
                        <div>
                            <input class="form_radio" id="radio2" type="radio" name="gender" value="2"
                                <?php if ($gender == "2") echo 'checked'; ?>>
                            <label for="radio2">女性</label>
                        </div>
                        <p class="error-msg"><?php echo $genderErr; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_item">
                        <label class="form_item_text" for="toiawase_text">お問い合わせ内容</label>
                    </div>
                    <div class="inquiry_text">
                        <textarea class="form_textarea" name="detail" id="toiawase_text" required maxlength="1000"><?php echo htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        <p class="error-msg"><?php echo $detailErr; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_item">
                        <label class="form_item_text" for="request">ご要望</label>
                    </div>
                    <div class="inquiry_text">
                        <textarea class="form_textarea" name="request" id="request" required maxlength="1000"><?php echo htmlspecialchars($request, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        <p class="error-msg"><?php echo $requestErr; ?></p>
                    </div>
                </div>
            </div>
            <div class="public_checkbox">
                <input type="checkbox" name="is_public" id="is_public" value="1"
                    <?php if (!empty($_SESSION['is_public'])) echo 'checked'; ?>>
                <label for="is_public">問い合わせ内容を公開する</label>
            </div>
            <p class="confirm">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" value="送信">
            </div>
        </form>
    </div>
    <footer>
        <div class="footer">
            <p class="footer_text">2022 ©Carecon</p>
        </div>
    </footer>
    <script src="work.js"></script>
</body>

</html>