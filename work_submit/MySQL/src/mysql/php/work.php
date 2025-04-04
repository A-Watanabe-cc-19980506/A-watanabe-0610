<?php 
    session_start();
    //??でnullの場合実行。
    $errors = $_SESSION['errors'] ?? [];
    session_destroy(); //バリデーションコメント表示後、消す。
?>
<html>
    <head>
        <title>株式会社LWF</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/work.css">
    </head>
    <body>
        <!--メニュー-->
        <nav class="site_header">
            <div id="logo_top">
                <h3 class="title1">株式会社LWF</h3>
            </div>
            <div id="logo_name">
                <ul class="logo">
                    <li class="logo_box"><a href="#top_link">果物のある生活</a></li>
                    <li class="logo_box"><a href="#fruits_link">果物紹介</a></li>
                    <li class="logo_box"><a href="#form_link">お問い合わせ</a></li>
                    <li class="logo_box"><a href="inquery_list.php" method="POST">お問い合わせ一覧</a><li>
                </ul>
            </div>
        </nav>

        <!--ハンバーガーメニュー-->
        <div id="hummenu">
            <input id="humcheck" type="checkbox">
            <label id="humOpen" for="humcheck"><span></span></label>
            <label id="humclose" for="humcheck"></label>
            <nav id="inner_nav">
                <ul id="inner">
                    <li class="inner_text"><a href="#top_link" class="inner_grobal">果物のある生活</a></li>
                    <li class="inner_text"><a href="#fruits_link" class="inner_grobal">果物紹介</a></li>
                    <li class="inner_text"><a href="#form_link" class="inner_grobal">お問い合わせ</a></li>
                </ul>
            </nav>
        </div>

        <!--果実のある生活を-->
        <div class="top">
            <div class="top_titel_area">
                <div class="text_box">
                    <p class="top_text top_text_before">果物のある生活を</p>
                </div>
            </div>
            <h2 id="top_link" class="title2">果物のある生活</h2>
            <div id="sp">
                <div class="frame">
                    <div class="boll or">
                    <!-- 健康 -->
                    <h3 class="health health_after">健康</h3>
                    </div>
                    <h3 class="guide_title">健康的な生活の助けに</h3>
                    <div class="guide">
                        <p>いつの時代も、健康の悩みは尽きないものです。</p>
                        <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p>認知機能を向上させる<span>プラム、</span>がんを抑える<span>柑橘類、</span>胃腸の不快感を和らげる<span>キウイ</span>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <div class="frame">
                    <div class="boll gr">
                    <!-- 美容 -->
                        <h3 class="health health_after2">美容</h3>
                    </div>
                    <h3 class="guide_title">内側からキレイに</h3>
                    <div class="guide">
                        <p>果物には美容効果もあります。</p>
                        <p>酸化はシミ・シワ・たるみの原因になりますが、<span>ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p>ビタミンCたっぷりの<span>柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p>知る人ぞ知る<span>カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
                        <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <div class="frame">
                    <div class="boll st">
                    <!-- 贈品 -->
                        <h3 class="health health_after3">贈品</h3>
                    </div>
                    <h3 class="guide_title">友達から大切な人まで</h3>
                    <div class="guide">
                        <p>最近果物を食べましたか？</p>
                        <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- 果実紹介 -->
        <div class="fruits">
            <h2 id="fruits_link" class="title3">果物紹介</h2>
            <div class="criterion">
                <!-- オレンジ -->
                <div class="contents">
                    <div class="photosize">
                        <img class="photo"  src="../img/orange.jpg">
                    </div>
                    <div class="text" id="orange_back">
                        <h3>オレンジ</h3>
                        <h4>効能</h4>
                        <ul>
                            <li>豊富なビタミンCには美容効果がある</li>
                            <li>ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                            <li>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                        </ul>
                        <h4>良いオレンジの選び方</h4>
                        <ul>
                            <li>濃いオレンジ色でツヤがある</li>
                            <li>持つと重量感がある</li>
                            <li>皮が薄めでなめらか</li>
                        </ul>
                    </div>
                </div>
                <!-- グレープ -->
                <div class="contents hidden">
                    <div class="photosize">
                        <img class="photo" src="../img/grape.jpg">
                    </div>
                    <div class="text" id="grape_back">
                        <h3>ブドウ</h3>
                        <h4>効能</h4>
                        <ul>
                            <li>眼精疲労に効果があるアントシアンを多く含む</li>
                            <li>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li>果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <h4>良いブドウの選び方</h4>
                        <ul>
                            <li>軸がきれいな緑色をしている</li>
                            <li>皮にブルーム(白い粉)がついている</li>
                            <li>ハリがある</li>
                        </ul>
                    </div>
                </div>
                <!-- イチゴ -->
                <div class="contents hidden">
                    <div class="photosize">
                        <img class="photo" src="../img/strawberry.jpg">
                    </div>
                    <div class="text" id="strawberry_back">
                        <h3>イチゴ</h3>
                        <h4>効能</h4>
                        <ul>
                            <li>豊富なビタミンCには美容効果がある</li>
                            <li>貧血予防になる葉酸を含む</li>
                            <li>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                        </ul>
                        <h4>良いイチゴの選び方</h4>
                        <ul>
                            <li>ヘタがピンとしている</li>
                            <li>果実の先端まで赤い</li>
                            <li>甘い香りがする</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--ボタンエリア-->
        <div class="select_area">
            <div class="bottan_blank">
                <div class="btn" id="box_or"></div>
            </div>
            <div class="bottan_blank">
                <div class="btn" id="box_gr"></div>
            </div>
            <div class="bottan_blank">
                <div class="btn" id="box_st"></div>
            </div>
        </div>
        <!--お問い合わせ-->
        <div class="form_main">
            <h2 id="form_link" class="title4">お問い合わせ</h2>
    <div class="main">
        <form id="form_all" action="confirm.php" method="POST">
            <div class="form_c">
                <!-- 名前 -->
                <div class="form_row">
                    <div class="form_frame">
                        <strong class="contact_item">お名前</strong>
                    </div>
                    <div class="contact_body">
                        <input class="from_input" type="text" name="name" required maxlength="30" >
                        <span style="color: red;"><?php echo $errors['name_err']; ?>
                    </div>
                </div>
                <!-- ご年齢 -->
                <div class="form_row">
                    <div class="form_frame">
                        <strong class="contact_item">ご年齢</strong>
                    </div>
                    <div class="contact_body mit_contact_body">
                        <select class="form_select" name="age" required>
                            <?php
                                $age = [
                                        '20歳未満',
                                        '20~29歳',
                                        '30~39歳',
                                        '40~49歳',
                                        '50~59歳',
                                        '60~69歳',
                                        '70歳以上'
                                ];
                                foreach($age as $value){
                                    echo '<option value="' . $value . '">' . $value . '</option>';
                                }
                            ?>
                        </select>
                        <span style="color: red;"><?php echo $errors['age_err']; ?>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_frame">
                        <strong class="contact_item">性別</strong>
                    </div>
                    <div class="contact_body mit_contact_body">
                        <div>
                            <label class="contact_sex"><input type="radio" value="男性" name="gender" required>男性</label>
                        </div>
                        <div>
                            <label class="contact_sex"><input type="radio" value="女性" name="gender">女性</label>
                        </div>
                        <span style="color: red;"><?php echo $errors['gender_err']; ?>
                    </div>
                </div>
                <!-- 問い合わせ内容 -->
                <div class="form_row" >
                    <div class="form_frame">
                        <strong class="contact_item">お問い合わせ内容</strong>
                    </div>
                    <div class="contact_body">
                        <textarea name="inquery" class="form_textarea" required maxlength="1000" ></textarea>
                        <span style="color: red;"><?php echo $errors['inquery_err']; ?>
                    </div>
                </div>
                <!-- ご要望 -->
                <div class="form_row"style="border-bottom: 1px solid silver;">
                    <div class="form_frame">
                        <strong class="contact_item">ご要望</strong>
                    </div>
                    <div class="contact_body">
                        <textarea name="request" class="form_textarea" maxlength="1000" ></textarea>
                        <span style="color: red;"><?php echo $errors['request_err']; ?>
                    </div>
                </div>
                <p class="open_inquery">
                    <input type="hidden" name="display_flg" value="0">
                    <input type="checkbox" name="display_flg" value="1">お問い合わせ内容を公開する
                </p>
            </div>
            <p class="confirm">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="Submit_button">
                <input class="submit" type="submit" value="送信">
            </div>
        </form>
    </div>
            <footer>
                <p class="company">2022 ©Carecon</p>
            </footer>
        </div>
    <script src="../js/work.js"></script>
    </body>
</html>