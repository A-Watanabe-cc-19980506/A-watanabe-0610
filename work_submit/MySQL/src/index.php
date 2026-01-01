<?php
// セッション開始
session_start();

// ワンタイムトークン生成
$toke_byte   = openssl_random_pseudo_bytes(16);
$csrf_token  = bin2hex($toke_byte);

// トークンをセッションに保存
$_SESSION['csrf_token'] = $csrf_token;

// flash（エラー文など）
$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);

// original（前回の入力値）
$original = $_SESSION['original'] ?? [];
unset($_SESSION['original']);
?>
<html>

<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <!-- グローバルナビ -->
    <nav id="global_nav">
        <div class="child-left">
            <p class="Bold">株式会社LWF</p>
        </div>
        <div class="child-right">
            <ul class="parent">
                <li><a class="select" href="#select_1">果物のある生活</a></li>
                <li><a class="select" href="#select_2">果物紹介</a></li>
                <li><a class="select" href="#select_3">お問い合わせ</a></li>
                <li><a class="select" href="inquiry_list.php">お問い合わせ一覧</a></li>
            </ul>
        </div>
    </nav>
    <!-- ハンバーガー -->
    <div id="nav-drawer">
        <input class="hamburger_hidden" id="nav-input" type="checkbox" />
        <label for="nav-input" id="nav-open"><span></span></label>
        <label class="hamburger_hidden" for="nav-input" id="nav-close"></label>
        <div id="nav-content">
            <ul class="parent">
                <li><a class="select" href="#select_1">果物のある生活</a></li>
                <li><a class="select" href="#select_2">果物紹介</a></li>
                <li><a class="select" href="#select_3">お問い合わせ</a></li>
                <li><a class="select" href="inquiry_list.php">お問い合わせ一覧</a></li>
            </ul>
        </div>
    </div>
    <!-- メインコンテンツ -->
    <div id="main">
        <!-- トップの画像とテキスト入るとこ -->
        <div class="title">
            <div class="title_status">
                <p class="title_text text_gradation_first">果物のある生活を</p>
            </div>
        </div>
    </div>
    <!-- 健康・美容・贈品のセクション -->
    <h2 id="select_1" class="heading">果物のある生活</h2>
    <div class="broad_outline">
        <!-- 健康 -->
        <div class="box">
            <div class="subheading">
                <h2 class="animation">健康</h2>
            </div>
            <div class="explain_area">
                <h3 class="section">健康的な生活の助けに</h3>
                <p class="main_text">いつの時代も、健康の悩みは尽きないものです。</p>
                <p class="main_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                <p class="main_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                <p class="main_text">
                    認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                </p>
            </div>
        </div>
        <!-- 美容 -->
        <div class="box box_center">
            <div class="subheading">
                <h2 class="animation">美容</h2>
            </div>
            <div class="explain_area">
                <h3 class="section">内側からキレイに</h3>
                <p class="main_text">果物には美容効果もあります。</p>
                <p class="main_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                <p class="main_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                <p class="main_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                <p class="main_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
            </div>
        </div>
        <!-- 贈品 -->
        <div class="box">
            <div class="subheading">
                <h2 class="animation">贈品</h2>
            </div>
            <div class="explain_area">
                <h3 class="section">友達から大切な人まで</h3>
                <p class="main_text">最近果物は食べましたか？</p>
                <p class="main_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                <p class="main_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                <p class="main_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                <p class="main_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
            </div>
        </div>
    </div>
    <!-- 果物紹介のセクション -->
    <h2 id="select_2" class="heading">果物紹介</h2>
    <div class="gallery_style">
        <!-- オレンジ -->
        <div class="fruit_slide">
            <div class="fruit_image_wrapper">
                <img class="fruit_image" src="img/orange.jpg" alt="sample" />
            </div>
            <div class="fruit_slide_content fruit_slide_color_1">
                <h3 class="fruit_name">オレンジ</h3>
                <h4 class="fruit_section">効能</h4>
                <ul class="fruit_point_list">
                    <li class="fruit_text">豊富なビタミンCには美容効果がある</li>
                    <li class="fruit_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                    <li class="fruit_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                </ul>
                <h4 class="fruit_section">良いオレンジの選び方</h4>
                <ul class="fruit_point_list">
                    <li class="fruit_text">濃いオレンジ色でツヤがある</li>
                    <li class="fruit_text">持つと重量感がある</li>
                    <li class="fruit_text">皮が薄めでなめらか</li>
                </ul>
            </div>
        </div>
        <!-- ブドウ -->
        <div class="fruit_slide fruit_slide_hidden">
            <div class="fruit_image_wrapper">
                <img class="fruit_image" src="img/grape.jpg" alt="sample" />
            </div>
            <div class="fruit_slide_content fruit_slide_color_2">
                <h3 class="fruit_name">ブドウ</h3>
                <h4 class="fruit_section">効能</h4>
                <ul class="fruit_point_list">
                    <li class="fruit_text">眼精疲労に効果があるアントシアンを多く含む</li>
                    <li class="fruit_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                    <li class="fruit_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                </ul>
                <h4 class="fruit_section">良いブドウの選び方</h4>
                <ul class="fruit_point_list">
                    <li class="fruit_text">軸がきれいな緑色をしている</li>
                    <li class="fruit_text">皮にブルーム(白い粉)がついている</li>
                    <li class="fruit_text">ハリがある</li>
                </ul>
            </div>
        </div>
        <!-- いちご -->
        <div class="fruit_slide fruit_slide_hidden">
            <div class="fruit_image_wrapper">
                <img class="fruit_image" src="img/strawberry.jpg" alt="sample" />
            </div>
            <div class="fruit_slide_content fruit_slide_color_3">
                <h3 class="fruit_name">イチゴ</h3>
                <h4 class="fruit_section">効能</h4>
                <ul class="fruit_point_list">
                    <li class="fruit_text">豊富なビタミンCには美容効果がある</li>
                    <li class="fruit_text">貧血予防になる葉酸を含む</li>
                    <li class="fruit_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                </ul>
                <h4 class="fruit_section">良いイチゴの選び方</h4>
                <ul class="fruit_point_list">
                    <li class="fruit_text">ヘタがピンとしている</li>
                    <li class="fruit_text">果実の先端まで赤い</li>
                    <li class="fruit_text">甘い香りがする</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="slide_control_area">
        <div class="slide_button_wrapper">
            <div class="slide_button slide_button_1"></div>
        </div>
        <div class="slide_button_wrapper">
            <div class="slide_button slide_button_2"></div>
        </div>
        <div class="slide_button_wrapper">
            <div class="slide_button slide_button_3"></div>
        </div>
    </div>
    <!-- お問い合わせフォーム -->
    <h2 id="select_3" class="heading">お問い合わせ</h2>
    <div class="inquiry_section">
        <form id="main_form" action="confirmation.php" method="POST">
            <div class="form_body">
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>お名前</strong>
                    </div>
                    <div class="form_input_area">
                        <input class="form_text_input" name="name" type="text" value="<?php echo isset($original['name']) ? htmlspecialchars($original['name'], ENT_QUOTES, 'UTF-8') : ''; ?>" />
                        <p class="error_name" style="min-height: 1.4em; margin-top: 4px; color: #d33;">
                            <?php
                            if (isset($flash['name'])) {
                                echo htmlspecialchars($flash['name'], ENT_QUOTES, 'UTF-8');
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>ご年齢</strong>
                    </div>
                    <div class="form_input_area">
                        <select class="form_dropdown" name="age">
                            <option value="">選択してください</option>
                            <?php
                            $age_list = [
                                1 => '20歳未満',
                                2 => '20~29歳',
                                3 => '30~39歳',
                                4 => '40~49歳',
                                5 => '50~59歳',
                                6 => '60~69歳',
                                7 => '70歳以上'
                            ];

                            foreach ($age_list as $key => $value) {
                                $selected = (isset($original['age']) && $original['age'] == $key) ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($key, ENT_QUOTES, "UTF-8") . '" ' . $selected . '>'
                                    . htmlspecialchars($value, ENT_QUOTES, "UTF-8") .
                                    '</option>';
                            }
                            ?>
                        </select>
                        <p class="error_age" style="min-height: 1.4em; margin-top: 4px; color: #d33;">
                            <?php
                            if (isset($flash['age'])) {
                                echo htmlspecialchars($flash['age'], ENT_QUOTES, 'UTF-8');
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>性別</strong>
                    </div>
                    <div class="form_input_area">
                        <div>
                            <input class="form_radio_input" id="radio1" name="gender" type="radio" value="1" <?php if (isset($original['gender']) && $original['gender'] == '1') echo 'checked'; ?> />
                            <label class="font" for="radio1">男性</label>
                        </div>
                        <div>
                            <input class="form_radio_input" id="radio2" name="gender" type="radio" value="2" <?php if (isset($original['gender']) && $original['gender'] == '2') echo 'checked'; ?> />
                            <label class="font" for="radio2">女性</label>
                        </div>
                        <p class="error_gender" style="min-height: 1.4em; margin-top: 4px; color: #d33;">
                            <?php
                            if (isset($flash['gender'])) {
                                echo htmlspecialchars($flash['gender'], ENT_QUOTES, 'UTF-8');
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>お問い合わせ内容</strong>
                    </div>
                    <div class="form_input_area">
                        <textarea class="form_message_input" name="contact"><?php echo isset($original['contact']) ? htmlspecialchars($original['contact'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                        <p class="error_contact" style="min-height: 1.4em; margin-top: 6px; color: #d33;">
                            <?php
                            if (isset($flash['contact'])) {
                                echo htmlspecialchars($flash['contact'], ENT_QUOTES, 'UTF-8');
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>ご要望（任意）</strong>
                    </div>
                    <div class="form_input_area">
                        <textarea
                            class="form_message_input"
                            name="request"
                            maxlength="1000"><?php echo isset($original['request'])
                                                    ? htmlspecialchars($original['request'], ENT_QUOTES, 'UTF-8')
                                                    : ''; ?></textarea>
                        <p class="error_request" style="min-height: 1.4em; margin-top: 6px; color: #d33;">
                            <?php
                            if (isset($flash['request'])) {
                                echo htmlspecialchars($flash['request'], ENT_QUOTES, 'UTF-8');
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="display_outside">
                <!-- チェックなしのとき用 -->
                <input type="hidden" name="display_flg" value="0">
                <label class="display_outside_label">
                    <input
                        type="checkbox"
                        name="display_flg"
                        value="1"
                        <?php if (!empty($original['display_flg'])) echo 'checked'; ?>>
                    問い合わせ内容を公開する
                </label>
                <p class="error_display_flg" style="min-height: 1.4em; margin-top: 6px; color: #d33;">
                    <?php
                    if (isset($flash['display_flg'])) {
                        echo htmlspecialchars($flash['display_flg'], ENT_QUOTES, 'UTF-8');
                    }
                    ?>
                </p>
            </div>
            <p class="form_confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="form_submit_area">
                <!-- CSRFトークン -->
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <input class="form_submit_button" type="submit" value="送信" />
            </div>
        </form>
    </div>
    <footer>
        <p class="footer_copy">2022 ©Carecon</p>
    </footer>
    <script src="work.js"></script>
</body>

</html>