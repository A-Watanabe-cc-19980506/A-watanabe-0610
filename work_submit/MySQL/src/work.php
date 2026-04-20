<?php
    session_start();

    function h($str) {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
        }
    $form = $_SESSION['form'] ?? [];
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['form'], $_SESSION['errors']);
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
    <!-- ハンバーガー -->
    <div id="nav-drawer">
        <input id="nav-input" type="checkbox" class="nav-unshown">
        <label id="nav-open" for="nav-input"><span></span></label>
        <label class="nav-unshown" id="nav-close" for="nav-input"></label>
        <div id="nav-content">
        <ul class="link_collection">
            <li class="grobal_link"><a href="#lwf_link" class="grobal_anchor">果物のある生活</a></li>
            <li class="grobal_link"><a href="#introduction_link" class="grobal_anchor">果物紹介</a></li>
            <li class="grobal_link"><a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a></li>
            <li class="grobal_link"><a href="list.php" class="grobal_anchor">お問い合わせ一覧</a></li>
        </ul>
        </div>
    </div>
    <!-- 単元1 -->
    <nav id="global_nav">
        <div class="logo_div">
        <p class="company_name">株式会社LWF</p>  
        </div>
        <div class="inner_grobal_nav">  
        <ul class="link_collection">
            <li class="grobal_link"><a href="#lwf_link" class="grobal_anchor">果物のある生活</a></li>
            <li class="grobal_link"><a href="#introduction_link" class="grobal_anchor">果物紹介</a></li>
            <li class="grobal_link"><a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a></li>
            <li class="grobal_link"><a href="list.php" class="grobal_anchor">お問い合わせ一覧</a></li>
        </ul>
        </div>  
    </nav>
    <!-- 単元2 -->
    <div id="main"> 
        <!-- トップの画像とテキスト入るとこ -->
        <div class="top_area">
        <div class="text_box">
            <p class="top_text">果物のある生活を</p>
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
            <p class="content_text">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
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
                <p class="content_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                <p class="content_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                <p class="content_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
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
        <h2 id="introduction_link" class="sub_title">果物紹介</h2>
        <div class="gallery">
        <!-- オレンジ -->
        <div class="slider_div">
            <div class="photo_div">
            <img class="photo" src="orange.jpg" alt="オレンジ">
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
            <img class="photo" src="grape.jpg" alt="グレープ">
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
            <img class="photo" src="strawberry.jpg" alt="いちご" >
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
        <!-- お問い合わせハリボテ -->
        <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
        <div class="inquiry">
            <form id="main_form" action="confirm.php" method="post">
                <div class="form_contents">
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <input class="form_input" type="text" name="name" required maxlenght="30"
                                value="<?= h($form['name'] ?? '') ?>">
                            <?php
                            if(!empty($errors['name'])){
                                echo "<p class='error'>{$errors['name']}</p>";
                            };
                            ?>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">ご年齢</strong>
                        </div>
                        <div class="form_content" >
                            <select class="form_select" type="select" required name="age">
                                <?php
                                $ages = [
                                    1 => "20歳未満",
                                    2 => "20~29歳",
                                    3 => "30~39歳",
                                    4 => "40~49歳",
                                    5 => "50~59歳",
                                    6 => "60~60歳",
                                    7 => "70歳以上"
                                ];
                                foreach ($ages as $key => $value) {
                                    $selected = ($form['age'] ?? '') == $key ? 'selected' : '';
                                    echo "<option value='{$key}' {$selected}>{$value}</option>";
                                }
                                ?>
                                <?php
                                if(!empty($errors['age'])){
                                echo "<p class='error'>{$errors['age']}</p>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content" >
                            <div>
                                <input type="radio" name="gender" required value="1"
                                <?= ($form['gender'] ?? '') == '1' ? 'checked' : '' ?>>男性
                            </div>
                            <div>
                                <input class="form_radio" id="radio2" required type="radio" name="gender" value="2"
                                <?= ($form['gender'] ?? '') == '2' ? 'checked' : '' ?>>
                                <label for="radio2">女性</label>
                                <?php
                            if(!empty($errors['gender'])){
                                echo "<p class='error'>{$errors['gender']}</p>";
                            }
                            ?>
                            </div>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content">
                            <textarea class="form_textarea" name="content" required maxlength="1000"><?= h($form['content'] ?? '') ?></textarea>
                            <?php
                            if(!empty($errors['content'])){
                                echo "<p class='error'>{$errors['content']}</p>";
                            }
                            ?>
                        </div>
                    </div>
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="form_item_text">ご要望</strong>
                            </div>
                            <div class="form_content">
                                <textarea class="form_textarea" name="request" rows="3" maxlength="1000"><?php echo h($form['request'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
        <?php
        $selectedPublic = $_SESSION['display_flg'] ?? '0';
        ?>

        <div class="display_item">
            <input type="hidden" name="display_flg" value="0">
            <div class="display_content">
            <input class="checkbox" type="checkbox" name="display_flg" value="1" <?php echo ($selectedPublic == '1') ? 'checked' : ''; ?>>     
            <p class="display_text">問い合わせ内容を公開する</p>
            </div> 
        </div>

        </div>

                <div class=confirm_text>上記の内容でお間違いなければ、送信ボタンを押してください。</div>
                <div class="button_div">
                    <button type="submit">送信</button>
                </div>
            </form>
        </div>
        <footer>
            <p class="footer_text">2022 ©Carecon</p>
        </footer>
    </div>
    <script src="work.js"></script>
</body>
</html>