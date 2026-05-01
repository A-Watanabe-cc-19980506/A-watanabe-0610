<?php
session_start();
if(isset($_SESSION['error'])){
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if(isset($_SESSION['data'])){
    $data = $_SESSION['data'];
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="work.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    </head>
    <body>
        <nav id="global_nav">
            <div class="logo_div">
                <p class="company_name font_set">株式会社LWF</p>
            </div>
            <div class="inner_global_nav">
                <ul class="link_collection">
                    <li class="global_link">
                        <a href="#lwf_link" class="global_anchor font_set">果物のある生活</a>
                    </li>
                    <li class="global_link">
                        <a href="#introduction_link" class="global_anchor font_set">果物紹介</a>
                    </li>
                    <li class="global_link">
                        <a href="#inquiry_link" class="global_anchor font_set">お問い合わせ</a>
                    </li>
                </ul>
            </div>
        </nav>
        <div id="nav-drawer">
            <input id="nav-input" type="checkbox" class="nav-unshown">
            <label id="nav-open" for="nav-input">
                <span></span>
            </label>
            <label class="nav-unshown" id="nav-close" for="nav-input"></label>
            <div id="nav-content">
                <ul class="link_collection">
                    <li class="global_link">
                        <a href="#lwf_link" class="global_anchor font_set" for="nav-input">果物のある生活</a>
                    </li>
                    <li class="global_link">
                        <a href="#introduction_link" class="global_anchor font_set">果物紹介</a>
                    </li>
                    <li class="global_link">
                        <a href="#inquiry_link" class="global_anchor font_set">お問い合わせ</a>
                    </li>
                </ul>
            </div>
        </div>
        <div id="main">
            <div class="top_area">
                <div class="text_box">
                    <p class="top_text font_set">果物のある生活を</p>
                </div>
            </div>
            <h2 id="lwf_link" class="sub_title font_set">果物のある生活</h2>
            <div class="content_1">
                <div class="content_child">
                    <div class="title_bg bg_color_1">
                        <h2 class="circle_title1 font_set">健康</h2>
                    </div>
                    <div>
                        <div class="explain_area">
                            <h3 class="content_h3 font_set">健康的な生活の助けに</h3>
                            <p class="content_text font_set">いつの時代も、健康の悩みは尽きないものです。</p>
                            <p class="content_text font_set">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                            <p class="content_text font_set">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                            <p class="content_text font_set">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
                        </div>
                    </div>
                </div>
                <div class="content_child">
                    <div class="title_bg bg_color_2">
                        <h2 class="circle_title2 font_set">美容</h2>
                    </div>
                    <div>
                        <div class="explain_area">
                            <h3 class="content_h3 font_set">内側からキレイに</h3>
                            <p class="content_text font_set">果物には美容効果もあります。</p>
                            <p class="content_text font_set">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                            <p class="content_text font_set">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                            <p class="content_text font_set">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                            <p class="content_text font_set">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                        </div>
                    </div>
                </div>
                <div class="content_child">
                    <div class="title_bg bg_color_3">
                        <h2 class="circle_title3 font_set">贈品</h2>
                    </div>
                    <div>
                        <div class="explain_area">
                            <h3 class="content_h3 font_set">友達から大切な人まで</h3>
                            <p class="content_text font_set">最近果物を食べましたか？</p>
                            <p class="content_text font_set">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                            <p class="content_text font_set">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                            <p class="content_text font_set">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                            <p class="content_text font_set">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                        </div>
                    </div>
                </div>
            </div>
            <h2 id="introduction_link" class="sub_title font_set">果物紹介</h2>
            <div class="gallery">
                <div class="slider_div">
                    <div class="photo_div">
                        <img class="photo" src="img/orange.jpg" alt="orange">
                    </div>
                    <div class="slider_content slider_content_1">
                        <h3 class="content_title font_set">オレンジ</h3>
                        <h4 class="content_subtitle font_set">効能</h4>
                        <ul class="content_ul">
                            <li class="slider_text font_set">豊富なビタミンCには美容効果がある</li>
                            <li class="slider_text font_set">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                            <li class="slider_text font_set">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                        </ul>
                        <h4 class="content_subtitle font_set">良いオレンジの選び方</h4>
                        <ul class="content_ul">
                            <li class="slider_text font_set">濃いオレンジ色でツヤがある</li>
                            <li class="slider_text font_set">持つと重量感がある</li>
                            <li class="slider_text font_set">皮が薄めでなめらか</li>
                        </ul>
                    </div>
                </div>
                <div class="slider_div slider_div_hide">
                    <div class="photo_div">
                        <img class="photo" src="img/grape.jpg" alt="grape">
                    </div>
                    <div class="slider_content slider_content_2">
                        <h3 class="content_title font_set">ブドウ</h3>
                        <h4 class="content_subtitle font_set">効能</h4>
                        <ul class="content_ul">
                            <li class="slider_text font_set">眼精疲労に効果があるアントシアンを多く含む</li>
                            <li class="slider_text font_set">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li class="slider_text font_set">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <h4 class="content_subtitle font_set">良いブドウの選び方</h4>
                        <ul class="content_ul">
                            <li class="slider_text font_set">軸がきれいな緑色をしている</li>
                            <li class="slider_text font_set">皮にブルーム(白い粉)がついている</li>
                            <li class="slider_text font_set">ハリがある</li>
                        </ul>
                    </div>
                </div>
                <div class="slider_div slider_div_hide">
                    <div class="photo_div">
                        <img class="photo" src="img/strawberry.jpg" alt="strawberry">
                    </div>
                    <div class="slider_content slider_content_3">
                        <h3 class="content_title font_set">イチゴ</h3>
                        <h4 class="content_subtitle font_set">効能</h4>
                        <ul class="content_ul">
                            <li class="slider_text font_set">豊富なビタミンCには美容効果がある</li>
                            <li class="slider_text font_set">貧血予防になる葉酸を含む</li>
                            <li class="slider_text font_set">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                        </ul>
                        <h4 class="content_subtitle font_set">良いイチゴの選び方</h4>
                        <ul class="content_ul">
                            <li class="slider_text font_set">ヘタがピンとしている</li>
                            <li class="slider_text font_set">果実の先端まで赤い</li>
                            <li class="slider_text font_set">甘い香りがする</li>
                        </ul>
                    </div>
                </div>
            </div>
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
            <h2 id="inquiry_link" class="sub_title font_set">お問い合わせ</h2>
            <div class="inquiry">
                <form id="main_form" action="confirm.php" method="post">
                    <div>
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="font_set">お名前</strong>
                            </div>
                            <div class="form_content">
                                <input class="form" type="text" name="name" value="<?php if(isset($data['name'])){echo $data['name'];}else{echo "";} ?>" required maxlength="30">
                                <?php if(isset($error['name'])): ?>
                                <p class="error_msg"><?= $error['name'] ?></p>
                                <?php else: ?>
                                <p class="form_text">例)山田 太郎</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="font_set">ご年齢</strong>
                            </div>
                            <div class="form_content">
                                <select class="form" type="select" name="age" required>
                                    <?php
                                    $AgeArray = [
                                        '1' => '20歳未満',
                                        '2' => '20~29歳',
                                        '3' => '30~39歳',
                                        '4' => '40~49歳',
                                        '5' => '50~59歳',
                                        '6' => '60~69歳',
                                        '7' => '70歳以上',
                                    ];
                                    ?>
                                    <?php foreach($AgeArray as $key => $age): ?>
                                    <option value="<?= $key ?>" <?php if(isset($data['age']) and $data['age'] == $key){echo 'selected';}else{echo '';} ?>><?= $age ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if(isset($error['age'])): ?>
                                <p class="error_msg"><?= $error['age'] ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="font_set">性別</strong>
                            </div>
                            <div class="form_content">
                                <?php
                                $GenderArray = [
                                    '1' => '男性',
                                    '2' => '女性',
                                ];
                                ?>
                                <?php foreach($GenderArray as $key => $gender): ?>
                                <div>
                                    <input id="radio<?= $key ?>" type="radio" name="gender" value="<?= $key ?>" <?php if(isset($data['gender']) and $data['gender'] == $key){echo 'checked';}else{echo '';} ?> required>
                                    <label for="radio<?= $key ?>"><?= $gender ?></label>
                                </div>
                                <?php endforeach; ?>
                                <?php if(isset($error['gender'])): ?>
                                <p class="error_msg"><?= $error['gender'] ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="font_set">お問い合わせ内容</strong>
                            </div>
                            <div class="form_content">
                                <textarea class="form_textarea" name="content" required maxlength="1000"><?php if(isset($data['content'])){echo $data['content'];}else{echo "";} ?></textarea>
                                <?php if(isset($error['content'])): ?>
                                <p class="error_msg"><?= $error['content'] ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <p class="confirm_text font_set">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <div class="button_div">
                        <input class="form_button" type="submit" value="送信">
                    </div>
                </form>
            </div>
            <footer>
                <p class="footer_text font_set">2022 ©Carecon</p>
            </footer>
        </div>
        <script src="work.js"></script>
    </body>
</html>