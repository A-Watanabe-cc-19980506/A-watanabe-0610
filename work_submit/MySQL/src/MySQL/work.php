<?php
session_start();
$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];
unset($_SESSION["errors"]);
unset($_SESSION["old"]);

$_SESSION['form_data'] = [
    'name' => $_POST['name'],
    'age' => $_POST['age'],
    'gender' => $_POST['gender'],
    'content' => $_POST['content'],
    'request' => $_POST['request'],
    'display_flg' => 1
];
?>


<html>

<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">

</head>

<body>

    <nav id="global_nav">
        <div class="logo">
            <p class="cname">株式会社LWF</p>
        </div>
        <div class="grobalnav">
            <ul class="link">
                <li class="groballink"><a href="#kazitsu" class="grobalanchor">果物のある生活</a></li>
                <li class="groballink"><a href="#shoukai" class="grobalanchor">果物紹介</a></li>
                <li class="groballink"><a href="#link" class="grobalanchor">お問い合わせ</a></li>
                <li class="groballink"><a href='http://localhost:8080/MySQL/inquiryList.php'
                        class="grobalanchor">お問合せ一覧</a></li>
            </ul>
        </div>
    </nav>
    <div id="nav">
        <input id="nav-input" type="checkbox" class="nainai">
        <label id="nav-open" for="nav-input"><span></span></label>
        <label class="nainai" id="nav-close" for="nav-input"></label>
        <div id="nav-content">
            <ul class="link">
                <li class="groballink"><a href="#kazitsu" class="grobalanchor">果物のある生活</a></li>
                <li class="groballink"><a href="#shoukai" class="grobalanchor">果物紹介</a></li>
                <li class="groballink"><a href="#link" class="grobalanchor">お問い合わせ</a></li>
            </ul>
        </div>
    </div>
    <div id="main">
        <div class="top_area">
            <div class="text_box">
                <p class="top_text top_text1 top_text_before">果物のある生活を</p>
            </div>
        </div>
        <h2 id="kazitsu" class="subt">果物のある生活</h2>
        <div class="content_1 content_h1">
            <div class="content_child">
                <div class="title_bg">
                    <h2 class="circletitle1">健康</h2>
                </div>
                <div>
                    <div class="explain_area">
                        <h3 class="content_h3">健康的な生活の助けに</h3>
                        <p class="cirtext">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="cirtext">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p class="cirtext">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="cirtext">
                            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                        </p>
                    </div>
                </div>
            </div>
            <div class="content_child">
                <div class="title_bg">
                    <h2 class="circletitle2">美容</h2>
                </div>
                <div>
                    <h3 class="content_h3">内側からキレイに</h3>
                    <div class="explain_area">
                        <p class="cirtext">果物には美容効果もあります。</p>
                        <p class="cirtext">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="cirtext">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p class="cirtext">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                        <p class="cirtext">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
            </div>
            <div class="content_child">
                <div class="title_bg">
                    <h2 class="circletitle3">贈品</h2>
                </div>
                <div>
                    <div class="explain_area">
                        <h3 class="content_h3">友達から大切な人まで</h3>
                        <p class="cirtext">最近果物を食べましたか？</p>
                        <p class="cirtext">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="cirtext">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="cirtext">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="cirtext">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>
        <h2 id="shoukai" class="subt">果物紹介</h3>

            <div class="gallery">
                <div class="slidediv">
                    <div class="photo_div">
                        <img class="photo" src="img\orange.jpg">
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
                <div class="slidediv slider_div_hide">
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
                <div class="slidediv slider_div_hide">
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
            <div class="select_area">
                <div class="button_cover">
                    <div class="cbutton buttun_1"></div>
                </div>
                <div class="button_cover">
                    <div class="cbutton buttun_2"></div>
                </div>
                <div class="button_cover">
                    <div class="cbutton buttun_3"></div>
                </div>
            </div>
            <h2 id="link" class="subt">お問い合わせ</h2>
            <div class="inquiry">
                <form id="main_form" action="send.php" method="post">
                    <input type="hidden" name="inquiry" value="お問合せ内容">
                    <div class="row">
                        <div class="form_item">
                            <strong class="form_item_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <input class="form_input" type="text" name="name" required maxlength="30">
                            <?php if (!empty($errors['name'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                    $age_labels = [
                        '1' => "20歳未満",
                        '2' => "20～29歳",
                        '3' => "30～39歳",
                        '4' => "40～49歳",
                        '5' => "50～59歳",
                        '6' => "60～69歳",
                        '7' => "70歳以上"
                    ];
                    ?>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">ご年齢</strong>
                        </div>
                        <div class="form_content">
                            <select class="form_select" name="age">
                                <?php foreach ($age_labels as $key => $label): ?>
                                   <option value="<?= htmlspecialchars($key) ?>" <?= isset($_POST['age']) && (string)$_POST['age'] === (string)$key ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($errors['age'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['age']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content">
                            <div>
                                <input class="form_radio" id="radio1" type="radio" name="gender" value='1'
                                    required><label for="radio1">男性</label>
                            </div>
                            <div>
                                <input class="form_radio" id="radio2" type="radio" name="gender" value='2'
                                    required><label for="radio2">女性</label>
                            </div>
                            <?php if (!empty($errors['gender'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['gender']) ?></p>

                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content">
                            <textarea class="form_textarea" name="content" required maxlength="1000"></textarea>
                            <?php if (!empty($errors['content'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['content']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">ご要望</strong>
                        </div>
                        <div class="form_content">
                            <textarea class="form_textarea" name="request" maxlength="1000"></textarea>
                            <?php if (!empty($errors['request'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['request']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
            </div>
            <div class="publicInquiry">
                <input type="hidden" name="display_flg" value="0">
                <div class="publicInquiry2">
                    <input style="transform:scale(1);" type="checkbox" name="display_flg" value="1">
                    <p class="publicInquiry_text">問い合わせ内容を公開する</p>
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