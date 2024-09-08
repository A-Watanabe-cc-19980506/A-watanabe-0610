<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$formData = $_SESSION['formData'] ?? [];
session_unset(); // 一度読み込んだらセッションをクリア

// ワンタイムトークン生成
$toke_byte = openssl_random_pseudo_bytes(16);
$csrf_token = bin2hex($toke_byte);

// トークンをセッションに保存
$_SESSION['csrf_token'] = $csrf_token;
?>
   <head>
        <meta charset="utf-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
    <!--ここからヘッダー-->
    <header>
        <div class="g_navi_wrap">
            <p class="header_logo">株式会社LWF</p>
            <ul class="g_navi">
                <li><a href="#fruit_life">果物のある生活</a></li>
                <li><a href="#fruit">果物紹介</a></li>
                <li><a href="#contact">お問い合わせ</a></li>
            </ul>
        </div>

        <!-- ハンバーガーメニュー-->
        <div class="hamburger-menu">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
        
        <nav class="sp_navi_wrap">
            <ul class="sp_navi">
                <li><a href="#fruit_life">果物のある生活</a></li>
                <li><a href="#fruit">果物紹介</a></li>
                <li><a href="#contact">お問い合わせ</a></li>
            </ul>
        </nav>
        <div class="mask"></div>
        <!-- ここまでハンバーガーメニュー-->

    </header>
    <!--ここからメインビジュアル-->
    <div class="main_visual">
        <div class="main_visual_wrap">
            <img class="main_photo" src="img/main.jpg" alt="果物のある生活">
            <p class="mein_photo_cacth">果物のある生活を</p>
        </div>
    </div><!--main_photo-->

    <!--ここからメインセクション1　果物のある生活-->
    
    <h2 id="fruit_life" class="fruit_life_content_title">果物のある生活</h2>
    <div class="fruit_life_container">
            <!--ここからメインセクション1　果物のある生活　健康-->
        <div class="fruit_life_content">
            <div class="fruit_life_circle fruit_life_circle_animation1">
                <h2>健康</h2>
            </div>
            <h3 class="fruit_life_subtitle">健康的な生活の助けに</h3>
            <div class="fruit_life_text_area fruit_life_scroll">
                <p>
                    いつの時代も、健康の悩みは尽きないものです。 
                </p>
                <p>
                    食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。 
                </p>
                <p>
                    そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。 
                </p>
                <p>
                    認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                </p>
            </div>
        </div><!--fruit_life_content-->
            <!--ここまでメインセクション1　果物のある生活　健康-->

            <!--ここからメインセクション1　果物のある生活　美容-->
        <div class="fruit_life_content fruit_life_middle">
            <div class="fruit_life_circle fruit_life_circle_middle_bg fruit_life_circle_animation2">
                <h2>美容</h2>
            </div>
            <h3 class="fruit_life_subtitle">内側からキレイに</h3>
            <div class="fruit_life_text_area fruit_life_scroll" data-displayed="false">
                <p>
                    果物には美容効果もあります。 
                </p>
                <p>
                    酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。
                </p>
                <p>
                    ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。
                </p>
                <p>
                    知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。 
                </p>
                <p>
                    色々な果物を調べてみるのも楽しめるかもしれません。
                </p>
            </div>  
        </div><!--fruit_life_content-->
            <!--ここまでメインセクション1　果物のある生活　美容-->

            <!--ここからメインセクション1　果物のある生活　贈品-->
        <div class="fruit_life_content">
            <div class="fruit_life_circle fruit_life_circle_right_bg fruit_life_circle_animation3">
                <h2>贈品</h2>
            </div>
            <h3 class="fruit_life_subtitle">友達から大切な人まで</h3>
            <div class="fruit_life_text_area fruit_life_scroll" data-displayed="false">
                <p>
                    最近果物を食べましたか？ 
                </p>
                <p>
                    お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。
                </p>
                <p>
                    日常的に買う人でない限り、果物には少し特別感があるでしょう。
                </p>
                <p>
                    そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。 
                </p>
                <p>
                    何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。
                </p>
            </div>
        </div><!--fruit_life_content-->
            <!--ここまでメインセクション1　果物のある生活　贈品-->
    </div><!--fruit_life_container-->

            <!--ここからメインセクション2　果物紹介-->
    <h2 id="fruit" class="fruit_introduction_mein_title">果物紹介</h2>
    <!--ここからメインセクション2　果物紹介　みかん-->
    <div class="fruit_introduction_content">
        <div class="fruit_slider_photo_wrap">
            <img class="fruit_slider_photo" src="img/orange.jpg" alt="オレンジ">
        </div>
        <div class="fruit_introduction_text_area fruit_introduction_text_bg_orange">
            <h3 class="fruit_introduction_title">オレンジ</h3>
                <h4 class="fruit_introduction_subtitle">効能</h4>
                    <ul class="fruit_introduction_list">
                        <li class="fruit_introduction_text">豊富なビタミンCには美容効果がある</li>
                        <li class="fruit_introduction_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                        <li class="fruit_introduction_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                    </ul>
                <h4 class="fruit_introduction_subtitle">良いオレンジの選び方</h4>
                    <ul class="fruit_introduction_list">
                        <li class="fruit_introduction_text">濃いオレンジ色でツヤがある</li>
                        <li class="fruit_introduction_text">持つと重量感がある</li>
                        <li class="fruit_introduction_text">皮が薄めでなめらか</li>
                    </ul>
        </div>
    </div><!--fruit_introduction_content-->

    <!--ここからメインセクション2　果物紹介　ブドウ-->
    <div class="fruit_introduction_content fruit_introduction_content_none">
        <div class="fruit_slider_photo_wrap">
            <img class="fruit_slider_photo" src="img/grape.jpg" alt="ブドウ">
        </div>
        <div class="fruit_introduction_text_area fruit_introduction_text_bg_greap">
            <h3 class="fruit_introduction_title">ブドウ</h3>
                <h4 class="fruit_introduction_subtitle">効能</h4>
                    <ul class="fruit_introduction_list">
                        <li class="fruit_introduction_text">眼精疲労に効果があるアントシアンを多く含む</li>
                        <li class="fruit_introduction_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                        <li class="fruit_introduction_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                    </ul>
                    
                <h4 class="fruit_introduction_subtitle">良いブドウの選び方</h4>
                    <ul class="fruit_introduction_list">
                        <li class="fruit_introduction_text">軸がきれいな緑色をしている</li>
                        <li class="fruit_introduction_text">皮にブルーム(白い粉)がついている</li>
                        <li class="fruit_introduction_text">ハリがある</li>
                    </ul>
                    
        </div>
    </div><!--fruit_introduction_content-->

    <!--ここからメインセクション2　果物紹介　イチゴ-->
    <div class="fruit_introduction_content fruit_introduction_content_none">
        <div class="fruit_slider_photo_wrap">
            <img class="fruit_slider_photo" src="img/strawberry.jpg" alt="イチゴ">
        </div>
        <div class="fruit_introduction_text_area fruit_introduction_text_bg_strawberry">
            <h3 class="fruit_introduction_title">イチゴ</h3>
                <h4 class="fruit_introduction_subtitle">効能</h4>
                    <ul class="fruit_introduction_list">
                        <li class="fruit_introduction_text">豊富なビタミンCには美容効果がある</li>
                        <li class="fruit_introduction_text">貧血予防になる葉酸を含む</li>
                        <li class="fruit_introduction_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                    </ul>

                <h4 class="fruit_introduction_subtitle">良いイチゴの選び方</h4>
                    <ul class="fruit_introduction_list">
                        <li class="fruit_introduction_text">ヘタがピンとしている</li>
                        <li class="fruit_introduction_text">果実の先端まで赤い</li>
                        <li class="fruit_introduction_text">甘い香りがする</li>
                    </ul>
        </div>
    </div><!--fruit_introduction_content-->
    <!--セレクタ-->
    <div class="select_all">
        <div class="button_width">
            <div class="select_button button_color1"></div>
        </div>

        <div class="button_width">
            <div class="select_button button_color2"></div>
        </div>

        <div class="button_width">
            <div class="select_button button_color3"></div>
        </div>
    </div>

    <!--ここからメインセクション3　お問い合わせ-->
    <h2 id="contact" class="contact_title">お問い合わせ</h2>

    <form action="work.php" method="POST" class="contact-all_container">
        <div class="contact-all_wraper">
            <table class="contact_form">
                <!--名前-->
                <tr>
                    <td class="contact_item"><strong>お名前</strong></td>
                    <td class="contact_body">
                        <input type="text" maxlength="30" name="name" class="form-text" required>
                        <?php if (!empty($errors['name'])): ?>
                        <p class="error"><?php echo $errors['name']; ?></p>
                        <?php endif; ?>
                    </td>
                </tr>
                <!--年齢-->
                <tr>
                    <td class="contact_item"><strong>ご年齢</strong></td>
                    <td class="contact_body">
                        <?php
                        $age_item = [
                            "1" => "20歳未満",
                            "2" => "20~29歳",
                            "3" => "30~39歳",
                            "4" => "40~49歳",
                            "5" => "50~59歳",
                            "6" => "60~69歳",
                            "7" => "70歳以上"
                            ];
                        ?>

                        <select name="age" class="form-select" required>
                        <?php 
                        foreach ($age_item as $key => $option) {
                            echo "<option value = $key>$option</option>";
                        } 
                        if (!empty($errors['age'])): ?>
                        <p class="error"><?php echo $errors['age']; ?></p>
                        <?php endif; ?>
                        </select>
                    </td>
                </tr>
                <!--性別-->
                <tr>
                    <td class="contact_item"><strong>性別</strong></td>
                    <td class="contact_body">
                        <label>
                            <input id=gender_radio_men type="radio" name="gender" value="1" required>
                        </label>
                        <label class="contact_gendar_txt" for="gender_radio_men">男性</label>
                        <br>
                        <label>
                            <input id=gender_radio_women type="radio" name="gender" value="2">
                        </label>
                        <label class="contact_gendar_txt" for="gender_radio_women">女性</label>
                        <?php if (!empty($errors['gender'])): ?>
                        <p class="error"><?php echo $errors['gender']; ?></p>
                        <?php endif; ?>
                    </td>
                </tr>
                <!--お問い合わせ内容-->
                <tr>
                    <td class="contact_item"><strong>お問い合わせ内容</strong></td>
                    <td class="contact_body">
                        <textarea type="text" maxlength="1000"  name="content" class="contact_content_text" required></textarea>
                        <?php if (!empty($errors['content'])): ?>
                        <p class="error"><?php echo $errors['content']; ?></p>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            <!--CSRFトークン↧-->
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>" />
            <p class="contact_text">
                上記の内容でお間違いなければ、送信ボタンを押してください。
            </p>
        </div><!--contact-all_wraper-->
        <div class="contact-submit_wrap">
            <input class="contact-submit" type="submit" value="送信">
        </div>
    </form>

    <footer>
        <p class="footer_text">
            2022 ©Carecon
        </p>
    </footer>
    <script src="work.js"></script>
</body>
