<?php
session_start();

// セッション関数
$name = $_SESSION['name'];
$age = $_SESSION['age'];
$gender = $_SESSION['gender'];
$content = $_SESSION['content'];
$iniquity = $_SESSION['iniquity'];
$nameWord = $_SESSION['nameWord'];
$contentWord = $_SESSION['contentWord'];
$requestWord = $_SESSION['requestWord'];

// 変数がnullではなく、空の場合
if (isset($name) && $name == '') {
    $nameBlank = 'お名前は必ず入力してください。';
}
if (isset($age) && $age == '') {
    $ageBlank = 'ご年齢は必ず入力してください。';
}
if (isset($gender) && $gender == '') {
    $genderBlank = '性別は必ず入力してください。';
}
if (isset($content) && $content == '') {
    $contentBlank = 'お問い合わせ内容は必ず入力してください。';
}



?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <link rel="stylesheet" href="work_php.css">
    <title>株式会社LWF</title>
</head>

<body>
    <!-- グローバルナビ -->
    <header id="header">
        <h1>株式会社LWF</h1>
        <nav class="inner_global_nav">
            <ul class="link_collection">
                <li class="global_link"><a href="#lwf_link" class="global_anchor">果物のある生活</a></li>
                <li class="global_link"><a href="#introduction_link" class="global_anchor">果物紹介</a></li>
                <li class="global_link"><a href="#inquiry_link" class="global_anchor">お問い合わせ</a></li>
                <li class="global_link"><a href="question_list.php" class="question_item">お問い合わせ一覧</a></li>
            </ul>
        </nav>
    </header>
    <!-- ハンバーガーメニュー -->
    <div id="menu">
        <div id="mask"></div>
        <div id="hum">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <nav id="nav-content">
            <ul class="link_collection">
                <li class="global_link"><a href="#lwf_link" class="global_anchor">果物のある生活</a></li>
                <li class="global_link"><a href="#introduction_link" class="global_anchor">果物紹介</a></li>
                <li class="global_link"><a href="#inquiry_link" class="global_anchor">お問い合わせ</a></li>
            </ul>
        </nav>
    </div>
    <main>
        <!-- トップ画像とテキスト -->
        <section class="top_photo">
            <div class="text_box">
                <p class="animation_text">果物のある生活を</p>
            </div>
        </section>
        <!-- 目次1.果物のある生活 -->
        <section class="top_main">
            <h2 id="lwf_link" class="sub_title">果物のある生活</h2>
            <div class="content_1">
                <!-- 健康 -->
                <div class="content_border">
                    <div class="animation_health">
                        <h2 class="text_health">健康</h2>
                    </div>
                    <div>
                        <div class="explain_area">
                            <h3 class="text1">健康的な生活の助けに</h3>
                            <div class="content_text_health">
                                <p>いつの時代も、健康の悩みは尽きないものです。</p>
                                <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                                <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                                <p>認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 美容 -->
                <div class="content_border">
                    <div class="animation_beauty">
                        <h2 class="text_beauty">美容</h2>
                    </div>
                    <div>
                        <h3 class="text2">内側からキレイに</h3>
                        <div class="explain_area">
                            <div class="content_text_beauty">
                                <p>果物には美容効果もあります。</p>
                                <p>酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                                <p>ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                                <p>知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                                <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 贈品 -->
                <div class="content_border">
                    <div class="animation_gift">
                        <h2 class="text_gift">贈品</h2>
                    </div>
                    <div>
                        <div class="explain_area">
                            <h3 class="text3">友達から大切な人まで</h3>
                            <div class="content_text_gift">
                                <p>最近果物を食べましたか？</p>
                                <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                                <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                                <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                                <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--目次2.果物紹介-->
        <section class="middle_main">
            <h2 id="introduction_link" class="sub_title">果物紹介</h2>
            <div class="gallery">
                <!-- オレンジ -->
                <div class="slider_div">
                    <div class="photo_div">
                        <img class="photo" src="../img/orange.jpg" alt="オレンジの写真">
                    </div>
                    <div class="slider_content slider_content_1">
                        <h3 class="content_title">オレンジ</h3>
                        <h4 class="content_subtitle">効能</h4>
                        <ul class="content_ul">
                            <li class="slider_text">豊富なビタミンCには美容効果がある</li>
                            <li class="slider_text">ビタミンの1種であるヘスペリジンは血流の流れを良くし、むくみを抑え代謝を良くする</li>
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
                <!-- ブドウ -->
                <div class="slider_div slider_div_hide">
                    <div class="photo_div">
                        <img class="photo" src="../img/grape.jpg" alt="ぶとうの写真">
                    </div>
                    <div class="slider_content slider_content_2">
                        <h3 class="content_title">ブドウ</h3>
                        <h4 class="content_subtitle">効能</h4>
                        <ul class="content_ul">
                            <li class="slider_text">眼精疲労に効果があるアントシアンを多く含む</li>
                            <li class="slider_text">赤ぶどうに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li class="slider_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <h4 class="content_subtitle">良いブドウの選び方</h4>
                        <ul class="content_ul">
                            <li class="slider_text">軸がきれいな緑色をしている</li>
                            <li class="slider_text">皮にブルーム（白い粉）が付いている</li>
                            <li class="slider_text">ハリがある</li>
                        </ul>
                    </div>
                </div>
                <!-- イチゴ -->
                <div class="slider_div slider_div_hide">
                    <div class="photo_div">
                        <img class="photo" src="../img/strawberry.jpg" alt="いちごの写真">
                    </div>
                    <div class="slider_content slider_content_3">
                        <h3 class="content_title">イチゴ</h3>
                        <h4 class="content_subtitle">効能</h4>
                        <ul class="content_ul">
                            <li class="slider_text">豊富なビタミンCには美容効果がある</li>
                            <li class="slider_text">貧血予防になる葉酸を含む</li>
                            <li class="slider_text">血糖値の上昇やコレステロールの吸収を抑えるべくチンを含む</li>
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
            <!-- ギャラリーセレクト -->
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
        </section>
        <!--目次3.お問い合わせ内容-->
        <section class="bottom_main">
            <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
            <div class="inquiry">
                <form id="main_form" action="confirm.php" method="POST" novalidate>
                    <div class="form_contents">
                        <!-- お名前 -->
                        <div class="form_low">
                            <div class="form_item">
                                <strong class="form_item_text">お名前</strong>
                            </div>
                            <div class="form_content">
                                <input class="form_input" type="text" name="name" required maxlength="30">
                                <!-- 空の場合のバリデーション -->
                                <p class="error_msg"><?php echo $nameBlank; ?></p>
                                <!-- 文字数のバリデーション -->
                                <p class="error_msg"><?php echo $nameWord; ?></p>
                            </div>
                        </div>
                        <!-- ご年齢 -->
                        <div class="form_low">
                            <div class="form_item">
                                <strong class="form_item_text">ご年齢</strong>
                            </div>
                            <div class="form_content">
                                <select name="age" class="form_select" type="select" required>
                                    <!-- 連想配列と繰り返し構文を用いたオプションタグ -->
                                    <?php
                                    $ageSelect = [0 => "20歳未満", 1 => "20~29歳", 2 => "30~39歳", 3 => "40~49歳", 4 => "50~59歳", 5 => "60~69歳", 6 => "70歳以上"];
                                    foreach ($ageSelect as $key => $value) {
                                        $ageSelect = "<option value='" . $value . "'>" . $value . "</option>";
                                        echo $ageSelect;
                                    }
                                    ?>
                                </select>
                                <!-- 空の場合のバリデーション -->
                                <p class="error_msg"><?php echo $ageBlank; ?></p>
                                <!-- 不正な値のバリデーション -->
                                <p class="error_msg"><?php echo $iniquity; ?></p>
                            </div>
                        </div>
                        <!-- 性別 -->
                        <div class="form_low">
                            <div class="form_item">
                                <strong class="form_item_text">性別</strong>
                            </div>
                            <div class="form_content">
                                <div>
                                    <input type="radio" class="form_radio" id="radio1" name="gender" value="男性"
                                        required>
                                    <label for="radio1">男性</label>
                                </div>
                                <div>
                                    <input type="radio" class="form_radio" id="radio2" name="gender" value="女性">
                                    <label for="radio2">女性</label>
                                    <!-- 空のラジオボタン -->
                                    <input type="radio" id="radio3" name="gender" value="" checked="checked">
                                </div>
                                <!-- 空の場合のバリデーション -->
                                <p class="error_msg"><?php echo $genderBlank; ?></p>
                            </div>
                        </div>
                        <!-- お問い合わせ内容 -->
                        <div class="form_low">
                            <div class="form_item">
                                <strong class="form_item_text">お問い合わせ内容</strong>
                            </div>
                            <div class="form_content">
                                <textarea name="content" class="form_textarea" required maxlength="1000"></textarea>
                                <!-- 空の場合のバリデーション -->
                                <p class="error_msg"><?php echo $contentBlank; ?></p>
                                <!-- 文字数の制限を超えた場合のバリデーション -->
                                <p class="error_msg"><?php echo $contentWord; ?></p>
                            </div>
                        </div>
                        <!-- ご要望 -->
                        <div class="form_low" style="border-bottom:1px solid silver;">
                            <div class="form_item">
                                <strong class="form_item_text">ご要望</strong>
                            </div>
                            <div class="form_content">
                                <textarea name="request" class="form_textarea" required maxlength="1000"></textarea>
                                <!-- 文字数の制限を超えた場合のバリデーション -->
                                <p class="error_msg"><?php echo $requestWord; ?></p>
                            </div>
                        </div>

                        <!-- 問い合わせ公開 -->
                        <div class="public">
                            <input id='confirm' type="hidden" name="display_flag" value="0">
                            <div class="public_item">
                                <input id="check" class="public_request" type="checkbox" name="display_flag" value="1">
                                <p class="public_text">問い合わせ内容を公開する</p>
                            </div>
                        </div>
                    </div>
                    <!-- 送信ボタン -->
                    <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <div class="button_div">
                        <input type="submit" class="form_button" value="送信">
                    </div>
                </form>
            </div>
        </section>
    </main>
    <!-- コピーライト -->
    <footer>
        <p class="footer_text">2022 &copy;Carecon</p>
    </footer>
    <!-- JSスクリプト -->
    <script src="work.js"></script>
</body>

</html>
<!-- セッション関数の終了 -->
<?php
session_unset();
?>