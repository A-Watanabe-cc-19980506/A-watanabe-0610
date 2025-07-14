<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
}

unset($_SESSION['errors'], $_SESSION['old']);

$ages = [
    '1' => '20歳未満',
    '2' => '20~29歳',
    '3' => '30~39歳',
    '4' => '40~49歳',
    '5' => '50~59歳',
    '6' => '60~69歳',
    '7' => '70歳以上'
];

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <!-- ナビゲーション -->
    <nav id="global_nav">
        <div class="logo">
            <p class="logo_name">株式会社LWF</p>
        </div>
        <div class="inner_grobal_nav">
            <ul class="link_collection">
                <li class="nav_link"><a href="#lwf_link">果物のある生活</a></li>
                <li class="nav_link"><a href="#gallery_link">果物紹介</a></li>
                <li class="nav_link"><a href="#contact_link">お問い合わせ</a></li>
                <li class="nav_link"><a href="list.php">お問い合わせ一覧</a></li>
            </ul>
        </div>
    </nav>
    <!-- ハンバーガメニュー -->
    <div id="nav_drawer">
        <div id="hamburger">
            <span class="hamburger_span"></span>
            <span class="hamburger_span"></span>
            <span class="hamburger_span"></span>
        </div>
        <div id="nav_content">
            <ul class="link_collection">
                <li class="nav_link"><a href="#lwf_link">果物のある生活</a></li>
                <li class="nav_link"><a href="#gallery_link">果物紹介</a></li>
                <li class="nav_link"><a href="#contact_link">お問い合わせ</a></li>
            </ul>
        </div>
        <div id="black_bg"></div>
    </div>
    <main>
        <!-- トップ テキスト画像の内容 -->
        <div id="top_area">
            <div class="text_box">
                <p class="top_text">果物のある生活を</p>
            </div>
        </div>
        <!-- 健康・美容・贈品のセクション-->
        <section id="content">
            <h2 class="title" id="lwf_link">果物のある生活</h2>
            <div id="content_wrapper">
                <!-- 健康 -->
                <div class="content_child">
                    <div class="circle circle_color1">
                        <h2>健康</h2>
                    </div>
                    <h3>健康的な生活の助けに</h3>
                    <div class="content_text">
                        <p>いつの時代も、健康の悩みは尽きないものです。</p>
                        <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p>認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                        </p>
                    </div>
                </div>
                <!-- 美容 -->
                <div class="content_child">
                    <div class="circle circle_color2">
                        <h2>美容</h2>
                    </div>
                    <h3>内側からキレイに</h3>
                    <div class="content_text">
                        <p>果物には美容効果もあります。</p>
                        <p>酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p>ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p>知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                        <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <!-- 贈品 -->
                <div class="content_child">
                    <div class="circle circle_color3">
                        <h2>贈品</h2>
                    </div>
                    <h3>友達から大切な人まで</h3>
                    <div class="content_text">
                        <p>最近果物を食べましたか？</p>
                        <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p>そんな果物を。あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- 果物紹介ギャラリーのセクション-->
        <section id="gallery">
            <h2 class="title" id="gallery_link">果物紹介</h2>
            <div id="gallery_wrapper">
                <!-- オレンジ -->
                <div class="slide">
                    <div class="img_div">
                        <img src="img/orange.jpg" alt="オレンジの画像">
                    </div>
                    <div class="slide_contents gallery_color1">
                        <h3>オレンジ</h3>
                        <h4>効能</h4>
                        <ul class="slide_ul">
                            <li class="slide_text">豊富なビタミンCには美容効果がある</li>
                            <li class="slide_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                            <li class="slide_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                        </ul>
                        <h4>良いオレンジの選び方</h4>
                        <ul class="slide_ul">
                            <li class="slide_text">濃いオレンジ色でツヤがある</li>
                            <li class="slide_text">持つと重量感がある</li>
                            <li class="slide_text">皮が薄めでなめらか</li>
                        </ul>
                    </div>
                </div>
                <!-- ブドウ -->
                <div class="slide slide_hide">
                    <div class="img_div">
                        <img src="img/grape.jpg" alt="ブドウの画像">
                    </div>
                    <div class="slide_contents gallery_color2">
                        <h3>ブドウ</h3>
                        <h4>効能</h4>
                        <ul class="slide_ul">
                            <li class="slide_text">眼精疲労に効果があるアントシアンを多く含む</li>
                            <li class="slide_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li class="slide_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <h4>良いブドウの選び方</h4>
                        <ul class="slide_ul">
                            <li class="slide_text">軸がきれいな緑色をしている</li>
                            <li class="slide_text">皮にブルーム(白い粉)がついている</li>
                            <li class="slide_text">ハリがある</li>
                        </ul>
                    </div>
                </div>
                <!-- イチゴ -->
                <div class="slide slide_hide">
                    <div class="img_div">
                        <img src="img/strawberry.jpg" alt="イチゴの画像">
                    </div>
                    <div class="slide_contents gallery_color3">
                        <h3>イチゴ</h3>
                        <h4>効能</h4>
                        <ul class="slide_ul">
                            <li class="slide_text">豊富なビタミンCには美容効果がある</li>
                            <li class="slide_text">貧血予防になる葉酸を含む</li>
                            <li class="slide_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                        </ul>
                        <h4>良いイチゴの選び方</h4>
                        <ul class="slide_ul">
                            <li class="slide_text">ヘタがピンとしている</li>
                            <li class="slide_text">果実の先端まで赤い</li>
                            <li class="slide_text">甘い香りがする</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- セレクトボタン-->
            <div class="select_button">
                <div class="button_cover">
                    <div class="button button_color1"></div>
                </div>
                <div class="button_cover">
                    <div class="button button_color2"></div>
                </div>
                <div class="button_cover">
                    <div class="button button_color3"></div>
                </div>
            </div>
        </section>
        <!-- お問い合わせのセクション -->
        <section id="contact">
            <h2 class="title" id="contact_link">お問い合わせ</h2>
            <div id="contact_wrapper">
                <form id="main_form" action="confirm.php" method="post">
                    <div class="form_area">
                        <!-- 名前 -->
                        <div class="form_row">
                            <div class="form_item">
                                <span>お名前</span>
                            </div>
                            <div class="form_content">
                                <input id="name" class="form_input" type="text" name="name" maxlength="30" required value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES) ?>">
                                <?php if (!empty($errors['name'])): ?>
                                    <p class="error_text"><?= htmlspecialchars($errors['name'], ENT_QUOTES) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- 年齢 -->
                        <div class="form_row">
                            <div class="form_item">
                                <span>ご年齢</span>
                            </div>
                            <div class="form_content">
                                <select class="form_select" name="age" required>
                                    <?php foreach ($ages as $value => $label): ?>
                                        <option value="<?= htmlspecialchars($value, ENT_QUOTES) ?>" <?= ($old['age'] ?? '') === ($value) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($label, ENT_QUOTES) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (!empty($errors['age'])): ?>
                                    <p class="error_text"><?= htmlspecialchars($errors['age'], ENT_QUOTES) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- 性別 -->
                        <div class="form_row">
                            <div class="form_item">
                                <span>性別</span>
                            </div>
                            <div class="form_content">
                                <div class="form_radio">
                                    <input class="radio" id="man" type="radio" name="gender" required value="1" <?= ($old['gender'] ?? '') === '1' ? 'checked' : '' ?>>
                                    <label for="man">男性</label>
                                </div>
                                <div class="form_radio">
                                    <input class="radio" id="woman" type="radio" name="gender" value="2" <?= ($old['gender'] ?? '') === '2' ? 'checked' : '' ?>>
                                    <label for="woman">女性</label>
                                </div>
                                <?php if (!empty($errors['gender'])): ?>
                                    <p class="error_text"><?= htmlspecialchars($errors['gender'], ENT_QUOTES) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- お問い合わせ -->
                        <div class="form_row">
                            <div class="form_item">
                                <span>お問い合わせ内容</span>
                            </div>
                            <div class="form_content">
                                <textarea id="textarea" class="textarea" name="message" maxlength="1000" required><?= htmlspecialchars($old['message'] ?? '', ENT_QUOTES) ?></textarea>
                                <?php if (!empty($errors['message'])): ?>
                                    <p class="error_text"><?= htmlspecialchars($errors['message'], ENT_QUOTES) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- ご要望 -->
                        <div class="form_row">
                            <div class="form_item">
                                <span>ご要望</span>
                            </div>
                            <div class="form_content">
                                <textarea id="textarea" class="textarea" name="request" maxlength="1000"><?= htmlspecialchars($old['request'] ?? '', ENT_QUOTES) ?></textarea>
                                <?php if (!empty($errors['request'])): ?>
                                    <p class="error_text"><?= htmlspecialchars($errors['request'], ENT_QUOTES) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div id="public_check">
                        <input type="checkbox" name="display_flg" value="1" <?= ($old['display_flg'] ?? '') === '1' ? 'checked' : '' ?>>
                        <span>問い合わせ内容を公開する</span>
                    </div>
                    <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <div class="button_div">
                        <input class="form_button" type="submit" value="送信">
                    </div>
                </form>
            </div>
        </section>
    </main>
    <footer>
        <p class="footer_text">2022 &copy;Carecon</p>
    </footer>
    <script src="work.js"></script>
</body>

</html>