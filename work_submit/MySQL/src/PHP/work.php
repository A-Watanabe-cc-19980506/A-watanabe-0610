<?php 
session_start(); //セッションスタート
$original = $_SESSION['original']; //セッション変数インプット内容取得
$flash = $_SESSION["flash"]; //セッション変数エラーメッセージ内容取得
?>

<html>

<head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="../CSS/work.css">
    <!----- ビューポート---------->
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <!-- グローバルナビ -->
    <nav id="global_nav">
        <div class="logo_div">
            <p class="company_name">株式会社LWF</p>
        </div>
        <div class="inner_grobal_nav">
            <ul class="link_collection">
                <li class="grobal_link"><a href="#lwf_link" class="grobal_anchor">果物のある生活</a></li>
                <li class="grobal_link"><a href="#introduction_link" class="grobal_anchor">果物紹介</a></li>
                <li class="grobal_link"><a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a></li>
                <li class="grobal_link"><a href="question_list.php" class="grobal_anchor">お問い合わせ一覧</a></li>
            </ul>
        </div>
    </nav>

    <!-- ハンバーガー -->
    <div id="nav-drawer">
        <input id="nav-input" type="checkbox" class="nav-unshown">
        <label id="nav-open" for="nav-input"><span></span></label>
        <label id="nav-close" for="nav-input"></label>
        <div id="nav-content">
            <ul class="link_collection">
                <li class="grobal_link"><a href="#lwf_link" class="grobal_anchor">果物のある生活</a></li>
                <li class="grobal_link"><a href="#introduction_link" class="grobal_anchor">果物紹介</a></li>
                <li class="grobal_link"><a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a></li>
            </ul>
        </div>
    </div>

    <!-- メインコンテンツ -->
    <div id="main">
        <!-- トップの画像とテキスト -->
        <div class="top_area">
            <div class="text_box">
                <p class="top_text top_text_before">果物のある生活を</p>
            </div>
        </div>

        <!-- 健康・美容・贈品のセクション -->
        <h2 id="lwf_link" class="sub_title">果物のある生活</h2>
        <div class="content_1">
            <!-- 健康 -->
            <div class="content_child">
                <div class="title_bg">
                    <h2 class="circle_title">健康</h2>
                </div>
                <div>
                    <div class="explain_area">
                        <h3 class="content_h3">健康的な生活の助けに</h3>
                        <p class="content_text">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="content_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p class="content_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="content_text">認知機能を向上させる<span class="bold_text">プラム</span>、がんを抑える<span
                                class="bold_text">柑橘類</span>、胃腸の不快感を和らげる<span
                                class="bold_text">キウイ</span>など挙げればきりがないほどです。</p>
                    </div>
                </div>
            </div>
            <!-- 美容 -->
            <div class="content_child">
                <div class="title_bg">
                    <h2 class="circle_title">美容</h2>
                </div>
                <div>
                    <h3 class="content_h3">内側からキレイに</h3>
                    <div class="explain_area">
                        <p class="content_text">果物には美容効果もあります。</p>
                        <p class="content_text">酸化はシミ・シワ・たるみの原因になりますが、<span
                                class="bold_text">ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="content_text">ビタミンCたっぷりの<span class="bold_text">柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p class="content_text">知る人ぞ知る<span class="bold_text">カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
                        <p class="content_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
            </div>
            <!-- 贈品 -->
            <div class="content_child">
                <div class="title_bg">
                    <h2 class="circle_title">贈品</h2>
                </div>
                <div>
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

        <!-- 健康・美容・贈品のセクション -->
        <h2 id="introduction_link" class="sub_title">果物紹介</h3>
            <!-- ギャラリーここから-->
            <div class="gallery">
                <!-- オレンジ -->
                <div class="slider_div">
                    <div class="photo_div">
                        <img class="photo" src="../img/orange.jpg">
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

                <!-- ブドウ -->
                <div class="slider_div slider_div_hide">
                    <div class="photo_div">
                        <img class="photo" src="../img/grape.jpg">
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

                <!-- いちご -->
                <div class="slider_div slider_div_hide">
                    <div class="photo_div">
                        <img class="photo" src="../img/strawberry.jpg">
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
            <!-- ギャラリーここまで -->

            <!-- ギャラリー選択エリア -->
            <div class="select_area">
                <div class="button_cover">
                    <div class="select_button select_1"></div>
                </div>
                <div class="button_cover">
                    <div class="select_button select_2"></div>
                </div>
                <div class="button_cover">
                    <div class="select_button select_3"></div>
                </div>
            </div>

            <!-- お問い合わせ -->
            <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
                <div class="inquiry">
                    <form id="main_form" action="confirm.php" method="POST">
                        <div class="form_contents">
                            <!-- 名前 -->
                            <div class="form_row">
                                <div class="form_item">
                                    <span class="form_item_text bold_text">お名前</span>
                                </div>
                                <div class="form_content">
                                    <input class="form_input" type="text" name="name" maxlength="30" required value="<?php
                                    echo isset($original['name']) ? $original['name'] : null;
                                    ?>">
                                    <span class="error_msg"><?php echo $flash["name_error_session"];?></span>
                                </div>
                            </div>

                            <!-- 年齢 -->
                            <div class="form_row">
                                <div class="form_item">
                                    <span class="form_item_text bold_text">ご年齢</span>
                                </div>
                                <div class="form_content">
                                    <select class="form_select" name="age" required>
                                        <?php
                                        $ages = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"];
                                        if (isset($original['age'])) {
                                            for ($i = 0; $i < count($ages); $i++) {
                                                $numForAges = $i + 1;
                                                if($original['age'] == $numForAges){
                                                    echo "<option value= $numForAges selected>$ages[$i]</option>";
                                                } else {
                                                    echo "<option value= $numForAges>$ages[$i]</option>";
                                                }
                                            }
                                        } else {
                                            for ($i = 0; $i < count($ages); $i++) {
                                                $numForAges = $i + 1;
                                                echo "<option value= $numForAges>$ages[$i]</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <span class="error_msg"><?php 
                                    echo $flash['age_error_session']; ?>
                                    </span>
                                </div>
                            </div>

                            <!-- 性別 -->
                            <div class="form_row">
                                <div class="form_item">
                                    <span class="form_item_text bold_text">性別</span>
                                </div>
                                <div class="form_content">
                                    <div>
                                        <input class="form_radio" id="radio1" type="radio" name="gender" value="1" required <?php
                                        if($original['gender'] == "1"){
                                            echo "checked";
                                        }
                                        ?>><label
                                            for="radio1">男性</label>
                                    </div>
                                    <div>
                                        <input class="form_radio" id="radio2" type="radio" name="gender" value="2" <?php
                                        if($original['gender'] == "2"){
                                            echo "checked";
                                        }
                                        ?>><label
                                            for="radio2">女性</label>
                                    </div>
                                    <span class="error_msg"><?php 
                                    echo $flash['gender_error_session']; 
                                    ?></span>

                                </div>
                            </div>

                            <!-- 問い合わせ -->
                            <div class="form_row">
                                <div class="form_item">
                                    <span class="form_item_text bold_text">お問い合わせ内容</span>
                                </div>
                                <div class="form_content">
                                    <textarea class="form_textarea" name="content" maxlength="1000" required><?php 
                                    echo isset($original['content']) ? $original['content'] : null;
                                    ?></textarea>
                                    <span class="error_msg">
                                        <?php echo $flash['content_error_session']; ?>
                                    </span>
                                </div>
                            </div>

                            <!-- ご要望 -->
                            <div class="form_row form_last_row">
                                <div class="form_item">
                                    <span class="form_item_text bold_text">ご要望</span>
                                </div>
                                <div class="form_content">
                                    <textarea class="form_textarea" name="request" maxlength="1000"><?php 
                                    echo isset($original['request']) ? $original['request'] : null;
                                    ?></textarea>
                                </div>
                            </div>

                            <!-- 公開/非公開 -->
                            <div class="form_checkbox_div">
                                <input type="checkbox" name ="display_flg" value = "1"
                                <?php
                                echo isset($original['display_flg']) ? 'checked': null;
                                ?>>
                                <p class = "form_checkbox_label">問い合わせ内容を公開する</p>
                            </div>
                        </div>
                        
                        <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                        <div class="button_div">
                            <input class="form_button" type="submit" value="送信">
                        </div>
                    </form>
                </div>

                <!-- フッター -->
                <footer>
                    <p class="footer_text">2022 ©Carecon</p>
                </footer>
    </div>

    <!-- JavaScript -->
    <script src="../JS/work.js"></script>

</body>

</html>

<?php
//更新時に入力内容とエラーメッセージを削除
$_SESSION = []; //セッション変数に空の配列代入
session_unset(); //セッション変数をすべて空にする（念押し）
?>
