<?php
session_start();
$name = isset($_SESSION["name"]) ? $_SESSION["name"] : "";
$age = isset($_SESSION["age"]) ? $_SESSION["age"] : "";
$gender = isset($_SESSION["gender"]) ? $_SESSION["gender"] : "";
$detail = isset($_SESSION["detail"]) ? $_SESSION["detail"] : "";
$errorMessage = isset($_SESSION["errorMessage"]) ? $_SESSION["errorMessage"] : "";
$errorField = isset($_SESSION["errorField"]) ? $_SESSION["errorField"] : "";
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <meta name="description" content="株式会社LWF">
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <header>
        <div id="body-header" class="body-header">
            <div class="body-header__left">
                <p class="body-header__name">株式会社LWF</p>
            </div>
            <div class="body-header__right">
                <a class="body-header__section1" href="#section1">果物のある生活</a>
                <a class="body-header__section2" href="#section2">果物紹介</a>
                <a class="body-header__form" href="#contact">お問い合わせ</a>
            </div>
        </div>
        <div id="body-header-mobile" class="body-header-mobile">
            <div id="mobile-menu-btn" class="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div id="mobile-overlay" class="mobile-overlay"></div>
            <div id="mobile-menu" class="mobile-menu">
                <a class="body-header__section1" href="#section1">果物のある生活</a>
                <a class="body-header__section2" href="#section2">果物紹介</a>
                <a class="body-header__form" href="#contact">お問い合わせ</a>
            </div>
        </div>
    </header>
    <main>
        <div id="main-header" class="main-header">
            <img class="main-header__img" src="../img/main.jpg" alt="果物">
            <p class="main-header__text">果物のある生活を</p>
        </div>
        <div id="section1" class="section1">
            <div class="fruit-life__top">
                <p class="fruit-life__title">果物のある生活</p>
            </div>
            <div class="fruit-life__main">
                <div class="fruit-life__border">
                    <div class="circle circle--health">
                        <p class="fruit-life__thema">健康</p>
                    </div>
                    <div class="fruit-life__subtitle">
                        <p>健康的な生活の助けに</p>
                    </div>
                    <div class="fruit-life__body">
                        <p>いつの時代も、健康の悩みは尽きないものです。</p>
                        <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p>認知機能を向上させる<span class="fruit-life__highlight">プラム</span>、がんを抑える<span
                                class="fruit-life__highlight">柑橘類</span>、胃腸の不快感を和らげる<span
                                class="fruit-life__highlight">キウイ</span>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <div class="fruit-life__border">
                    <div class="circle circle--beauty">
                        <p class="fruit-life__thema">美容</p>
                    </div>
                    <div class="fruit-life__subtitle">
                        <p>内側からキレイに</p>
                    </div>
                    <div class="fruit-life__body">
                        <p>果物には美容効果もあります。</p>
                        <p>酸化はシミ・シワ・たるみの原因になりますが、<span class="fruit-life__highlight">ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p>ビタミンCたっぷりの<span class="fruit-life__highlight">柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p>知る人ぞ知る<span class="fruit-life__highlight">カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
                        <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <div class="fruit-life__border">
                    <div class="circle circle--gift">
                        <p class="fruit-life__thema">贈物</p>
                    </div>
                    <div class="fruit-life__subtitle">
                        <p>友達から大切な人まで</p>
                    </div>
                    <div class="fruit-life__body">
                        <p>最近果物を食べましたか？</p>
                        <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>
        <div id="section2" class="section2">
            <div class="fruit-intro__top">
                <p class="fruit-intro__title">果物紹介</p>
            </div>
            <div class="fruit-intro__main">
                <div class="fruit-showcase">
                    <div id="display-item" class="fruit-showcase__item">
                        <div class="img-container">
                            <img id="img-orange" src="../img/orange.jpg" class="img-orange" alt="オレンジ">
                            <img id="img-grape" src="../img/grape.jpg" class="img-grape" alt="ブドウ">
                            <img id="img-strawberry" src="../img/strawberry.jpg" class="img-strawberry" alt="イチゴ">
                        </div>
                        <div class="fruit-detail">
                            <div id="orange-container">
                                <div class="text-title"><span class="fruit-name">オレンジ</span></div>
                                <div class="text-top-part">
                                    <div class="text-subtitle">効能</div>
                                    <div class="fruit-detail__body">
                                        <p class="function">豊富なビタミンCには美容効果がある</p>
                                        <p class="function">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
                                        <p class="function">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
                                    </div>
                                </div>
                                <div class="text-bottom-part">
                                    <div class="text-subtitle">良いオレンジの選び方</div>
                                    <div class="fruit-detail__body">
                                        <p class="tips">濃いオレンジ色でツヤがある</p>
                                        <p class="tips">持つと重量感がある</p>
                                        <p class="tips">皮が薄めでなめらか</p>
                                    </div>
                                </div>
                            </div>
                            <div id="grape-container">
                                <div class="text-title"><span class="fruit-name">ブドウ</span></div>
                                <div class="text-top-part">
                                    <div class="text-subtitle">効能</div>
                                    <div class="fruit-detail__body">
                                        <p class="function">眼精疲労に効果があるアントシアンを多く含む</p>
                                        <p class="function">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                                        <p class="function">果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                                    </div>
                                </div>
                                <div class="text-bottom-part">
                                    <div class="text-subtitle">良いブドウの選び方</div>
                                    <div class="fruit-detail__body">
                                        <p class="tips">軸がきれいな緑色をしている</p>
                                        <p class="tips">皮にブルーム(白い粉)がついている</p>
                                        <p class="tips">ハリがある</p>
                                    </div>
                                </div>
                            </div>
                            <div id="strawberry-container">
                                <div class="text-title"><span class="fruit-name">イチゴ</span></div>
                                <div class="text-top-part">
                                    <div class="text-subtitle">効能</div>
                                    <div class="fruit-detail__body">
                                        <p class="function">豊富なビタミンCには美容効果がある</p>
                                        <p class="function">貧血予防になる葉酸を含む</p>
                                        <p class="function">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                                    </div>
                                </div>
                                <div class="text-bottom-part">
                                    <div class="text-subtitle">良いイチゴの選び方</div>
                                    <div class="fruit-detail__body">
                                        <p class="tips">ヘタがピンとしている</p>
                                        <p class="tips">果実の先端まで赤い</p>
                                        <p class="tips">甘い香りがする</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="index-button">
                    <div class="btn-container">
                        <div id="orange-btn" class="index-btn index-btn--orange"> </div>
                    </div>
                    <div class="btn-container">
                        <div id="grape-btn" class="index-btn index-btn--grape"> </div>
                    </div>
                    <div class="btn-container">
                        <div id="strawberry-btn" class="index-btn index-btn--strawberry"> </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="contact" class="contact">
            <div class="contact__top">
                <p class="contact__title">お問い合わせ</p>
            </div>
            <div class="contact__main">
                <form id="contact-form" method="post" action="confirm.php" class="submit-form">
                    <table>
                        <tr>
                            <th>
                                <p class="form-label">お名前</p>
                            </th>
                            <td>
                                <div class="form-field">
                                    <input type="text" id="input-name" class="input-name" name="name" required maxlength="30" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                                    <div class="table-example">例)山田　太郎</div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <p class="form-label">ご年齢</p>
                            </th>
                            <td>
                                <div class="form-field">
                                    <select class="combo-age" name="age" required>
                                        <?php
                                        $list = [
                                            "0" => "20歳未満",
                                            "1" => "20~29歳",
                                            "2" => "30~39歳",
                                            "3" => "40~49歳",
                                            "4" => "50~59歳",
                                            "5" => "60~69歳",
                                            "6" => "70歳以上",
                                        ];
                                        foreach ($list as $value => $display) {
                                            if ($value == $age) {
                                                echo "<option value={$value} selected>{$display}</option>";
                                            } else {
                                                echo "<option value={$value}>{$display}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <p class="form-label">性別</p>
                            </th>
                            <td>
                                <div class="form-field">
                                    <div>
                                        <input type="radio" id="male" name="gender" value="male" required <?php if ($gender == "male") {
                                                                                                                echo "checked";
                                                                                                            } ?>>
                                        <label for="male">男性</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="female" name="gender" value="female" required <?php if ($gender == "female") {
                                                                                                                    echo "checked";
                                                                                                                } ?>>
                                        <label for="female">女性</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <p class="form-label">お問い合わせ内容</p>
                            </th>
                            <td>
                                <div class="form-field">
                                    <textarea type="text" id="input-detail" class="input-detail" name="detail" required maxlength="1000" value="<?php echo htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'); ?>"></textarea>
                                </div>
                            </td>
                        </tr>
                    </table>
                    <p class="contact-describe">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <button id="btn-send" type="submit" class="button">送信</button>
                </form>
            </div>
        </div>
    </main>
    <footer>
        <p class="footer-line"></p>
        <p class="footer">2022 ©Carecon</p>
    </footer>

    <script src="./work.js"></script>
    <?php if (!empty($errorField) && !empty($errorMessage)): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var errorField = "<?php echo htmlspecialchars($errorField, ENT_QUOTES, 'UTF-8'); ?>";
                var errorMessage = "<?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>";
                var el = document.getElementById(errorField);
                if (el) {
                    alert(errorMessage);
                    el.scrollIntoView({
                        behavior: "smooth",
                        block: "center"
                    });
                    el.focus();
                }
            });
        </script>
    <?php endif; ?>
</body>

</html>