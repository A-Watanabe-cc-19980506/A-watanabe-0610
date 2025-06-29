<?php
    session_start();
    $errors = $_SESSION['errors'] ?? [];
    session_destroy(); 
?>
<html>
    <head>
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
        <title>株式会社LWF</title>
        <meta charset="utf-8" name="description" content="LESSONで学んだJavascriptを実際に使ってみるwork用サイトです。">
        <link rel="stylesheet" href="work_php.css">
    </head>
    <body>
        <!--ヘッダー-->
        <header>
            <!--グローバルナビ-->
                    <nav class="globalnav">
                        <div class="div">
                            <p class="nav-name">株式会社LWF</p>
                        </div>
                        <div class="menu-div">
                            <ul class="area-nav">
                                <li class="area-li"><a class="area" href="#area-1">果物のある生活</a></li>
                                <li class="area-li"><a class="area" href="#area-2">果物紹介</a></li>
                                <li class="area-li"><a class="area" href="#area-3">お問い合わせ</a></li>
                                <li class="area-li"><a class="area" href="work_list.php">お問い合わせ一覧</a></li>
                            </ul>
                        </div>
                    </nav>
                <!--ハンバーガーメニュー-->
                    <div class="hamburger">
                        <input id="drawer_input" type="checkbox" class="drawer_hidden">
                        <label class="drawer_open" for="drawer_input">
                            <span></span>
                        </label>
                        <!--メニュー内容-->
                            <label class="drawer_hidden drawer_close" for="drawer_input"></label>
                            <div id="hamburger_menu">
                                <ul class="area-nav">
                                    <li class="area-li"><a class="area" href="#area-1">果物のある生活</a></li>
                                    <li class="area-li"><a class="area" href="#area-2">果物紹介</a></li>
                                    <li class="area-li"><a class="area" href="#area-3">お問い合わせ</a></li>
                                    <li class="area-li"><a class="area" href="work_list.php">お問い合わせ一覧</a></li>
                                </ul>
                            </div>
                    </div>
            </header>
        <!--メイン-->
            <div class="main">
                <!--トップコンテンツ-->
                    <div class="top">
                        <div class="toptitle">
                            <p id="ph_title" class="photo_title">果物のある生活を</p>
                        </div>
                    </div>
                    <h2 id="fruitslife_link" class="area_title">果物のある生活</h2>
                <!--果物のある生活-->
                    <div class="area1_content">
                        <!--健康-->
                            <div class="square">
                                <div id="kenkou" class="title">
                                    <h2 class="circle"><strong>健康</strong></h2>
                                </div>
                                <div class="content">
                                    <h3 class="content_title">健康的な生活の助けに</h3>
                                    <div class="text_contents">
                                        <p class="text">
                                            いつの時代も、健康の悩みは尽きないものです。<p></p>
                                            食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。<p></p>
                                            そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。<p></p>
                                            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <!--美容-->
                            <div class="square">
                                <div id="biyou" class="title">
                                    <h2 class="circle">美容</h2>
                                </div>
                                <div class="content">
                                    <h3 class="content_title">内側からキレイに</h3>
                                    <div class="text_contents">
                                        <p class="text">
                                            果物には美容効果もあります。<p></p>
                                            酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。<p></p>
                                            ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。<p></p>
                                            知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。<p></p>
                                            色々な果物を調べてみるのも楽しめるかもしれません。
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <!--贈品-->
                            <div class="square">
                                <div id="zouhin" class="title">
                                    <h2 class="circle">贈品</h2>
                                </div>
                                <div class="content">
                                    <h3 class="content_title">友達から大切な人まで</h3>
                                    <div class="text_contents">
                                        <p class="text">
                                            最近果物を食べましたか？<p></p>
                                            お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。<p></p>
                                            日常的に買う人でない限り、果物には少し特別感があるでしょう。<p></p>
                                            そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。<p></p>
                                            何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。
                                        </p>
                                    </div>
                                </div>
                            </div>
                    </div>
                <!--果物紹介-->
                    <h2 id="fruits_link" class="area_title" >果物紹介</h2>
                    <div class="area2_content">
                        <!--オレンジ-->
                            <div class="content-fruits show">
                                <div class="photo">
                                    <img class="image" src="img/orange.jpg" alt="オレンジ画像">
                                </div>
                                <div class="area_content content1">
                                    <h3 class="fruits">オレンジ</h3>
                                    <h4 class="subtitle">効能</h4>
                                    <ul class="area2_ul">
                                        <li class="content_li">豊富なビタミンCには美容効果がある</li>
                                        <li class="content_li">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                                        <li class="content_li">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                                    </ul>
                                    <h4 class="subtitle">良いオレンジの選び方</h4>
                                    <ul class="area2_ul">
                                        <li class="content_li">濃いオレンジ色でツヤがある</li>
                                        <li class="content_li">持つと重量感がある</li>
                                        <li class="content_li">皮が薄めでなめらか</li>
                                    </ul>
                                </div>
                            </div>
                        <!--ブドウ-->
                            <div class="content-fruits">
                                <div class="photo">
                                    <img class="image" src="img/grape.jpg" alt="ブドウ画像">
                                </div>
                                <div class="area_content content2">
                                    <h3 class="fruits">ブドウ</h3>
                                    <h4 class="subtitle">効能</h4>
                                    <ul class="area2_ul">
                                        <li class="content_li">眼精疲労に効果があるアントシアンを多く含む</li>
                                        <li class="content_li">赤ブドウに含まれるレスペラトロールは発がん抑制作用があるとされる</li>
                                        <li class="content_li">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                                    </ul>
                                    <h4 class="subtitle">良いブドウの選び方</h4>
                                    <ul class="area2_ul">
                                        <li class="content_li">軸がきれいな緑色をしている</li>
                                        <li class="content_li">皮にブルーム(白い粉)がついている</li>
                                        <li class="content_li">ハリがある</li>
                                    </ul>
                                </div>
                            </div>
                        <!--ストロベリー-->
                            <div class="content-fruits">
                                <div class="photo">
                                    <img class="image" src="img/strawberry.jpg" alt="イチゴ画像">
                                </div>
                                <div class="area_content content3">
                                    <h3 class="fruits">イチゴ</h3>
                                    <h4 class="subtitle">効能</h4>
                                    <ul class="area2_ul">
                                        <li class="content_li">豊富なビタミンCには美容効果がある</li>
                                        <li class="content_li">貧血予防になる葉酸を含む</li>
                                        <li class="content_li">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                                    </ul>
                                    <h4 class="subtitle">良いイチゴの選び方</h4>
                                    <ul class="area2_ul">
                                        <li class="content_li">ヘタがピンとしている</li>
                                        <li class="content_li">果実の先端まで赤い</li>
                                        <li class="content_li">甘い香りがする</li>
                                    </ul>
                                </div>
                            </div>
                    </div>
                <!--果物紹介切り替えボタン-->
                    <div class="select">
                        <div class="button">
                            <div class="select_button orange"></div>
                        </div>
                        <div class="button">
                            <div class="select_button grape"></div>
                        </div>
                        <div class="button">
                            <div class="select_button strawberry"></div>
                        </div>
                    </div>
                <!--お問い合わせフォーム-->
                    <h2 id="inquiry_link" class="area_title">お問い合わせ</h2>
                    <div class="form-link">
                        <form action="work_comfirm.php" method="POST" class="form-main">
                            <div class="form">
                                <!--名前-->
                                <div class="form-line">
                                    <div class="form-item">
                                        <strong class="inqury">お名前</strong>
                                    </div>
                                    <div class="form-content">
                                        <input class="input_form" type="text" name="name" required maxlength="30">
                                        <span style="color: red;">
                                        <?php if(isset($errors['name_error'])) 
                                            echo $errors['name_error'];
                                        ?>
                                    </div>
                                </div>
                                <!--年齢-->
                                <div class="form-line">
                                    <div class="form-item">
                                        <strong class="inqury">ご年齢</strong>
                                    </div>
                                    <div class="form-content">
                                        <select class="age_select" type="select" name="age" required>
                                            <?php
                                                $age = [
                                                    1 => '20歳未満',
                                                    2 => '20~29歳',
                                                    3 => '30~39歳',
                                                    4 => '40~49歳',
                                                    5 => '50~59歳',
                                                    6 => '60~69歳',
                                                    7 => '70歳以上'
                                                ];
                                                foreach($age as $key => $value){
                                                    echo '<option value="' . $key . '">' . $value . '</option>';
                                                }
                                            ?>
                                        </select><br>
                                        <span style="color: red;">
                                        <?php if(isset($errors['age_error'])) 
                                            echo $errors['age_error'];
                                        ?>
                                    </div>
                                </div>
                                <!--性別-->
                                <div class="form-line">
                                    <div class="form-item">
                                        <strong class="inqury">性別</strong>
                                    </div>
                                    <div class="form-content">
                                        <div>
                                            <input id="radio1" class="radio" type="radio" name="gender" value="1" required>
                                            <label for="radio1">男性</label>
                                        </div>
                                        <div>
                                            <input id="radio2" class="radio" type="radio" name="gender" value="2">
                                            <label for="radio2">女性</label>
                                        </div>
                                        <span style="color: red;">
                                        <?php if(isset($errors['gender_error'])) 
                                            echo $errors['gender_error'];
                                        ?>
                                    </div>
                                </div>
                                <!--お問合せ内容-->
                                <div class="form-line">
                                    <div class="form-item">
                                        <strong class="inqury">お問い合わせ内容</strong>
                                    </div>
                                    <div class="form-content">
                                        <textarea class="textarea" name="question" required maxlength="1000"></textarea>
                                        <span style="color: red;">
                                        <?php if(isset($errors['question_error'])) 
                                            echo $errors['question_error'];
                                        ?>
                                    </div>
                                </div>
                                <!--ご要望-->
                                <div class="form-line">
                                    <div class="form-item">
                                        <strong class="inqury">ご要望</strong>
                                    </div>
                                    <div class="form-content">
                                        <textarea class="textarea" name="request" maxlength="1000"></textarea>
                                    </div>
                                </div>
                            </div>
                            <!--お問合せ公開/非公開-->
                            <p style="text-align: center; font-family: serif;">
                                <input type="hidden" name="display_flg" value="0">
                                <input type="checkbox" name="display_flg" value="1">
                                問い合わせ内容を公開する
                            </p>
                            <!--送信-->
                            <p class="submit_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                            <div class="submit_button">
                                <input class="submit" type="submit" value="送信">
                            </div>
                        </form>
                    </div>
            </div>   
            <!--フッター-->
            <footer>
                <p class="footer_p">2022 ©Carecon</p>
            </footer>
        <script src="work_php.js"></script>
    </body>
</html>  