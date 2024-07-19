<?php
session_start();
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
unset($_SESSION['flash']);
$age_ranges = array(
    "1" => "20歳未満",
    "2" => "20歳〜29歳",
    "3" => "30歳〜39歳",
    "4" => "40歳〜49歳",
    "5" => "50歳〜59歳",
    "6" => "60歳〜69歳",
    "7" => "70歳以上"
);
?>
<html>
    <head>
        <link rel="stylesheet" href="index.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>株式会社LWF</title>
    </head>
    <body class="scroll">
        <header>
            <div class="pc_header">
                <div>
                    <p class="company_name"><b>株式会社LWF</b></p>
                </div>
                <nav class="pc_nav_position">
                    <ul class="pc_link_collection">
                        <li class="pc_link"><a href="#life_link" class="pc_link_design">果物のある生活</a></li>
                        <li class="pc_link"><a href="#introduction_link" class="pc_link_design">果物紹介</a></li>
                        <li class="pc_link"><a href="#inquiry_link" class="pc_link_design">お問い合わせ</a></li>
                        <li class="pc_link"><a href="question_list.php" class="pc_link_design">お問い合わせ一覧</a></li>
                    </ul>
                </nav>
            </div>
            <div class="hamburger">
                <span class="hamburger_line"></span>
                <span class="hamburger_line"></span>
                <span class="hamburger_line"></span>
            </div>
            <nav class="mobile_nav_position">
                <ul class="mobile_link_collection">
                    <li class="mobile_link"><a href="#life_link" class="mobile_link_design">果物のある生活</a></li>
                    <li class="mobile_link"><a href="#introduction_link" class="mobile_link_design">果物紹介</a></li>
                    <li class="mobile_link"><a href="#inquiry_link" class="mobile_link_design">お問い合わせ</a></li>
                    <li class="mobile_link"><a href="#inquiry_link" class="mobile_link_design">お問い合わせ一覧</a></li>
                </ul>
            </nav> 
        </header>
        <div>
            <div class="top_area">
                <div class="top_text_box">
                    <p class="top_text_design"><b>果物のある生活を</b></p>
                </div>
            </div>
            <h2 id="life_link" class="subtitle">果物のある生活</h2>
            <div class="life">
                <div class="box_design">
                    <div class="box_title_circle circle_color_health">
                        <h2 class="box_title box_title_health">健康</h2>
                    </div>
                    <h3>健康的な生活の助けに</h3>
                    <div class="box_text box_text_health">
                        <p>いつの時代も、健康の悩みは尽きないものです。</p>
                        <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p>認知機能を向上させる<b>プラム、</b>がんを抑える<b>柑橘類、</b>胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <div class="box_design box_margin_center">
                    <div class="box_title_circle circle_color_beauty">
                        <h2 class="box_title box_title_beauty">美容</h2>
                    </div>
                    <h3>内側からキレイに</h3>
                    <div class="box_text box_text_beauty">
                        <p>果物には美容効果もあります。</p>
                        <p>酸化はシミ・シワ・たるみの原因になりますが<b>、ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p>ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p>知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                        <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <div class="box_design">
                    <div class="box_title_circle circle_color_gift">
                        <h2 class="box_title box_title_gift">贈品</h2>
                    </div>
                    <h3>友達から大切な人まで</h3>
                    <div class="box_text box_text_gift">
                        <p>最近果物を食べましたか？</p>
                        <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
            <h2 id="introduction_link" class="subtitle">果物紹介</h2>
            <div class="introduction">
                <div id="button_orange" class="introduction_orange introduction_fruit select_button_effect active">
                    <div class="introduction_photo">
                        <img src="img/orange.jpg" class="introduction_photo_size">
                    </div>
                    <div class="introduction_bg_design introduction_font_design introduction_bg_orange">
                        <h3 class="introduction_title">オレンジ</h3>
                        <h4 class="introduction_subtitle">効能</h4>
                        <ul class="introduction_text">
                            <li class="introduction_text_design">豊富なビタミンCには美容効果がある</li>
                            <li class="introduction_text_design">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                            <li class="introduction_text_design">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                        </ul>
                        <h4 class="introduction_subtitle">良いオレンジの選び方</h4>
                        <ul class="introduction_text">
                            <li class="introduction_text_design">濃いオレンジ色でツヤがある</li>
                            <li class="introduction_text_design">持つと重量感がある</li>
                            <li class="introduction_text_design">皮が薄めでなめらか</li>
                        </ul>
                    </div>
                </div>
                <div id="button_grape" class="introduction_grape introduction_fruit select_button_effect">
                    <div class="introduction_photo">
                        <img src="img/grape.jpg" class="introduction_photo_size">
                    </div>
                    <div class="introduction_bg_design introduction_font_design introduction_bg_grape">
                        <h3 class="introduction_title">ブドウ</h3>
                        <h4 class="introduction_subtitle">効能</h4>
                        <ul class="introduction_text">
                            <li class="introduction_text_design">眼精疲労に効果があるアントシアンを多く含む</li>
                            <li class="introduction_text_design">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li class="introduction_text_design">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <h4 class="introduction_subtitle">良いブドウの選び方</h4>
                        <ul class="introduction_text">
                            <li class="introduction_text_design">軸がきれいな緑色をしている</li>
                            <li class="introduction_text_design">皮にブルーム(白い粉)がついている</li>
                            <li class="introduction_text_design">ハリがある</li>
                        </ul>
                    </div>
                </div>
                <div id="button_strawberry" class="introduction_strawberry introduction_fruit select_button_effect">
                    <div class="introduction_photo">
                        <img src="img/strawberry.jpg" class="introduction_photo_size">
                    </div>
                    <div class="introduction_bg_design introduction_font_design introduction_bg_strawberry">
                        <h3 class="introduction_title">イチゴ</h3>
                        <h4 class="introduction_subtitle">効能</h4>
                        <ul class="introduction_text">
                            <li class="introduction_text_design">豊富なビタミンCには美容効果がある</li>
                            <li class="introduction_text_design">貧血予防になる葉酸を含む</li>
                            <li class="introduction_text_design">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                        </ul>
                        <h4 class="introduction_subtitle">良いイチゴの選び方</h4>
                        <ul class="introduction_text">
                            <li class="introduction_text_design">ヘタがピンとしている</li>
                            <li class="introduction_text_design">果実の先端まで赤い</li>
                            <li class="introduction_text_design">甘い香りがする</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="select_area">
                <div class="select_button_cover">
                    <div class="select_button_design select_button_design_orange" data_target="button_orange"></div>
                </div>
                <div class="select_button_cover">
                    <div class="select_button_design select_button_design_grape" data_target="button_grape"></div>
                </div>
                <div class="select_button_cover">
                    <div class="select_button_design select_button_design_strawberry" data_target="button_strawberry"></div>
                </div>
            </div>
            <h2 id="inquiry_link" class="subtitle">お問い合わせ</h2>
            <form action="confirm.php" method="post">
                <div class="inquiry">
                    <div class="inquiry_box">
                        <table class="inquiry_table">
                            <tr>
                                <th class="inquiry_head inquiry_table_design"><label>お名前</label></th>
                                <td class="inquiry_table_design">
                                    <input type="text" class="text_range" name="username" maxlength="30" required>
                                    <br>
                                    <?php echo isset($flash['username']) ? '<span style="color: red;">' . $flash['username'] . '</span>' : ''; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="inquiry_head inquiry_table_design"><label>ご年齢</label></th>
                                <td class="inquiry_table_design">
                                    <select class="text_range" name="age" required>
                                        <?php
                                        foreach ($age_ranges as $key => $label) {
                                            echo "<option value=\"$key\">$label</option>";
                                        }
                                        ?>
                                    </select>
                                    <?php echo isset($flash['age']) ? '<br><span style="color: red;">' . $flash['age'] . '</span>' : ''; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="inquiry_head inquiry_table_design"><label>性別</label></th>
                                <td class="inquiry_table_design">
                                    <input type="radio" name="sex" id="man" value="1" required>
                                    <label for="man">男性</label><br>
                                    <input type="radio" name="sex" id="woman" value="2" required>
                                    <label for="woman">女性</label>
                                    <br>
                                    <?php echo isset($flash['sex']) ? '<span style="color: red;">' . $flash['sex'] . '</span>' : ''; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="inquiry_head inquiry_table_design"><label>お問い合わせ内容</label></th>
                                <td class="inquiry_table_design text_range">
                                    <textarea rows="4" class="text_range text_range_textarea" name="message" maxlength="1000" required></textarea>
                                    <br>
                                    <div class="flash_message_color">
                                        <?php echo isset($flash['message']) ? '<span style="color: red;">' . $flash['message'] . '</span>' : ''; ?>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th class="inquiry_head inquiry_table_design"><label>ご要望</label></th>
                                <td class="inquiry_table_design text_range">
                                    <textarea rows="4" class="text_range text_range_textarea" name="request" maxlength="1000"></textarea>
                                    <br>
                                    <?php echo isset($flash['request']) ? '<span style="color: red;">' . $flash['request'] . '</span>' : ''; ?>
                                </td>
                            </tr>
                        </table>
                        <div class="inquiry_check_box">
                            <input type="checkbox" name="display_flg" value="1">
                            問い合わせを公開する
                            <br>
                            <?php echo isset($flash['display_flg']) ? '<span style="color: red;">' . $flash['display_flg'] . '</span>' : ''; ?>
                        </div>
                        <p class="inquiry_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                        <div class="inquiry_button">
                            <button type="submit" class="inquiry_button_line">送信</button> 
                        </div>
                    </div>
                </div>
            </form>        
        </div>
        <footer class="footer_line">
            <p class="footer_text">2022 ©Carecon</p>
        </footer>
        <div class="overlay"></div>
        <script src="index.js"></script>
    </body>
</html>
