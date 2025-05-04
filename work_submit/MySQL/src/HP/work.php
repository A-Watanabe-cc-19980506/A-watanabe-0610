<?php

session_start();

$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
unset($_SESSION['flash']);

$token_byte = openssl_random_pseudo_bytes(16);
$csrf_token = bin2hex($token_byte);

$_SESSION['csrf_token'] = $csrf_token;

?>

<!DOCTYPE html>
<html lang="ja" id="html">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0,minimum-scale-1.0">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="work.css">
    </head>

    <body id="body">
        <div id="gray"></div>
        <header id="PC">
            <div class="header_inner">
                <h4 class="company_name">
                    株式会社LWF
                </h4>
                <div class="header"> 
                    <ul class="menu">
                        <li><a href="#section1">果物のある生活</a></li>
                        <li><a href="#section2">果物紹介</a></li>
                        <li><a href="#form">お問い合わせ</a></li>
                        <li><a href='http://localhost:8080/HP/database.php'>お問い合わせ一覧</a></li>
                    </ul>
                </div>
            </div>
        </header>
        <div id="SP">
            <div id="hamburger_menu">
                <div class="hamburger_line"></div>
                <div class="hamburger_line"></div>
                <div class="hamburger_line"></div>
            </div>
            <div id="slide_menu">
                <div id="nav"> 
                    <ul class="SP_menu">
                        <li id="link1"><a href="#section1">果物のある生活</a></li>
                        <li id="link2"><a href="#section2">果物紹介</a></li>
                        <li id="link3"><a href="#form">お問い合わせ</a></li>
                    </ul>
                </div>   
            </div>    
        </div>
        <div id="header_img">
            <div class="header_txt_parent">
                <div id="header_txt">果物のある生活を</div>
            </div>
        </div>

       <!--コラムのセクション-->
        <div id="column">
            <div class="anchor-offset" id="section1"></div>
            <!--健康-->
            <p id="explanation_title">果物のある生活</p>
            <div id="three_column">
                <div id="health">
                    <div id="health_topic">健康</div>
                    <div class="column_title">健康的な生活の助けに</div>
                    <div class="explanation">
                        <p>いつの時代も、健康の悩みは尽きないものです。</p>
                        <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p>認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <!--美容-->
                <div id="beauty">
                    <div id="beauty_topic">美容</div>
                    <div class="column_title">内側からキレイに</div>
                    <div class="explanation">
                        <p>果物には美容効果もあります。</p>
                        <p>酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p>ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p>知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                        <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <!--贈品-->
                <div id="present">
                    <div id="present_topic">贈品</div>
                    <div class="column_title">友達から大切な人まで</div>
                    <div class="explanation">
                        <p>最近果物を食べましたか？</p>
                        <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>

        <!--果物紹介のコーナー！-->
        <div id="fruit_selection">
            <div class="anchor-offset" id="section2"></div>
            <div id="fruit_img">
                <div id="selection_title">果物紹介</div>
                <div id="fruit_orange">
                    <div id="img_orange">
                        <img src="img/orange.jpg" alt="orange">
                    </div>
                    <div id="orange_explanation">
                        <p id="orange_title"><b>オレンジ</b></p>
                        <div id="orange_text">
                            <p id="kounou"><b>効能</b></p>
                            <p class="detail">豊富なビタミンCには美容効果がある</p>
                            <p class="detail">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
                            <p class="detail">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
                            <p id="yoiorange"><b>良いオレンジの選び方</b></p>
                            <ul class="good_list">
                                <li>濃いオレンジ色でツヤがある</li>
                                <li>持つと重量感がある</li>
                                <li>皮が薄めでなめらか</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="fruit_grape">
                    <div id="img_grape">
                        <img src="img/grape.jpg" alt="grape">
                    </div>
                    <div id="grape_explanation">
                        <p id="grape_title"><b>ブドウ</b></p>
                        <div id="grape_text">
                            <p id="kounou"><b>効能</b></p>
                            <p class="detail">眼精疲労に効果があるアントシアンを多く含む</p>
                            <p class="detail">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                            <p class="detail">果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                            <p id="yoiorange"><b>良いブドウの選び方</b></p>
                            <ul class="good_list">
                                <li>軸がきれいな緑色をしている</li>
                                <li>皮にブルーム(白い粉)がついている</li>
                                <li>ハリがある</li>
                            </ul>
                        </div>          
                    </div>
                </div>
                <div id="fruit_strawberry">
                    <div id="img_strawberry">
                        <img src="img/strawberry.jpg" alt="strawberry">
                    </div>
                    <div id="strawberry_explanation">
                        <p id="strawberry_title"><b>イチゴ</b></p>
                        <div id="strawberry_text">
                            <p id="kounou"><b>効能</b></p>
                            <p class="detail">豊富なビタミンCには美容効果がある</p>
                            <p class="detail">貧血予防になる葉酸を含む</p>
                            <p class="detail">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                            <p id="yoiorange"><b>良いイチゴの選び方</b></p>
                            <ul class="good_list">
                                <li>ヘタがピンとしている</li>
                                <li>果実の先端まで赤い</li>
                                <li>甘い香りがする</li>
                            </ul>
                        </div>          
                    </div>
                </div>
            </div>
        </div>
        <div class="change_hover">
            <div id="orange_hover" class="hover_button"></div>
            <div id="grape_hover" class="hover_button"></div>
            <div id="strawberry_hover" class="hover_button"></div>
        </div>
        
        <!--お問い合わせフォーム-->
        <div id="form">
            <div class="anchor-offset"></div>
            <div id="contact_title">お問い合わせ</div>
            <form action="confirm.php" method="post">
                <table id="table1" border="1" bordercolor="gray" style="border-collapse: collapse;">
                    
                        <tr>
                            <th>お名前</th>
                            <td>
                                <textarea id="name" name="name" rows="1" maxlength="30" required></textarea>
                                <div class="error_message"><?php echo isset($flash['name']) ? $flash['name'] : null ?></div>
                            </td>
                        </tr>     
                        <tr>
                            <th>ご年齢</th>
                            <td>
                                <select id="age" name="age" required>
                                    <?php 
                                        $ageRange = [
                                            "20歳未満",
                                            "20~29歳",
                                            "30~39歳",
                                            "40~49歳",
                                            "50~59歳",
                                            "60~69歳",
                                            "70歳以上"
                                        ];
                                        foreach($ageRange as $range){
                                            echo '<option value="' . $range . '">' . $range . '</option>';
                                        }
                                    ?>
                                </select>
                                <div class="error_message"><?php echo isset($flash['age']) ? $flash['age'] : null ?></div>
                            </td>
                        </tr>
                        <tr>
                            <th>性別</th>
                            <td>
                                <label><input type="radio" name="sex" value="1" required>男性<br></label>
                                <label><input type="radio" name="sex" value="2">女性</label>
                                <div class="error_message"><?php echo isset($flash['sex']) ? $flash['sex'] : null ?></div>
                            </td>
                        </tr>
                        <tr>
                            <th>お問い合わせ内容</th>
                            <td>
                                <textarea class="message" name="question" maxlength="1000" required></textarea>
                                <div class="error_message"><?php echo isset($flash['question']) ? $flash['question'] : null ?></div>
                            </td>
                        </tr>
                        <tr>
                            <th>ご要望</th>
                            <td>
                                <textarea class="message" name="request" maxlength="1000"></textarea>
                                <div class="error_message"><?php echo isset($flash['request']) ? $flash['request'] : null ?></div>
                            </td>
                </table>
                <div class="center"><input type="checkbox" name='display_flg' value='1'/>お問い合わせ内容を公開する</div>
                <div id="submit">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>" />

                    <p id="submit_guide">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <div class="submit_button">
                        <button type="submit">送信</button>
                    </div>
                </div>
            </form>
        </div>

        <footer id="footer">
            <hr>
            <p id="company">2022 ©Carecon</p>
        </footer>
        <script src="work.js"></script>    
    </body>

</html>
