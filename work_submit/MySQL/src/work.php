<?php
session_start();
$errors = $errors["name_error"]?? [];
$form = $_SESSION['form'] ?? [];
$show_errors = !empty($errors);
 ?>
                                 
<html>
<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <!----- ビューポート---------->
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
    <!-- グローバルナビ -->
    <div id="global_top">
        <div class="global_logo">
            <p class="company_name">株式会社LWF</p>
        </div>
        <div class="choice_global_nav">
            <ul class="link_collection">
                <li class="global_link">
                    <a href="#link1" class="global_li">果物のある生活</a>
                </li>
                <li class="global_link">
                    <a href="#link2" class="global_li">果物紹介</a>
                </li>
                <li class="global_link">
                    <a href="#link3" class="global_li">お問い合わせ</a>
                </li>
                <li class="global_link">
                    <a href="connect.php" class="global_li">お問い合わせ一覧</a>
                </li>
            </ul>
        </div>
    </div>
<!-- ハンバーガー -->
<div class="nav-drawer">
        <input id="nav-input" type="checkbox" class="nav-unshown">
        <label id="nav-open" for="nav-input">
            <span>
            </span>
        </label>
        <label class="nav-unshown" id="nav-close" for="nav-input"></label>
        <div id="nav-content">
            <ul class="link_collection">
                <li class="global_link"><a href="#link1" class="global_li">果物のある生活</a></li>
                <li class="global_link"><a href="#link2" class="global_li">果物紹介</a></li>
                <li class="global_link"><a href="#link3" class="global_li">お問い合わせ</a></li>
            </ul>
        </div>
    </div>
<!-- メインコンテンツ -->
<div id="main">
        <!--画像 -->
        <div class="top_area">
            <div class="text_box">
                <p class="toptext after">果物のある生活を</p>
            </div>
        </div>
         <!-- 健康・美容・贈品 -->
         <h2 id="link1" class="subtitle">果物のある生活</h2>
        <div class="content_1">
           <!--健康-->
           <div class="contentchild">
                <div class="child_kbz title_kbz kbz1">
                    <h2 class="circle_title circle_title1">健康</h2>
                </div>
                <div>
                    <div class="kbz_bun">
                        <h3 class="content_h3">健康的な生活の助けに</h3>
                        <div class="naiyoubun" class="visible_naiyou">
                            <p>いつの時代も、健康の悩みは尽きないものです。</p>
                            <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなか
                                リズムを守れないという方も多いのではないでしょうか。</p>
                            <p>そんなあなたにおススメしたいのが、食事に一品足す習慣です。</p>
                            <p>
                                認知機能を向上させる
                                <strong>プラム</strong>
                                、がんを抑える
                                <strong>柑橘系</strong>
                                胃腸の不快感を和らげる
                                <strong>キウイ</strong>
                                など挙げればきりがないほどです。
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contentchild">
                <div class="child_kbz title_kbz kbz2">
                    <h2 class="circle_title circle_title2">美容</h2>
                </div>
                <div>
                    <h3 class="content_h3">内側からキレイに</h3>
                    <div class="kbz_bun">
                        <div class="naiyoubun" class="visible_naiyou">
                            <p>果物には美容効果もあります。</p>
                            <p>
                                酸化はシミ・シワ・たるみの原因になりますが、
                                <strong>ぶどう</strong>
                                に含まれるアントシアンは体の酸化を防ぎます。
                            </p>
                            <p>
                                ビタミンCたっぷりの
                                <strong>柿</strong>
                                は、肌ツヤをよくするコラーゲンを作りやすくします。
                            </p>
                            <p>
                                知る人ぞ知る
                                <strong>カムカム</strong>
                                には、美白効果があるエラグ酸が含まれています。
                            </p>
                            <p>色々な果物を調べてみるのも楽しめるかもしれません</p>
                        </div>
                    </div>
                </div>
            </div>
              <!--贈品-->
              <div class="contentchild">
                <div class="child_kbz title_kbz kbz3">
                    <h2 class="circle_title circle_title3">贈品</h2>
                </div>
                <div>
                    <div class="kbz_bun">
                        <h3 class="content_h3">友達から大切な人まで</h3>
                        <div class="naiyoubun" class="visible_naiyou">
                            <p>最近果物を食べましたか？</p>
                            <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                            <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                            <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                            <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <h2 id="link2" class="subtitle">果物紹介</h2>
        <div class="gallery">
            <!--オレンジ-->
            <div class="slide_contents slide_content1 slide_active">
                <div class="all_photo">
                    <img class="photo" src="orange.jpg">
                </div>
                <div class="slide_content slide_content1">
                    <h3 class="content_title">オレンジ</h3>
                    <h4 class="content_sub">効能</h4>
                    <ul class="all_content">
                        <li class="slide_text">豊富なビタミンCには美容効果がある。</li>
                        <li class="slide_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                        <li class="slide_text">抗酸化作用のあるβカロテンを多く含み、がん予防がある</li>
                    </ul>
                    <h4 class="content_sub">良いオレンジの選び方</h4>
                    <ul class="all_content">
                        <li class="slide_text">濃いオレンジ色でツヤがある</li>
                        <li class="slide_text">持つと重量感がある</li>
                        <li class="slide_text">皮が薄めでなめらか</li>
                    </ul>
                </div>
            </div>
              <!--ぶどう-->
              <div class="slide_contents slide_content2">
                <div class="all_photo">
                    <img class="photo" src="grape.jpg">
                </div>
                <div class="slide_content slide_content2">
                    <h3 class="content_title">ブドウ</h3>
                    <h4 class="content_sub">効能</h4>
                    <ul class="all_content">
                        <li class="slide_text">眼精疲労に効果があるアントシアンを多く含む</li>
                        <li class="slide_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                        <li class="slide_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                    </ul>
                    <h4 class="content_sub">良いブドウの選び方</h4>
                    <ul class="all_content">
                        <li class="slide_text">輪がきれいな緑色をしている</li>
                        <li class="slide_text">皮にブルーム（白い粉）がついている</li>
                        <li class="slide_text">ハリがある</li>
                    </ul>
                </div>
            </div>
            <!--イチゴ-->
            <div class="slide_contents slide_content3">
                <div class="all_photo">
                    <img class="photo" src="strawberry.jpg">
                </div>
                <div class="slide_content slide_content3">
                    <h3 class="content_title">イチゴ</h3>
                    <h4 class="content_sub">効能</h4>
                    <ul class="all_content">
                        <li class="slide_text">豊富なビタミンCには美容効果がある。</li>
                        <li class="slide_text">貧血予防になる葉酸を含む</li>
                        <li class="slide_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                    </ul>
                    <h4 class="content_sub">良いイチゴの選び方</h4>
                    <ul class="all_content">
                        <li class="slide_text">ヘタがピンとしている</li>
                        <li class="slide_text">果実の先端まで赤い</li>
                        <li class="slide_text">甘い香りがする</li>
                    </ul>
                </div>
            </div>
        </div>
        <!--選択エリア-->
        <div class="select_area">
            <div class="choice_button">
                <button class="slide_button ora_col_button" data-index="0"
                    onclick="setupButtons('slide_content1')"></button>
            </div>
            <div class="choice_button">
                <button class="slide_button gra_col_button" data-index="1"
                    onclick="setupButtons('slide_content2')"></button>
            </div>
            <div class="choice_button">
                <button class="slide_button aka_col_button" data-index="2"
                    onclick="setupButtons('slide_content3')"></button>
            </div>
        </div>
         <!--フォーム-->
        <h2 id="link3" class="subtitle">お問い合わせ</h2>
        <div class="all">
        <form id="main_form" method="post" action="./confirm.php">
                <input type="hidden" name="_token" value="csrf_token_value">
                <div class="form_contents">
                    <!--名前-->
                    <div class="form_name">
                        <div class="form_name_green">
                            <strong class="form_name_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <input class="form_input" type="text" name="name" required maxlength="30">
                            <?php if (!empty($errors['name_error'])): ?>
                           <p class="error_msg"><?= htmlspecialchars($errors['name_error'], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!--年齢-->
                    <div class="form_name">
                    <div class="form_name_green">
                    <strong class="form_name_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <select class="form_select" type="select" name="age" required>
                       <?php
                    $ages = [
                    0 =>"20歳未満", 
                    1 =>"20~29歳",
                    2 =>"30~39歳",
                    3 =>"40~49歳",
                    4 =>"50~59歳",
                    5 =>"60~69歳",
                    6 =>"70歳以上"
                    ];
                    foreach ($ages as $key => $age) {
                       $selected = ($_SESSION["form"]["age"] == $key) ? "selected" : "";
                            echo "<option value=\"$key\"$selected>" .htmlspecialchars($age). "</option>";
                        }
                    ?>
                   </select>
                    </div>
                </div>
                    <!--性別-->
                    <div class="form_name">
                    <div class="form_name_green">
                    <strong class="form_name_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <div>
                            <input class="form_radio" id="radio1" type="radio" name="gender" value="1" required>
                            <label for="radio1">男性</label>
                            </div>
                            <div>
                                <input class="form_radio" id="radio2" type="radio" name="gender" value="2">
                                <label for="radio2">女性</label>
                            </div>
                            </div>
                        </div>
                    <!--問い合わせ-->
                    <div class="form_name">
                    <div class="form_name_green">
                    <strong class="form_name_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <textarea class="form_textarea" name="content" required maxlength="1000"></textarea>
                    </div>
                </div>
                <!--ご要望-->
                <div class="form_name">
                    <div class="form_name_green">
                        <strong class="form_name_text">ご要望</strong>
                    </div>
                    <div class="form_content">
                        <textarea class="form_textarea" name="request" maxlength="1000"></textarea>
                    </div>
                </div>
                    <!--公開/非公開-->
                    <div class="form_name" style="width: 100%; height: 50px; text-align: center;">
                        <div style="width: 500px; margin: 20px auto;">
                        <input type="hidden" name="display_flg" value="2"> 
                            <input style="transform: scale(1);" type="checkbox" name="display_flg" value="1">
                            <p style="font-family: Serif; display: inline;">問い合わせ内容を公開する</p>
                            <?php $display_flg = $_SESSION["hidden"]["display_flg"] ?? null; ?>
                    <p><?php if ($display_flg == 1) {
                        echo '<p style="font-family: serif; color: red; text-align: center;">公開する</p>';
                    } elseif ($display_flg == 2) {
                        echo '<p style="font-family: serif; color: red; text-align: center;">公開しない</p>';
                    } 
                    ?>
                        </div>
                    </div>
                </div>
                <p class="conform_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="sousin">
                    <input class="form_button" type="submit" value="送信">
                </div>
            </form>
            <footer>
                <p class="foter_text">2022 ©Carecon</p>
            </footer>
        </div>
        <script src="work.js"></script>
    </div>
</body>
</html>
