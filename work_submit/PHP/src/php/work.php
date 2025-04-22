<?php
session_start();
$errors = isset($_SESSION["errors"]) ? $_SESSION["errors"] : [];
$old = isset($_SESSION["old"]) ? $_SESSION["old"] : [];

unset($_SESSION["errors"],$_SESSION["old"]);
?>
<html>

<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <!--ビューポート-->
    <link rel="viewport" content="width=device-width,initial-scale=1.0">
</head>

<body>
    <!--グローバルナビ-->
    <nav id="global_nav">
        <div class="logo_div">
            <p class="cp_name">株式会社LWF</p>
        </div>
        <div class="inner_global_nav">
            <ul class="link_ul">
                <li class="global_link"><a href="#lwf_link" class="global_anchor">果物のある生活</a></li>
                <li class="global_link"><a href="#introduction_link" class="global_anchor">果物紹介</a></li>
                <li class="global_link"><a href="#inquiry_link" class="global_anchor">お問い合わせ</a></li>
            </ul>
        </div>
    </nav>
    <div id="overlay"></div>
    <!--ハンバーガーメニュー-->
    <div id="global_hamburger">
        <input type="checkbox" id="ham_input" class="ham_check_hidden">
        <label for="ham_input" id="ham_open"><span></span></label>
        <div id="ham_content">
            <ul class="link_ul">
                <li class="global_link"><a href="#lwf_link" class="global_anchor">果物のある生活</a></li>
                <li class="global_link"><a href="#introduction_link" class="global_anchor">果物紹介</a></li>
                <li class="global_link"><a href="#inquiry_link" class="global_anchor">お問い合わせ</a></li>
            </ul>
        </div>
    </div>
    <!--メイン-->
    <div id="main">
        <!--タイトルと画像-->
        <div class="top_image">
            <div class="title_box">
                <p class="top_title title_animetion">果物のある生活を</p>
            </div>
        </div>

        <!--果物のある生活-->
        <h2 id="lwf_link" class="sub_title">果物のある生活</h2>
        <div class="content_1">
            <!--健康-->
            <div class="content_child">
                <div class="title_bg" id="titleBg1">
                    <h2 class="circle_title" id="circleTitle1">健康</h2>
                </div>
                <div class="explain_area">
                    <h3 class="content_h3">健康的な生活の助けに</h3>
                    <div class="content_scroll">
                        <p class="content_text">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="content_text">食事、運動、睡眠などにも気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いではないでしょうか。</p>
                        <p class="content_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="content_text">
                            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>などあげればきりがないほどです。
                        </p>
                    </div>
                </div>
            </div>
            <!--美容-->
            <div class="content_child">
                <div class="title_bg" id="titleBg2">
                    <h2 class="circle_title" id="circleTitle2">美容</h2>
                </div>
                <div class="explain_area">
                    <h3 class="content_h3">内側からキレイに</h3>
                    <div class="content_scroll">
                        <p class="content_text">果物には美容効果もあります。</p>
                        <p class="content_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="content_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p class="content_text">知る人ぞしる<strong>カムカム</strong>には、美容効果があるエラグ酸が含まれています。</p>
                        <p class="content_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
            </div>
            <!--贈品-->
            <div class="content_child">
                <div class="title_bg" id="titleBg3">
                    <h2 class="circle_title" id="circleTitle3">贈品</h2>
                </div>
                <div class="explain_area">
                    <h3 class="content_h3">友達から大切な人まで</h3>
                    <div class="content_scroll">
                        <p class="content_text">最近果物を食べましたか？</p>
                        <p class="content_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="content_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="content_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="content_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>

        <!--果物紹介-->
        <h2 id="introduction_link" class="sub_title">果物紹介</h2>
        <div class="content_2">
            <!--オレンジ-->
            <div class="slide_div">
                <div class="image_div">
                    <div class="image_div1 image"></div>
                </div>
                <div class="slide_content slide_content1">
                    <h3 class="slide_title">オレンジ</h3>
                    <h4 class="slide_subtitle">効能</h4>
                    <ul class="slide_ul">
                        <li class="slide_text">豊富なビタミンCには美容効果がある</li>
                        <li class="slide_text">ビタミンの１種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝をよくする</li>
                        <li class="slide_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                    </ul>
                    <h4 class="slide_subtitle">良いオレンジの遊び方</h4>
                    <ul class="slide_ul">
                        <li class="slide_text">濃いオレンジ色でツヤがある</li>
                        <li class="slide_text">持つと重量感がある</li>
                        <li class="slide_text">皮が薄めでなめらか</li>
                    </ul>
                </div>
            </div>
            <!--ブドウ-->
            <div class="slide_div slide_div_hide">
                <div class="image_div">
                    <div class="image_div2 image"></div>
                </div>
                <div class="slide_content slide_content2">
                    <h3 class="slide_title">ブドウ</h3>
                    <h4 class="slide_subtitle">効能</h4>
                    <ul class="slide_ul">
                        <li class="slide_text">眼精疲労に効果があるアントシアンを多く含む</li>
                        <li class="slide_text">赤ブドウに含まれるレスベラトロールは発がん抑制効果があるとされる</li>
                        <li class="slide_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                    </ul>
                    <h4 class="slide_subtitle">良いブドウの遊び方</h4>
                    <ul class="slide_ul">
                        <li class="slide_text">軸がきれいな緑色をしている</li>
                        <li class="slide_text">皮にブルーム(白い粉)がついている</li>
                        <li class="slide_text">ハリがある</li>
                    </ul>
                </div>
            </div>
            <!--イチゴ-->
            <div class="slide_div slide_div_hide">
                <div class="image_div">
                    <div class="image_div3 image"></div>
                </div>
                <div class="slide_content slide_content3">
                    <h3 class="slide_title">イチゴ</h3>
                    <h4 class="slide_subtitle">効能</h4>
                    <ul class="slide_ul">
                        <li class="slide_text">豊富なビタミンCには美容効果がある</li>
                        <li class="slide_text">貧血予防になる葉酸を含む</li>
                        <li class="slide_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                    </ul>
                    <h4 class="slide_subtitle">良いイチゴの遊び方</h4>
                    <ul class="slide_ul">
                        <li class="slide_text">ヘタがピンとしている</li>
                        <li class="slide_text">果実の先端まで赤い</li>
                        <li class="slide_text">甘い香りがする</li>
                    </ul>
                </div>
            </div>
        </div>

        <!--スライド選択エリア-->
        <div class="select_area">
            <div class="button">
                <div class="select_button select_1"></div>
            </div>
            <div class="button">
                <div class="select_button select_2"></div>
            </div>
            <div class="button">
                <div class="select_button select_3"></div>
            </div>
        </div>

        <!--お問い合わせ-->
        <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
        <div class="inquiry">
            <form action="confirm.php" method="post" id="main_inquiry">

                    <!--名前-->
                    <div class="inquiry_row" id="error_return">
                        <div class="inquiry_item">
                            <strong class="inquiry_item_text">お名前</strong>
                        </div>
                        <div class="inquiry_content">
                            <input class="inquiry_input" type="text" name="name" required maxlength="30">
                            <?php if(!empty($errors['name'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
                                <?php endif; ?>
                        </div>
                    </div>

                    <!--年齢-->
                    <?php
                    //年齢の選択肢を配列で定義
                    $ages = [
                        "20歳未満",
                        "20～29歳",
                        "30～39歳",
                        "40～49歳",
                        "50～59歳",
                        "60～69歳",
                        "70歳以上",
                    ];
                    ?>
                    <div class="inquiry_row">
                        <div class="inquiry_item">
                            <strong class="inquiry_item_text">ご年齢</strong>
                        </div>
                        <div class="inquiry_content">
                            <select class="inquiry_select" name="age" id="age" required>
                                <?php foreach ($ages as $age):?>
                                    <option value="<?php echo $age; ?>">
                                        <?php echo $age; ?>
                                    </option>
                                    <?php endforeach; ?>
                            </select>
                            <?php if(!empty($errors['age'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['age']) ?></p>
                                <?php endif; ?>
                        </div>
                    </div>

                    <!--性別-->
                    <div class="inquiry_row">
                        <div class="inquiry_item">
                            <strong class="inquiry_item_text">性別</strong>
                        </div>
                        <div class="inquiry_content">
                            <div>
                                <input class="inquiry_radio" type="radio" name="gender" id="radio1" value="男性" required>
                                <label for="radio1">男性</label>
                            </div>
                            <div>
                                <input type="radio" name="gender" id="radio2" value="女性">
                                <label for="radio2">女性</label>
                            </div>
                            <?php if(!empty($errors['gender'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['gender']) ?></p>
                                <?php endif; ?>
                        </div>
                    </div>
                    <!--お問い合わせ内容-->
                    <div class="inquiry_row">
                        <div class="inquiry_item">
                            <strong class="inquiry_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="inquiry_content">
                            <textarea class="inquiry_textarea" name="content" required maxlength="1000"></textarea>
                            <?php if(!empty($errors['content'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['content']) ?></p>
                                <?php endif; ?>
                        </div>
                    </div>
                </div>

                <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

                <div class="send_button">
                    <input class="inquiry_button" type="submit" value="送信">
                </div>
            </form>
        </div>
    </div>
    <!--フッター-->
    <footer>
        <p class="footer_text">2022 @Carecon</p>
    </footer>
    <script src="work.js"></script>
</body>

</html>