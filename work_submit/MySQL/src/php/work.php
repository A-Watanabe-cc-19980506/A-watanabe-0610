<?php
session_start();
// トークンの設定
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];
// セッションから入力値とエラーの取得
$input = $_SESSION['input'] ?? [];
$errors = $_SESSION['errors'] ?? [];
$_SESSION['input'] = $_POST;
// 年齢リスト
$ages = [
    0 => "選択してください",
    1 => "20歳未満",
    2 => "20～29歳",
    3 => "30～39歳",
    4 => "40～49歳",
    5 => "50～59歳",
    6 => "60～69歳",
    7 => "70歳以上",
];
// セッションから削除
unset($_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <!--グローバルナビ-->
    <nav id="global_nav">
        <div class="logo_div">
            <p class="company_name">株式会社LWF</p>
        </div>
        <div class="inner_global_nav">
            <ul class="link_collection">
                <li class="global_link">
                    <a href="#1_link" class="global_anchor">果物のある生活</a>
                </li>
                <li class="global_link">
                    <a href="#2_link" class="global_anchor">果物紹介</a>
                </li>
                <li class="global_link">
                    <a href="#3_link" class="global_anchor">お問い合わせ</a>
                </li>
                <li class="global_link">
                    <a href="" class="global_anchor">お問い合わせ一覧</a>
                </li>
            </ul>
        </div>
    </nav>
    <!-- ハンバーガー -->
    <div id="nav-drawer">
        <!-- 表示・非表示のチェックボックス -->
        <input id="nav-input" type="checkbox" class="nav-unshown">
        <!-- ハンバーガーアイコン部分 -->
        <label id="nav-open" for="nav-input"><span></span></label>
        <!-- 開いた時の -->
        <label class="nav-unshown" id="nav-close" for="nav-input"></label>
        <!-- 中のメニュー -->
        <div class="nav-content">
            <ul class="link_collection">
                <li class="global_link">
                    <a href="#1_link" class="global_anchor">果物のある生活</a>
                </li>
                <li class="global_link">
                    <a href="#2_link" class="global_anchor">果物紹介</a>
                </li>
                <li class="global_link">
                    <a href="#3_link" class="global_anchor">お問い合わせ</a>
                </li>
            </ul>
        </div>
    </div>
    <!-- メインコンテンツ -->
    <!-- 果物写真 -->
    <div id="main">
        <div class="top_area">
            <!-- 写真の上の文字 -->
            <div class="text_box top_text_animation">
                <p class="top_text">果物のある生活を</p>
            </div>
        </div>
        <!-- 健康・美容・贈品のセクション -->
        <h2 id="1_link" class="sub_title">果物のある生活</h2>
        <div class="content_1">
            <!-- 健康 -->
            <div class="content_child">
                <div class="title_bg bg_color_1 circle_title_after_1">
                    <h2>健康</h2>
                </div>
                <div>
                    <h3 class="content_h3">健康的な生活の助けに</h3>
                    <div class="explain_area">
                        <p class="content_text">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="content_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p class="content_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="content_text">
                            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                        </p>
                    </div>
                </div>
            </div>
            <!-- 美容 -->
            <div class="content_child">
                <div class="title_bg bg_color_2 circle_title_after_2">
                    <h2>美容</h2>
                </div>
                <div>
                    <h3 class="content_h3">内側からキレイに</h3>
                    <div class="explain_area">
                        <p>果物には美容効果もあります。</p>
                        <p>酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p>ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p>知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                        <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
            </div>
            <!-- 贈品 -->
            <div class="content_child">
                <div class="title_bg bg_color_3 circle_title_after_3">
                    <h2>贈品</h2>
                </div>
                <h3 class="content_h3">友達から大切な人まで</h3>
                <div class="explain_area">
                    <p>最近果物を食べましたか？</p>
                    <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                    <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                    <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                    <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                </div>
            </div>
        </div>
    </div>
    <!-- 果物紹介 -->
    <h2 id="2_link" class="sub_title">果物紹介</h2>
    <!-- ギャラリー -->
    <div class="gallery">
        <!-- オレンジ -->
        <div class="slider_div">
            <div class="photo_div">
                <img class="photo" src="img/orange.jpg">
            </div>
            <div class="slider_content slider_content_1">
                <h3 class="content_title">オレンジ</h3>
                <h4 class="content_subtitle">効能</h4>
                <ul class="content_ul">
                    <li class="slider_text">豊富なビタミンCには美容効果がある</li>
                    <li class="slider_text">ビタミンの1種であるへスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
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
        <!-- ぶどう -->
        <div class="slider_div slider_div_hide">
            <div class="photo_div">
                <img class="photo" src="img/grape.jpg">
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
        <!-- いちご -->
        <div class="slider_div slider_div_hide">
            <div class="photo_div">
                <img class="photo" src="img/strawberry.jpg">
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
    <!-- ギャラリー -->
    <!-- ギャラリー選択 -->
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
    <!-- お問い合わせフォーム -->
    <h2 id="3_link" class="sub_title">お問い合わせ</h2>
    <div class="inquiry">
        <form class="main_form" action="confirm.php" method="POST">
            <div>
                <!-- 名前 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>お名前</strong>
                    </div>
                    <div class="form_content">
                        <input class="form_input" type="text" name="name" value="<?= htmlspecialchars($input['name'] ?? '') ?>" maxlength="30" required><br>
                        <?php if (!empty($errors['name'])): ?>
                            <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <select class="form_select" name="age" required>
                            <?php
                            foreach ($ages as $key => $value) {
                                if($key == ($input['age'] ?? '')) {
                                    echo "<option value='" . $key . "' selected>" . htmlspecialchars($value) . "</option>";
                                }else{
                                    echo "<option value='" . $key . "'>" . htmlspecialchars($value) . "</option>";
                                }
                            }
                            ?>
                        </select>
                        <?php
                        if (!empty($errors['age'])): ?>
                            <p class="error"><?= htmlspecialchars($errors['age']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>性別</strong>
                    </div>
                    <div class="form_content">
                        <div>
                            <input class="form_radio" id="radio1" type="radio" name="gender" value="0"
                            <?= ($input['gender'] ?? '') === '0' ? 'checked' : '' ?> required>
                            <label for="radio1">男性</label>
                        </div>
                        <div>
                            <input class="form_radio" id="radio2" type="radio" name="gender" value="1"
                            <?= ($input['gender'] ?? '') === '1' ? 'checked' : '' ?> required>
                            <label for="radio2">女性</label>
                            <?php if (isset($errors['gender'])): ?>
                            <p class="error"><?= htmlspecialchars($errors['gender']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <textarea class="form_textarea" name="content" maxlength="1000" required><?= htmlspecialchars($input['content'] ?? '') ?></textarea>
                        <?php if (isset($errors['content'])): ?>
                            <p class="error"><?= htmlspecialchars($errors['content']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- ご要望 -->
                <div class="form_row" style="border-bottom: 1px solid silver;">
                    <div class="form_item">
                        <strong>ご要望</strong>
                    </div>
                    <div class="form_content">
                        <textarea class="form_textarea" name="request" maxlength="1000" required><?= htmlspecialchars($input['request'] ?? '') ?></textarea>
                        <?php if (isset($errors['request'])): ?>
                            <p class="error"><?= htmlspecialchars($errors['request']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="public_area">
                    <input type="hidden" name="display_flg" value="0">
                    <div class="public_div">
                        <input class="request_checkbox" type="checkbox" name="display_flg" value="1"
                        <?= ($input['display_flg'] ?? '') === '1' ? 'checked' : '' ?>>
                        <p class="public_text">問い合わせ内容を公開する</p>
                    </div>
                </div>
            </div>
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" name="confirm" type="submit" value="送信">
            </div>
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        </form>
    </div>
    <footer>
        <p class="footer_text">2022 ©Carecon</p>
    </footer>
    <script src="work.js"></script>
</body>

</html>