<?php
session_start();
?>
<html lang="jp">

<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="./work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <?php
    function del()
    {
        unset($_SESSION["value"]["name"]);
        unset($_SESSION["value"]["age"]);
        unset($_SESSION["value"]["gender"]);
        unset($_SESSION["value"]["content"]);
        unset($_SESSION["value"]["request"]);
        unset($_SESSION["error"]["name"]);
        unset($_SESSION["error"]["age"]);
        unset($_SESSION["error"]["gender"]);
        unset($_SESSION["error"]["content"]);
        unset($_SESSION["error"]["request"]);
    }
    ?>
    <!--グローバルナビ-->
    <nav id="nav_background">
        <div class="logo">
            <p class="logotext">株式会社LWF</p>
        </div>
        <div class="tab_inner">
            <ul class="tab">
                <li class="tab_link"><a class="tab_t" href="#fruit">果物のある生活</a></li>
                <li class="tab_link"><a class="tab_t" href="#introduction">果物紹介</a></li>
                <li class="tab_link"><a class="tab_t" href="#inquiry_link">お問い合わせ</a></li>
                <li class="tab_link"><a class="tab_t" href="question_list.php">お問い合わせ一覧</a></li>
            </ul>
        </div>
    </nav>
    <!--ハンバーガー-->
    <div id="nav_drawer">
        <input id="nav_input" type="checkbox" class="nav_unshown">
        <label id="nav_open" for="nav_input">
            <span></span>
        </label>
        <label class="nav_unshown" id="nav_close" for="nav_input"></label>
        <div id="nav_content">
            <ul class="tab">
                <li class="tab_link"><a class="tab_t" href="#fruit">果物のある生活</a></li>
                <li class="tab_link"><a class="tab_t" href="#introduction">果物紹介</a></li>
                <li class="tab_link"><a class="tab_t" href="#inquiry_link">お問い合わせ</a></li>
                <li class="tab_link"><a class="tab_t" href="question_list.php">お問い合わせ一覧</a></li>
            </ul>
        </div>
    </div>
    <!--メインコンテンツ-->
    <div>
        <!--トップ画像-->
        <div class="img_background">
            <div class="text_center">
                <p id="fadeIn_text">果物のある生活を</p>
            </div>
        </div>
        <!--健康・美容・贈品のセクション-->
        <h2 id="fruit" class="sub_title">果物のある生活</h2>
        <div class="fruit_box">
            <!--健康-->
            <div class="border_box">
                <div class="logo_bg">
                    <h2 class="circle">健康</h2>
                </div>
                <div>
                    <div class="ecplain_area">
                        <h3 class="content_h3">健康的な生活の助けに</h3>
                        <p class="content_text content_text_FadeIn">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="content_text content_text_FadeIn">
                            食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。
                        </p>
                        <p class="content_text content_text_FadeIn">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="content_text content_text_FadeIn">
                            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                        </p>
                    </div>
                </div>
            </div>
            <!--美容-->
            <div class="border_box">
                <div class="logo_bg">
                    <h2 class="circle">美容</h2>
                </div>
                <div>
                    <div class="ecplain_area">
                        <h3 class="content_h3">内側からキレイに</h3>
                        <p class="content_text content_text_FadeIn">果物には美容効果もあります。</p>
                        <p class="content_text content_text_FadeIn">
                            酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="content_text content_text_FadeIn">
                            ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。
                        </p>
                        <p class="content_text content_text_FadeIn">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。
                        </p>
                        <p class="content_text content_text_FadeIn">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
            </div>
            <!--贈品-->
            <div class="border_box">
                <div class="logo_bg">
                    <h2 class="circle">贈品</h2>
                </div>
                <div>
                    <div class="ecplain_area">
                        <h3 class="content_h3">友達から大切な人まで</h3>

                        <p class="content_text content_text_FadeIn">最近果物を食べましたか？</p>
                        <p class="content_text content_text_FadeIn">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="content_text content_text_FadeIn">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="content_text content_text_FadeIn">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="content_text content_text_FadeIn">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>
        <!--果物紹介-->
        <h2 id="introduction" class="sub_title">果物紹介</h2>
        <div class="gallery">
            <!--オレンジ-->
            <div class="slider_div slide">
                <div class="photo_div">
                    <img class="photo" src="./img/orange.jpg">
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
            <!--ブドウ-->
            <div class="slide slider_div slider_div_hide">
                <div class="photo_div">
                    <img class="photo" src="./img/grape.jpg">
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
            <!--イチゴ-->
            <div class="slide slider_div slider_div_hide">
                <div class="photo_div">
                    <img class="photo" src="./img/strawberry.jpg">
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
        <!--ギャラリーセレクトボタン-->
        <div class="select_area">
            <div class="button_cover">
                <div class="select_button select_1 button"></div>
            </div>
            <div class="button_cover">
                <div class="select_button select_2 button"></div>
            </div>
            <div class="button_cover">
                <div class="select_button select_3 button"></div>
            </div>
        </div>
        <!--お問い合わせ-->
        <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
        <div class="inquiry">
            <form id="main_form" method="post" action="cofirm.php">
                <div class="form_contents">
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <input class="form_input" type="text" name="name" maxlength="30" required value=<?php echo $_SESSION["value"]["name"] ?>>
                            <?php
                            echo '<p class="error_msg">' . $_SESSION["error"]["name"] . '</p>';
                            unset($_SESSION["error"]["name"]);
                            ?>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">ご年齢</strong>
                        </div>
                        <div class="form_content">
                            <select class="form_select" type="select" name="age" required>
                                <?php
                                $text = array("20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上");
                                function sec($i)
                                {
                                    $sec = "";
                                    if ($_SESSION["value"]["age"] == $i) {
                                        $sec = "selected";
                                    } else {
                                        $sec = "";
                                    }
                                    return $sec;
                                }
                                for ($i = 1; $i < count($text); $i++) {

                                    echo '<option ' . sec($i) . ' value="' . $i . '">' . $text[$i - 1] . '</option>';
                                }
                                ?>
                            </select>
                            <?php
                            echo '<p class="error_msg">' . $_SESSION["error"]["age"] . '</p>';
                            unset($_SESSION["error"]["age"]);
                            ?>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content">
                            <div>
                                <input class="form_radio" id="radio1" type="radio" name="gender" required value="1"
                                    <?php if ($_SESSION["value"]["gender"] == "1")
                                        echo "checked" ?>>
                                    <label for="radio1">男性</label>
                                </div>
                                <div>
                                    <input class="form_radio" id="radio2" type="radio" name="gender" value="2" <?php if ($_SESSION["value"]["gender"] == "2")
                                        echo "checked" ?>>
                                    <label for="radio2">女性</label>
                                </div>
                                <?php
                                    echo '<p class="error_msg">' . $_SESSION["error"]["gender"] . '</p>';
                                    unset($_SESSION["error"]["gender"]);
                                    ?>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content">
                            <textarea class="form_textarea" required maxlength="1000"
                                name="content"><?php echo $_SESSION["value"]["content"] ?></textarea>
                            <?php
                            echo '<p class="error_msg">' . $_SESSION["error"]["content"] . '</p>';
                            unset($_SESSION["error"]["content"]);
                            ?>
                        </div>
                    </div>
                    <!--ご要望-->
                    <div class="form_row" style="border-bottom: 1px solid silver;">
                        <div class="form_item">
                            <strong class="form_item_text">ご要望</strong>
                        </div>
                        <duv class="form_content">
                            <textarea class="form_textarea" name="request"
                                maxlength="1000"><?php echo $_SESSION["value"]["request"] ?></textarea>
                            <?php
                            echo '<p class="error_msg">' . $_SESSION["error"]["request"] . '</p>';
                            unset($_SESSION["error"]["request"]);
                            ?>
                        </duv>
                    </div>
                    <!--公開/非公開-->
                    <div style="width: 100%; height: 50px; text-align: center;">
                        <input type="hidden" name="display_flg" value="0">
                        <div style="width: 500px; margin: 20px auto;">
                            <input style="transform:scale(1);" type="checkbox" name="display_flg" value="1">
                            <p style="font-family: serif;display:inline;">問い合わせ内容を公開する</p>
                        </div>
                    </div>
                </div>
                <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                </div>
            </form>
        </div>
    </div>
    <footer>
        <p class="footer_text">2022 ©Carecon</p>
    </footer>
    <?php del(); ?>
    <script src="./work.js"></script>
</body>

</html>