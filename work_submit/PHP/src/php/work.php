<?php
    session_start();
    $errors = $_SESSION['errors'] ?? []; /*form_checkでエラーが出た場合に$_SESSION['erros']の値を$errorsに入れる*/
    session_destroy(); /*セッションを破棄*/
?>

<html lang="ja">
    <head>
        <title>株式会社LWF</title>
        <meta charset="utf=-8">
        <meta name="description" content="株式会社LWF">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="work_php.css">
    </head>
    <body>
        <!-- Header -->
        <header id="header">
            <div class="header_name">
                <p>株式会社LWF</p>
            </div>
            <nav class="menu">
                <ul>
                    <li><a href="#jump_contents1">果物のある生活</a></li>
                    <li><a href="#jump_contents2">果物紹介</a></li>
                    <li><a href="#jump_form">お問い合わせ</a></li>
                </ul>
            </nav>
        </header>
        <!-- Header_Hamburger -->
        <div id="hamburger">
            <div type="button" id="hamburger_icon">
                <span class="line line_1"></span>
                <span class="line line_2"></span>
                <span class="line line_3"></span>
            </div>

            <nav class="hamburger_menu">
                <ul class="link">
                    <li><a href="#jump_contents1">果物のある生活</a></li>
                    <li><a href="#jump_contents2">果物紹介</a></li>
                    <li><a href="#jump_form">お問い合わせ</a></li>
                </ul>
            </nav>

            <div class="mask"></div>
        </div>


        <!-- TOP -->
        <div class="top">
            <div class="top_text">
                <p>果物のある生活を</p>
            </div>
        </div>


        <!-- MAIN -->
        <div id="jump_contents1" class="jump_title"> <!-- idで付けた名前にアンカータグで飛ぶ -->
            <h2>果物のある生活</h2>
        </div>
        <div class="contents_1">
            <div class="contents contents_health">
                <div class="title health_title">健康</div>
                <h3 class="subtitle health_subtitle">健康的な生活の助けに</h3>
                <div class="main_textbox" id="health_textbox">
                    <p>いつの時代も、健康の悩みは尽きないものです。</p>
                    <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                    <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                    <p>認知機能を向上させる<span>プラム</span>、がんを抑える<span>柑橘類</span>、胃腸の不快感を和らげる<span>キウイ</span>など挙げればきりがないほどです。</p>
                </div>
            </div>
            <div class="contents contents_beauty">
                <div class="title beauty_title">美容</div>
                <h3 class="subtitle beauty_subtitle">内側からキレイに</h3>
                <div class="main_textbox">
                    <p>果物には美容効果もあります。</p>
                    <p>酸化はシミ・シワ・たるみの原因になりますが、<span>ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                    <p>ビタミンCたっぷりの<span>柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                    <p>知る人ぞ知る<span>カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
                    <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                </div>          
            </div>
            <div class="contents contents_gift">
                <div class="title gift_title">贈品</div>
                <h3 class="subtitle gift_subtitle">友達から大切な人まで</h3>
                <div class="main_textbox">
                    <p>最近果物を食べましたか？</p>
                    <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                    <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                    <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                    <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                </div>
            </div>
        </div>
        <div id="jump_contents2" class="jump_title">
            <h2>果物紹介</h2>
        </div>
        <div class="contents_2">
            <div class="contents_fruits">
                <!-- ORANGE -->
                <div class="fruits fruits_orange">
                    <div class="img orange_img"></div>
                    <div class="boxes orange_box">
                        <p class="fruits_title">オレンジ</p>
                        <p class="fruits_subtitle">効能</p>
                        <div class="fruits_textbox">
                            <p>豊富なビタミンCには美容効果がある</p>
                            <p>ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
                            <p>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>    
                        </div>
                        <p class="fruits_subtitle">良いオレンジの選び方</p>
                        <div class="fruits_textbox">
                            <p>濃いオレンジ色でツヤがある</p>
                            <p>持つと重量感がある</p>
                            <p>皮が薄めでなめらか</p>
                        </div>
                    </div>
                </div>
                <!-- GRAPE -->
                <div class="fruits fruits_grape">
                    <div class="img grape_img"></div>
                    <div class="boxes grape_box">
                        <p class="fruits_title">ブドウ</p>
                        <p class="fruits_subtitle">効能</p>
                        <div class="fruits_textbox">
                            <p>眼精疲労に効果があるアントシアンを多く含む</p>
                            <p>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                            <p>果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                        </div>
                        <p class="fruits_subtitle">良いブドウの選び方</p>
                        <div class="fruits_textbox">
                            <p>軸がきれいな緑色をしている</p>
                            <p>皮にブルーム(白い粉)がついている</p>
                            <p>ハリがある</p>
                        </div>
                    </div>
                </div>
                <!-- STRAWBERRY -->
                <div class="fruits fruits_strawberry">
                    <div class="img strawberry_img"></div>
                    <div class=" boxes strawberry_box">
                        <p class="fruits_title">イチゴ</p>
                        <p class="fruits_subtitle">効能</p>
                        <div class="fruits_textbox">
                            <p>豊富なビタミンCには美容効果がある</p>
                            <p>貧血予防になる葉酸を含む</p>
                            <p>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                        </div>
                        <p class="fruits_subtitle">良いイチゴの選び方</p>
                        <div class="fruits_textbox">
                            <p>ヘタがピンとしている</p>
                            <p>果実の先端まで赤い</p>
                            <p>甘い香りがする</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="buttons">
                <button class="btn" id="button_orange"></button>
                <button class="btn" id="button_grape"></button>
                <button class="btn" id="button_strawberry"></button>
            </div>
        </div>


        <!-- INQUIRY -->
        <div id="jump_form" class="title_inquiry">
            <h2>お問い合わせ</h2>
        </div>
        <div class="inquiry_box">
            <form method="post" action="work_comfirm.php">
                <table>
                    <tr>
                        <td class="tableheader">お名前</td>
                        <td class="data">
                            <input class="name" type="text" name="name" maxlength="30" required>
                            <p>例)山田 太郎</p>
                            <p class="error_massage">
                                <?php
                                    echo $errors['name'];
                                ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">ご年齢</td>
                        <td class="data">
                            <select class="age" name="age" required>
                                <?php
                                $age_list = [ /*変数を定義*/
                                    1 => '20歳未満',
                                    2 => '20~29歳',
                                    3 => '30~39歳',
                                    4 => '40~49歳',
                                    5 => '50~59歳',
                                    6 => '60~69歳',
                                    7 => '70歳以上'
                                ];
                                ?>
                                
                                <?php foreach($age_list as $key => $value): ?>
                                    <option value=<?php echo $key; ?>><?php echo $value; ?></option>
                                <?php endforeach; ?>

                            </select>
                            <p class="error_massage">
                                <?php
                                    echo $errors['age'];
                                ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">性別</td>
                        <td class="data">
                            <label><input class="sex" type="radio" name="sex" value="men" required>男性</label>
                            <br>
                            <label><input class="sex" type="radio" name="sex" value="women" required>女性</label>
                            <p class="error_massage">
                                <?php
                                    echo $errors['sex'];
                                ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">お問い合わせ内容</td>
                        <td class="data">
                            <textarea class="textarea" type="text" name="inquirytext" maxlength="1000" required></textarea>
                            <p class="error_massage">
                                <?php
                                    echo $errors['inquirytext'];
                                ?>
                            </p>
                        </td>
                    </tr>
                </table>
                <p class="push_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_area">
                    <input class="submit" type="submit" value="送信">
                </div>
            </form>
            
        </div>


        <!-- FOOTER -->
        <footer id="footer">
            <p>2022 ©Carecon</p>
        </footer>
        <script src="work.js"></script>
    </body>
</html>