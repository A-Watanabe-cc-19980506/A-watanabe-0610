<?php
    session_start();
    $token = uniqid('', true);
    $_SESSION['token'] = $token;

    $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);
?>

<html>
    <head>
        <title>株式会社LWF</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0" >
        <link rel="stylesheet" href="index.css">
    </head>
    <body>
        <div id="main_menu">
            <div id="company">
                <h1>株式会社LWF</h1>
                <!--ハンバーガーメニュー部分-->
                <div class="overlay" id="js-overlay"></div>
                <div id="hamburger_menu">
                    <button id="hamburger_button">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
                <nav class="p-header_nav p-nav" id="js-nav">
                    <ul id="p-nav_list">
                        <li>
                            <a href="#life_with_fruits" class="title_link">果物のある生活</a>
                        </li>
                        <li>
                            <a href="#fruits_introduction" class="title_link">果物紹介</a>
                        </li>
                        <li>
                            <a href="#contacts" class="title_link">お問い合わせ</a>
                        </li>
                        <li>
                            <a href="./question_list.php" class="title_link">お問い合わせ一覧</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <div id="main">
            <img src="./img/main.jpg" id="main_img">
            <h2 id="contents_in_img">果物のある生活を</h2>        
        </div>
        <div id="life_with_fruits">
            <h2 class="title">果物のある生活</h2>
            <div id="lwf_flex">
                <div class="lwf_border">
                    <div class="lwf_block">
                        <div class="orange circle">
                            <h2 id="health_title">健康</h2>
                        </div>
                        <h3>健康的な生活の助けに</h3>
                        <div class="lwf_content" id="content_fadein_1">
                            <p>いつの時代も、健康の悩みは尽きないものです</p>
                            <p>食事、運動、睡眠など気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                            <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                            <p>認知機能を向上させる<span class="content_bold">プラム</span>、がんを抑える<span class="content_bold">柑橘類</span>、胃腸の不快感を和らげる<span class="content_bold">キウイ</span>など挙げればきりがないほどです。</p>
                        </div>
                    </div>
                </div>
                <div class="lwf_border">
                    <div class="lwf_block">
                        <div class="pink circle">
                            <h2 id="beauty_title">美容</h2>
                        </div>
                        <h3>内側からキレイに</h3>
                        <div class="lwf_content" id="content_fadein_2">  
                            <p>果物には美容効果もあります。</p>
                            <p>酸化はシミ・シワ・たるみの原因になりますが、<span class="content_bold">ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                            <p>ビタミンCたっぷりの<span class="content_bold">柿</span>は、肌つやをよくするコラーゲンを作りやすくします。</p>
                            <p>知る人ぞ知る<span class="content_bold">カムカム</span>には美容効果があるエラグ酸が含まれています。</p>
                            <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                        </div>
                    </div>
                </div>
                <div class="lwf_border">
                    <div class="lwf_block">
                        <div class="green circle">
                            <h2 id="present_title">贈品</h2>
                        </div>
                        <h3>友達から大切な人間まで</h3>
                        <div class="lwf_content" id="content_fadein_3">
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
        <div id="fruits_introduction">
            <h2 class="title">果物紹介</h2>
            <div id="introduction_master">
                <div class="introduction_div">
                    <div id="orange_div" class="fruits_div orange2 float">
                        <img src="./img/orange.jpg" class="introduction_img">
                        <div class="introduction_content">
                            <h1 class="content_white_magirn">オレンジ</h1>
                            <h2 class="content_white_magirn">効能</h2>
                            <p class="content_white_magirn">豊富なビタミンCには美容効果がある</p>
                            <p class="content_white_magirn">ビタミンの一種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝をよくする</p>
                            <p class="content_white_magirn">抗酸化作用のあるβカロチンを多く含み、がん予防効果がある</p>
                            <h2 class="content_white_magirn">良いオレンジの選び方</h2>
                            <p class="content_white_magirn">濃いオレンジでツヤがある</p>
                            <p class="content_white_magirn">持つと重量感がある</p>
                            <p class="content_white_magirn">皮が薄めでなめらか</p>
                        </div>
                    </div>
                </div>
                <div class="introduction_div">
                    <div id="grape_div" class="fruits_div purple">
                        <img src="./img/grape.jpg" class="introduction_img">
                        <div class="introduction_content">
                            <h1 class="content_white_magirn">ブドウ</h1>
                            <h2 class="content_white_magirn">効能</h2>
                            <p class="content_white_magirn">眼精疲労に効果があるアントシアンを多く含む</p>
                            <p class="content_white_magirn">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                            <p class="content_white_magirn">果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                            <h2 class="content_white_magirn">良いブドウの選び方</h2>
                            <p class="content_white_magirn">軸がきれいな緑色をしている</p>
                            <p class="content_white_magirn">皮にブルーム(白い粉)がついている</p>
                            <p class="content_white_magirn">ハリがある</p>
                        </div>
                    </div>
                </div>
                <div class="introduction_div">
                    <div id="strawberry_div" class="fruits_div red">
                        <img src="./img/strawberry.jpg" class="introduction_img">
                        <div class="introduction_content">
                            <h1 class="content_white_magirn">イチゴ</h1>
                            <h2 class="content_white_magirn">効能</h2>
                            <p class="content_white_magirn">豊富なビタミンCには美容効果がある</p>
                            <p class="content_white_magirn">貧血予防になる葉酸を含む</p>
                            <p class="content_white_magirn">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                            <h2 class="content_white_magirn">良いイチゴの選び方</h2>
                            <p class="content_white_magirn">ヘタがピンとしている</p>
                            <p class="content_white_magirn">果実の先端まで赤い</p>
                            <p class="content_white_magirn">甘い香りがする</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="button_div">
            <div class="button_space">
                <div id="orange_button" class="orange2"></div>
            </div>
            <div class="button_space">
                <div id="grape_button" class="purple"></div>
            </div>
            <div class="button_space">
                <div id="strawberry_button" class="red"></div>
            </div>
        </div>
        <div id="contacts">
            <h2 class="title">お問い合わせ</h2>
            <form action="confirm.php" method="post" id="contacts_form">
                <table>
                    <tr>
                        <th class="contact_th">お名前</th>
                        <td class="contact_td">
                            <input type="text" class="width_full small_area" name="name" maxlength="30" required>
                            <?php if(isset($flash['name'])) :?>
                                <p class="text_red">
                                    <?php echo $flash['name'] ?>
                                </p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="contact_th">ご年齢</th>
                        <td class="contact_td">
                            <select name="age" class="width_full small_area" name="age" required>
                                <?php
                                    $age = [
                                        1 => '20歳未満',
                                        2 => '20～29歳',
                                        3 => '30～39歳',
                                        4 => '40～49歳',
                                        5 => '50～59歳',
                                        6 => '60～69歳',
                                        7 => '70歳以上'
                                    ];
                                    foreach ($age as $key => $value) : 
                                ?>
                                <option value=<?php echo "$key" ?>>
                                    <?php echo $value ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($flash['age'])) :?>
                                <p class="text_red">
                                    <?php echo $flash['age'] ?>
                                </p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="contact_th">性別</th>
                        <td class="contact_td">
                            <input type="radio" name="gender" value="0" required>男性
                            <br>
                            <input type="radio" name="gender" value="1">女性
                            <?php if(isset($flash['gender'])) :?>
                                <p class="text_red">
                                    <?php echo $flash['gender'] ?>
                                </p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="contact_th">お問い合わせ内容</th>
                        <td class="contact_td">
                            <textarea name="question" class="width_full" maxlength="1000" required></textarea>
                            <?php if(isset($flash['question'])) :?>
                                <p class="text_red">
                                    <?php echo $flash['question'] ?>
                                </p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="contact_th request">ご要望</th>
                        <td class="contact_td eq_input">
                            <textarea name="request" class="width_full" maxlength="1000"></textarea>
                            <?php if(isset($flash['request'])) :?>
                                <p class="text_red">
                                    <?php echo $flash['request'] ?>
                                </p>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
                <div class="public_div">
                    <input class="checkbox" type="checkbox" name="display_fig" value="1">
                    <p class="public_text">問い合わせ内容を公開する</p>
                </div>                                
                <p id="contacts_content">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <input type="hidden" name="token" value="<?php echo $token;?>">
                <div id="submit_div">
                    <input id="contacts_submit" name="submitBtn" type="submit" value="送信">
                </div>
            </form>
        </div>
        <br>
        <footer>
            <p id="carecon">2022 ©Carecon</p>
        </footer>
        <script src="./index.js"></script>   
    </body>
</html>