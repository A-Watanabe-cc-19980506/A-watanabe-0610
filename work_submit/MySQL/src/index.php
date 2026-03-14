<?php
session_start();
///別のファイルでのエラーメッセージを取得
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : []; //errorsに格納
$old_input = isset($_SESSION['old_input']) ? $_SESSION['old_input'] : []; //old_inputに格納
///セッションクリア
unset($_SESSION['errors']);
unset($_SESSION['old_input']);  

require_once 'db_connect.php';

?>

<html>

<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </meta>
</head>

<body>
    <nav id="global_nav">
        <div class="logo_div">
            <p class="company_name">株式会社LWF</p>
        </div>
        <div class="inner_global_nav">
            <ul class="link_collection">
                <li class="global_link">
                    <a href="#lwf_link" class="global_anchor">果物のある生活</a>
                </li>
                <li class="global_link">
                    <a href="#introduction_link" class="global_anchor">果物紹介</a>
                </li>
                <li class="global_link">
                    <a href="#inquiry_link" class="global_anchor">お問い合わせ</a>
                </li>
                <li class="global_link">
                    <a href="request.php" class="global_anchor">お問い合わせ一覧</a>
            </ul>
        </div>
    </nav>
    <div id="nav-drawer">
        <input id="nav-input" type="checkbox" class="nav-unshown">
        <label id="nav-open" for="nav-input">
            <span></span>
        </label>
        <label class="nav-unshown" id="nav-close" for="nav-input"></label>
        <div id="nav-content">
            <ul class="link_collection">
                <li class="global_link"><a href="#lwf_link" class="global_anchor">果物のある生活</a></li>
                <li class="global_link"><a href="#introduction_link" class="global_anchor">果物紹介</a></li>
                <li class="global_link"><a href="#inquiry_link" class="global_anchor">お問い合わせ</a></li>
            </ul>
        </div>
    </div>
    <div id="main">
        <div class="top_area">
            <div class="text_box">
                <p class="top_text top_text_after">果物のある生活を</p>
            </div>
        </div>
        <h2 id="lwf_link" class="sub_title">果物のある生活</h2>
        <div class="content_1">
            <div class="content_child">
                <div class="title_bg bg_color_1">
                    <h2 class="circle_title circle_title_after1">健康</h2>
                </div>
                <div>
                    <div class="explain_area">
                        <h3 class="content_h3">健康的な生活の助けに</h3>
                        <p class="content_text">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="content_text">
                            食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。
                        </p>
                        <p class="content_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="content_text">
                            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                        </p>
                    </div>
                </div>
            </div>
            <div class="content_child">
                <div class="title_bg bg_color_2">
                    <h2 class="circle_title circle_title_after2">美容</h2>
                </div>
                <div>
                    <h3 class="content_h3">内側からキレイに</h3>
                    <div class="explain_area">
                        <p class="content_text">果物には美容効果もあります。</p>
                        <p class="content_text">
                            酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="content_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。
                        </p>
                        <p class="content_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。
                        </p>
                        <p class="content_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
            </div>
            <div class="content_child">
                <div class="title_bg bg_color_3">
                    <h2 class="circle_title circle_title_after3">贈品</h2>
                </div>
                <div>
                    <div class="explain_area">
                        <h3 class="content_h3">友達から大切な人まで</h3>
                        <p class="content_text">最近果物を食べましたか？</p>
                        <p class="content_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="content_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="content_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="content_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <h2 id="introduction_link" class="sub_title">果物紹介</h2>
    <div class="gallery">
        <div class="slider_div">
            <div class="photo_div">
                <img class="photo" alt="オレンジ" src="img/orange.jpg">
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
                <img class="photo" alt="ブドウ" src="img/grape.jpg">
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
                <img class="photo" alt="イチゴ" src="img/strawberry.jpg">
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
    <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
    <div class="inquiry">
        <form action="confirm.php" method="post">
            <form id="main_form">
                <div class="form_contents">
                    <!-- 名前 -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <input class="form_input" type="text" name="name" required
                                value="<?php echo htmlspecialchars($old_input['name'] ?? ''); ?>">
                            <!-- エラーメッセージが格納されている場合表示 -->
                            <?php if (!empty($errors)): ?>
                                <!-- お名前のエラーメッセージを表示 -->
                                <div class="error"><?= $errors['name'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- 年齢 -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">ご年齢</strong>
                        </div>
                        <div class="form_content">
                            <select class="form_select" type="select" name="age" required>
                                <option value="1" <?php ($old_input['age'] ?? '') === "1" ? 'selected' : '' ?>>20歳未満
                                </option>
                                <option value="2" <?php ($old_input['age'] ?? '') === "2" ? 'selected' : '' ?>>20~29歳
                                </option>
                                <option value="3" <?php ($old_input['age'] ?? '') === "3" ? 'selected' : '' ?>>30~39歳
                                </option>
                                <option value="4" <?php ($old_input['age'] ?? '') === "4" ? 'selected' : '' ?>>40~49歳
                                </option>
                                <option value="5" <?php ($old_input['age'] ?? '') === "5" ? 'selected' : '' ?>>50~59歳
                                </option>
                                <option value="6" <?php ($old_input['age'] ?? '') === "6" ? 'selected' : '' ?>>60~69歳
                                </option>
                                <option value="7" <?php ($old_input['age'] ?? '') === "7" ? 'selected' : '' ?>>70歳以上
                                </option>
                            </select>
                            <?php if (!empty($errors['age'])): ?>
                                <div class="error"><?= $errors['age'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- 性別 -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content">
                            <div>
                                <input class="form_radio" id="radio1" type="radio" name="gender" value="1" required
                                    <?php if (!empty($old_input['gender']) && $old_input['gender'] === '1') { echo 'checked'; } ?>>
                                <label for="radio1">男性</label>
                            </div>
                            <div>
                                <input class="form_radio" id="radio2" type="radio" name="gender" value="2"
                                    <?php if (!empty($old_input['gender']) && $old_input['gender'] === '2') { echo 'checked'; } ?>>
                                <label for="radio2">女性</label>
                            </div>
                            <?php if (!empty($errors)): ?>
                                <div class="error"><?= $errors['gender'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- 問い合わせ -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content">
                            <textarea class="form_textarea" name="content" required
                                value="<?php echo htmlspecialchars($old_input['content'] ?? ''); ?>"></textarea>
                            <?php if (!empty($errors)): ?>
                                <div class="error"><?= $errors['content'] ?></div>
                            <?php endif; ?>
                        </div>
                        </div>
                            <!--ご要望-->  
                        <div class="form_row" style="border-bottom: 1px solid silver;">
                        <div class="form_item">
                <strong class="form_item_text">ご要望</strong>
            </div>
            <div class="form_content">
                <textarea class="form_textarea" name="request" required
                value="<?php echo htmlspecialchars($old_input['request'] ?? ''); ?>"></textarea>
                <?php if (!empty($errors)): ?>
                    <div class="error"><?= $errors['request'] ?></div>
                            <?php endif; ?>
            </div>
            </div>
            <div style="width: 100%;height: 50px;text-align: center;">
            <input type="hidden" name="display_flg" value="0">
            <div style="width: 500px; margin: 20px auto;">
                <input style="transform:scale(1);" type="checkbox" name="display_flg" value="1">     
                <p style="font-family: Serif; display:inline;">問い合わせ内容を公開する</p>
            </div> 
            </div>
            </div>
                <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                </div>
            </form>
    </div>
    <footer>
        <p class="footer_text">2022 ©Carecon</p>
    </footer>
    </div>
    <script src="work.js"></script>
</body>

</html>