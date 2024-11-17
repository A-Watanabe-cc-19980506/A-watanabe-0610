<?php session_start(); ?>

<html>
    <head>
        <meta charset="utf-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="./work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
    <!--グローバルナビ-->
        <nav id="grobal_navi">
            <div class="company_logo">
                <p class="company_name">株式会社LWF</p>
            </div>
            <div class="grobal_navi_link">
                <ul class="link_list">
                    <li class="page_link">
                        <a href="#page_link_1" class="grobal_anchor">果実のある生活</a>
                    </li>
                    <li class="page_link">
                        <a href="#page_link_2" class="grobal_anchor">果物紹介</a>
                    </li>
                    <li class="page_link">
                        <a href="#page_link_3" class="grobal_anchor">お問い合わせ</a>
                    </li>
                    <li class="page_link">
                        <a href="./view_inquiry.php" class="grobal_anchor">お問い合わせ一覧</a>
                    </li>
                </ul>
            </div>
        </nav>

    <!--ハンバーガーメニュー-->
    <div class="nav_drawer">
          
        <!-- ハンバーガーメニューの表示・非表示を切り替えるチェックボックス -->
        <input id="drawer_input" class="drawer_hidden" type="checkbox">
    
        <!-- ハンバーガーアイコン -->
        <label for="drawer_input" class="drawer_open"><span></span></label>
    
        <!-- メニュー外を押すとメニュー閉じる -->
        <label class="drawer_hidden" id="drawer_close" for="drawer_input"></label>

        <!-- メニュー -->
        <div class="nav_content">
            <ul class="link_list">
                <li class="page_link">
                    <a href="#page_link_1" class="grobal_anchor">果実のある生活</a>
                </li>
                <li class="page_link">
                    <a href="#page_link_2" class="grobal_anchor">果物紹介</a>
                </li>
                <li class="page_link">
                    <a href="#page_link_3" class="grobal_anchor">お問い合わせ</a>
                </li>
            </ul>
        </div>
    
      </div>

    <!--メイン-->
        <div id="main">
    <!--トップ画像-->    
            <div class="top_page_face">
                <div class="top_text_box">
                    <p class="top_text">果物のある生活を</p>
                </div>
            </div>

    <!--メニュー：果物のある生活-->   
            <div class="sub_section">
                <h2 id="page_link_1" class="sub_title">果物のある生活</h2>
                <div class="content_1">
                <!--健康-->
                <div class="inner_content_1">
                    <div class="contents_title_circle circle_color_1">
                        <h2 class="contents_title_text">健康</h2>
                    </div>
                    <div class="explain_area">
                        <h3 class="content_h3">健康的な生活の助けに</h3>
                        <p class="content_text">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="content_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p class="content_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="content_text">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <!--美容-->
                <div class="inner_content_1">
                    <div class="contents_title_circle circle_color_2">
                        <h2 class="contents_title_text">美容</h2>
                    </div>
                    <div class="explain_area">
                        <h3 class="content_h3">内側からキレイに</h3>
                        <p class="content_text">果物には美容効果もあります。</p>
                        <p class="content_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="content_text">ビタミン<strong>C</strong>たっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p class="content_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                        <p class="content_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <!--贈答-->
                <div class="inner_content_1">
                    <div class="contents_title_circle circle_color_3">
                        <h2 class="contents_title_text">贈答</h2>
                    </div>
                    <div class="explain_area">
                        <h3 class="content_h3">友達から大切な人まで</h3>
                        <p class="content_text">最近果物を食べましたか？</p>
                        <p class="content_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="content_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="content_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="content_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
                </div>
            </div>

    <!--メニュー：果物紹介-->   
            <div class="sub_section">
                <h2 id="page_link_2" class="sub_title">果物紹介</h2>
                <diV class="content_2">
                    <!--オレンジ-->
                    <div id="slider_orange" class="slider_div">
                        <div class="slider_img">
                            <img class="fruit_photo" src="./img/orange.jpg">
                        </div>
                        <div class="slider_fruit_explain fruit_explain_1">
                            <h3 class="fruit_h3">オレンジ</h3>
                            <h4 class="fruit_h4">効能</h4>
                            <ul class="fruit_ul">
                                <li class="slider_text">豊富なビタミンCには美容効果がある</li>
                                <li class="slider_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                                <li class="slider_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                            </ul>
                            <h4 class="fruit_h4">良いオレンジの選び方</h4>
                            <ul class="fruit_ul">
                                <li class="slider_text">濃いオレンジ色でツヤがある</li>
                                <li class="slider_text">持つと重量感がある</li>
                                <li class="slider_text">皮が薄めでなめらか</li>
                            </ul>
                        </div>
                    </div>

                    <!--ブドウ-->
                    <div id="slider_grape" class="slider_div slider_div_hide">
                        <div class="slider_img">
                            <img class="fruit_photo" src="./img/grape.jpg">
                        </div>
                        <div class="slider_fruit_explain fruit_explain_2">
                            <h3 class="fruit_h3">ブドウ</h3>
                            <h4 class="fruit_h4">効能</h4>
                            <ul class="fruit_ul">
                                <li class="slider_text">眼精疲労に効果があるアントシアンを多く含む</li>
                                <li class="slider_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                                <li class="slider_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                            </ul>
                            <h4 class="fruit_h4">良いブドウの選び方</h4>
                            <ul class="fruit_ul">
                                <li class="slider_text">軸がきれいな緑色をしている</li>
                                <li class="slider_text">皮にブルーム(白い粉)がついている</li>
                                <li class="slider_text">ハリがある</li>
                            </ul>
                        </div>
                    </div>

                    <!--イチゴ-->
                    <div id="slider_strawberry" class="slider_div slider_div_hide">
                        <div class="slider_img">
                            <img class="fruit_photo" src="./img/strawberry.jpg">
                        </div>
                        <div class="slider_fruit_explain fruit_explain_3">
                            <h3 class="fruit_h3">イチゴ</h3>
                            <h4 class="fruit_h4">効能</h4>
                            <ul class="fruit_ul">
                                <li class="slider_text">豊富なビタミンCには美容効果がある</li>
                                <li class="slider_text">貧血予防になる葉酸を含む</li>
                                <li class="slider_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                            </ul>
                            <h4 class="fruit_h4">良いイチゴの選び方</h4>
                            <ul class="fruit_ul">
                                <li class="slider_text">ヘタがピンとしている</li>
                                <li class="slider_text">果実の先端まで赤い</li>
                                <li class="slider_text">甘い香りがする</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!--ギャラリー選択ボタン-->
                <div class="select_area">
                    <div class="button_cover">
                        <div id ="button_1" class="select_button"></div>
                    </div>
                    <div class="button_cover">
                        <div id ="button_2" class="select_button"></div>
                    </div>
                    <div class="button_cover">
                        <div id ="button_3" class="select_button"></div>
                    </div>
                </div>
            </div>

    <!--メニュー：お問い合わせ-->   
            <div class="sub_section">
                <h2 id="page_link_3" class="sub_title">お問い合わせ</h2>
                <div class="inquiry">

                    <form id="main_form" method="POST" action="./validate.php"> <!--フォーム確認送信-->

                    <!--問い合わせフォーム-->
                        <div class="form_contents">
                        <!--お名前-->
                            <div class="form_row">
                                <div class="form_item">
                                    <strong class="form_item_text">お名前</strong>
                                </div>
                                <div class="form_content">
                                    <input class="form_input_name" type="text" name="name" required maxlength="30">
                                    <!--<p class="form_name_example">例)山田 太郎</p>   PHP実装時にコメントアウト-->
                                    <?php if (!empty($_SESSION['nameError'])): ?>
                                        <p class="error_message"><?php echo $_SESSION['nameError']; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <!--ご年齢-->
                            <div class="form_row">
                                <div class="form_item">
                                    <strong class="form_item_text">ご年齢</strong>
                                </div>
                                <div class="form_content">
                                    <select class="form_select_age" type="select" name="age" required>
                                        <!--繰り返し処理で実装-->
                                        <?php
                                            $ageLabel = array (
                                                    "20歳未満" => 1,
                                                    "20~29歳" => 2,
                                                    "30~39歳" => 3,
                                                    "40~49歳" => 4,
                                                    "50~59歳" => 5,
                                                    "60~69歳" => 6,
                                                    "70歳以上" => 7
                                            );
                                            foreach ( $ageLabel as  $label => $value ) :
                                         ?>
                                        <?php echo '<option value="', $value, '">', $label, '</option>'; ?>
                                        <?  endforeach; ?>
                                        ?>
                                    </select>
                                    <?php if (!empty($_SESSION['ageError'])): ?>
                                         <p class="error_message"><?php echo $_SESSION['ageError']; ?></p>
                                     <?php endif; ?>
                                </div>
                            </div>
                        <!--性別-->
                            <div class="form_row">
                                <div class="form_item">
                                  <strong class="form_item_text">性別</strong>
                                </div>
                                <div class="form_content">
                                    <div>
                                        <input class="form_radio_gender" id="radio1" type="radio" name="gender" value="1" required>
                                        <label for="radio1">男性</label>
                                    </div>
                                    <div>
                                        <input class="form_radio_gender" id="radio2" type="radio" name="gender" value="2" required>
                                        <label for="radio2">女性</label>
                                    </div>
                                    <?php if (!empty($_SESSION['genderError'])): ?>
                                        <p class="error_message"><?php echo $_SESSION['genderError']; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <!-- 問い合わせ -->
                            <div class="form_row">
                                <div class="form_item">
                                    <strong class="form_item_text">お問い合わせ内容</strong>
                                </div>
                                <div class="form_content">
                                    <textarea class="form_textarea_free" name="content" required maxlength="1000"></textarea>
                                    <?php if (!empty($_SESSION['contentError'])): ?>
                                        <p class="error_message"><?php echo $_SESSION['contentError']; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- ご要望 -->
                        <div class="form_row">
                                <div class="form_item">
                                    <strong class="form_item_text">ご要望</strong>
                                </div>
                                <div class="form_content">
                                    <textarea class="form_textarea_free" name="request" required maxlength="1000"></textarea>
                                    <?php if (!empty($_SESSION['requestError'])): ?>
                                        <p class="error_message"><?php echo $_SESSION['requestError']; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!--公開非公開-->
                        <div class="check_publish">
                            <div class="checkbox">
                                <input style="transform:scale(1);" type="checkbox" name="display_flg" value="1">     
                                <p class="checkbox_message">問い合わせ内容を公開する</p>
                            </div> 
                        </div>
                        <!--送信ボタン-->
                        <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                        <div class="button_form_confirm">
                            <input class="form_button" type="submit" value="送信"> 
                        </div>
                        <?php
                            if (!empty($_SESSION['nameError']) || !empty($_SESSION['ageError']) || !empty($_SESSION['genderError']) || !empty($_SESSION['contentError']) || !empty($_SESSION['requestError'])) {
                              session_unset(); // 再送信時にエラーメッセージをクリア
                            }
                        ?>
                    </form>
                </div>
                
            </div>
    
    <!--フッター-->
            <footer>
                <p class="footer_text">2022 ©Carecon</p>
            </footer>

        <script src="./work.js"></script>
    </body>
</html>
