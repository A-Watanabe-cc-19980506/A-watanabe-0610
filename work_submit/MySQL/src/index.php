<?php
session_start();

$errors = $_SESSION['errors'] ?? [];

session_destroy();

$age_list = [
    "1" => '20歳未満',
    "2" => '20~29歳',
    "3" => '30~39歳',
    "4" => '40~49歳',
    "5" => '50~59歳',
    "6" => '60~69歳',
    "7" => '70歳以上'
];
?>

<HTML>
    <head>
        <meta charset="utf-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="./css/work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>

        <!--work1 グローバルナビ--> 
        <header>
            <nav class="global_nav">
                <div class="nav_logo">
                    <p class="nav_title"><b>株式会社LWF</b></p>
                </div>
                <div class="nav_list">
                    <ul class="nav_ul">
                        <li class="nav_item"><a href="#subtitle_link">果物のある生活</a></li>
                        <li class="nav_item"><a href="#info_link">果物紹介</a></li>
                        <li class="nav_item"><a href="#form_link">お問い合わせ</a></li>
                        <li class="nav_item"><a href=question_list.php>お問い合わせ一覧</a></li>
                    </ul>
                </div>
            </nav>
            <!-- ハンバーガーメニュー-->
            <div class="menu">
                <input id="menu_input" class="menu_hidden" type="checkbox" >
                <label class="menu_open" for="menu_input" >
                    <span></span>
                </label>
                <label class="menu_hidden" id="menu_close" for="menu_input">
                </label>
                <div class="menu_content">
                    <ul class="nav_ul">
                        <li class="nav_item"><a href="#subtitle_link">果物のある生活</a></li>
                        <li class="nav_item"><a href="#info_link">果物紹介</a></li>
                        <li class="nav_item"><a href="#form_link">お問い合わせ</a></li>
                    </ul>
                </div>
            </div>
        </header>
        <!--work2 トップイメージとテキスト-->
        <main>
            <div class="top">
                <div class="text_box">
                    <p class="top_text"><b>果物のある生活を</b></p>
                </div>
            </div>

            <!--work3 果物のある生活-->
            <h2 id="subtitle_link" class="forward_title"><b>果物のある生活</b></h2>
            <div class="three_box">
                <!--健康-->
                <div class="box">
                    <div class="circle circle_1"><span class=circle_text><b>健康</b></span></div>
                    <div class="box_text">
                        <h3 class="box_title">健康的な生活の助けに</h3>
                        <div class="contents">
                            <p>いつの時代も、健康の悩みは尽きないものです。</p>
                            <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                            <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                            <p>認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
                        </div>
                    </div>
                </div>
                <!--美容-->
                <div class="box">
                    <div class="circle circle_2"><span class=circle_text><b>美容</b></span></div>
                    <div class="box_text">
                        <h3 class="box_title">内側からキレイに</h3>
                        <div class="contents">
                            <p>果物には美容効果もあります。</p>
                            <p>酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                            <p>ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                            <p>知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                            <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                        </div>
                    </div>
                </div>
                <!--贈品-->
                <div class="box">
                    <div class="circle circle_3"><span class=circle_text><b>贈品</b></span></div>
                    <div class="box_text">
                        <h3 class="box_title">友達から大切な人まで</h3>
                        <div class="contents">
                            <p>最近果物を食べましたか？</p>
                            <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                            <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                            <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                            <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                        </div>
                    </div>
                </div>
            </div>

            <!--work4 果物紹介-->
            <h2 id="info_link" class="forward_title"><b>果物紹介</b></h2>
            <div class="fruit_info">
                <!--オレンジ-->
                <div class="info_div orange_div">
                    <div class="fruit_photo">
                        <img class="photo" src="../img/orange.jpg" alt="オレンジ">
                    </div>
                    <div class="fruit_content content_1">
                        <h3 class="fruit_title">オレンジ</h3>
                        <h4 class="fruit_subtitle">効能</h4>
                        <ul class="content_ul">
                            <li class="content_li">豊富なビタミンCには美容効果がある</li>
                            <li class="content_li">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                            <li class="content_li">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                        </ul>
                        <h4 class="fruit_subtitle">良いオレンジの選び方</h4>
                        <ul class="content_ul">
                            <li class="content_li">濃いオレンジ色でツヤがある</li>
                            <li class="content_li">持つと重量感がある</li>
                            <li class="content_li">皮が薄めでなめらか</li>
                        </ul>
                    </div>
                </div>
                <!--ブドウ-->
                <div class="info_div">
                    <div class="fruit_photo">
                        <img class="photo" src="../img/grape.jpg" alt="ブドウ">
                    </div>
                    <div class="fruit_content content_2">
                        <h3 class="fruit_title">ブドウ</h3>
                        <h4 class="fruit_subtitle">効能</h4>
                        <ul class="content_ul">
                            <li class="content_li">眼精疲労に効果があるアントシアンを多く含む</li>
                            <li class="content_li">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li class="content_li">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <h4 class="fruit_subtitle">良いブドウの選び方</h4>
                        <ul class="content_ul">
                            <li class="content_li">軸がきれいな緑色をしている</li>
                            <li class="content_li">皮にブルーム(白い粉)がついている</li>
                            <li class="content_li">ハリがある</li>
                        </ul>
                    </div>
                </div>
                <!--イチゴ-->
                <div class="info_div">
                    <div class="fruit_photo">
                        <img class="photo" src="../img/strawberry.jpg" alt="イチゴ">
                    </div>
                    <div class="fruit_content content_3">
                        <h3 class="fruit_title">イチゴ</h3>
                        <h4 class="fruit_subtitle">効能</h4>
                        <ul class="content_ul">
                            <li class="content_li">豊富なビタミンCには美容効果がある</li>
                            <li class="content_li">貧血予防になる葉酸を含む</li>
                            <li class="content_li">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                        </ul>
                        <h4 class="fruit_subtitle">良いイチゴの選び方</h4>
                        <ul class="content_ul">
                            <li class="content_li">ヘタがピンとしている</li>
                            <li class="content_li">果実の先端まで赤い</li>
                            <li class="content_li">甘い香りがする</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!--work5 セレクトボタン-->
            <div class="select_part">
                <div class="button_area">
                    <div class="select_button button_1"></div>
                </div>
                <div class="button_area">
                    <div class="select_button button_2"></div>
                </div>
                <div class="button_area">
                    <div class="select_button button_3"></div>
                </div>
            </div>

            <!--work6 お問い合わせフォーム-->
            <h2 id="form_link" class="forward_title">お問い合わせ</h2>
            <form action="confirm.php" method="POST">
            <div class="contact_form">
                <!--お名前-->
                <table class="contact_table">
                    <tr class="form_tr">
                        <th class="contact_item">お名前</th>
                        <td class="contact_body">
                            <input type="text" name="name" class="name_box" required maxlength="30">
                            <p class="error_msg">
                                <?php echo $errors['name']; ?>
                            </p>
                        </td>
                    </tr>
                    <tr class="form_tr">
                        <th class="contact_item">ご年齢</th>
                        <td class="contact_body">
                            <select name="age" class="age_box" required>
                                <?php foreach($age_list as $key => $value){
                                    echo "<option value=$key>$value</option>";
                                }
                                ?>
                            </select>
                            <p class="error_msg">
                                <?php echo $errors['age']; ?>
                            </p>
                        </td>
                    </tr>
                    <tr class="form_tr">
                        <th class="contact_item">性別</th>
                        <td class="contact_body">
                            <label class="contact_gender">
                                <input type="radio" name="gender" value="1" required>男性
                            </label>
                            <label class="contact_gender">
                                <input type="radio" name="gender" value="2">女性
                            </label>
                            <p class="error_msg">
                                <?php echo $errors['gender'];?>
                            </p>
                        </td>
                    </tr>
                    <tr class="form_tr">
                        <th class="contact_item">お問い合わせ内容</th>
                        <td class="contact_body">
                            <textarea class="free_box" name="question" required maxlength="1000"></textarea>
                            <p class="error_msg">
                                <?php echo $errors['question']; ?>
                            </p>
                        </td>
                    </tr>
                    <tr class="form_tr">
                        <th class="contact_item">ご要望</th>
                        <td class="contact_body">
                            <textarea class="free_box" name="request" maxlength="1000"></textarea>
                            <p class="error_msg">
                                <?php echo $errors['request']; ?>
                            </p>
                        </td>
                    </tr>
                </table>
                <div class="check">
                    <input type="checkbox" name="display_flg" value='true'>
                    <label for="display_flg">問い合わせ内容を公開する</label>
                </div>
                <p class="confirm_text">
                    上記の内容でお間違いなければ、送信ボタンを押してください。
                </p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                </div>
            </form>
            </div>
        </main>
        <footer>
            <p class="footer_text">2022 ©️Carecon</p>
        </footer>
        <script src="./js/work.js"></script>
    </body>
</HTML>